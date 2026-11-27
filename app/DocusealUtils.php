<?php

namespace App;

use App\Exceptions\DocusealApiError;
use App\Models\Account;
use App\Models\DocusealSubmission;
use App\Models\DocusealSubmitter;
use App\Models\DocusealTemplate;
use Docuseal\Api;
use Exception;
use Firebase\JWT\JWT;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class DocusealUtils
{
    const TOKEN_TTL_HOURS = 5;

    const EXPIRES_IN_MONTHS = 1;

    public static function apiKey(): ?string
    {
        return config('docuseal.api_key');
    }

    public static function userEmail(): ?string
    {
        return config('docuseal.user_email');
    }

    public static function webhookSecret(): string
    {
        return (string) config('docuseal.webhook_secret');
    }

    public static function isConfigured(): bool
    {
        return filled(self::apiKey()) && filled(self::userEmail());
    }

    public static function host(): string
    {
        return (string) config('docuseal.host');
    }

    public static function isCloud(): bool
    {
        return in_array(self::host(), ['docuseal.com', 'docuseal.eu'], true);
    }

    public static function apiUrl(): string
    {
        return self::isCloud() ? 'https://api.'.self::host() : 'https://'.self::host().'/api';
    }

    public static function embedHost(): string
    {
        return self::isCloud() ? 'cdn.'.self::host() : self::host();
    }

    public static function builderScriptUrl(): string
    {
        return 'https://'.self::embedHost().'/js/builder.js';
    }

    public static function formScriptUrl(): string
    {
        return 'https://'.self::embedHost().'/js/form.js';
    }

    public static function formUrl(): string
    {
        return 'https://'.self::host().'/s';
    }

    public static function templateFormUrl(): string
    {
        return 'https://'.self::host().'/d';
    }

    public static function builderCss(): string
    {
        return file_get_contents(resource_path('docuseal/builder.css'));
    }

    public static function formCss(): string
    {
        return file_get_contents(resource_path('docuseal/form.css'));
    }

    public static function builderToken(Account $account, DocusealTemplate $docusealTemplate): string
    {
        $payload = [
            'user_email' => self::userEmail(),
            'integration_email' => $account->email,
            'template_id' => $docusealTemplate->docuseal_id,
            'exp' => now()->addHours(self::TOKEN_TTL_HOURS)->timestamp,
        ];

        return JWT::encode($payload, (string) self::apiKey(), 'HS256');
    }

    public static function formToken(DocusealSubmitter $docusealSubmitter): string
    {
        $payload = [
            'slug' => $docusealSubmitter->slug,
            'preview' => true,
            'exp' => now()->addHours(self::TOKEN_TTL_HOURS)->timestamp,
        ];

        return JWT::encode($payload, (string) self::apiKey(), 'HS256');
    }

    public static function signedDocumentUrl(DocusealSubmission $docusealSubmission): ?string
    {
        $result = self::call('getSubmissionDocuments', $docusealSubmission->docuseal_id, ['merge' => true]);

        return $result['documents'][0]['url'] ?? null;
    }

    public static function auditLogUrl(DocusealSubmission $docusealSubmission): ?string
    {
        return self::call('getSubmission', $docusealSubmission->docuseal_id)['audit_log_url'] ?? null;
    }

    public static function templateRoles(DocusealTemplate $docusealTemplate): array
    {
        return array_column(self::call('getTemplate', $docusealTemplate->docuseal_id)['submitters'], 'name');
    }

    public static function createTemplateFromFiles(Account $account, array $files, ?string $name = null, bool $reusable = true): DocusealTemplate
    {
        $docusealTemplate = new DocusealTemplate([
            'account_id' => $account->id,
            'name' => filled($name) ? $name : pathinfo($files[0]->getClientOriginalName(), PATHINFO_FILENAME),
            'reusable' => $reusable,
        ]);

        $template = self::call('createTemplateFromPdf', [
            'name' => $docusealTemplate->name,
            'folder_name' => $account->name,
            'external_id' => $docusealTemplate->external_id,
            'shared_link' => false,
            'documents' => array_map(fn ($file) => [
                'name' => $file->getClientOriginalName(),
                'file' => base64_encode($file->getContent()),
            ], $files),
        ]);

        $docusealTemplate->fill([
            'docuseal_id' => $template['id'],
            'slug' => $template['slug'],
            'roles' => array_column($template['submitters'], 'name'),
        ])->save();

        return $docusealTemplate;
    }

    public static function archiveTemplate(DocusealTemplate $docusealTemplate): void
    {
        self::call('archiveTemplate', $docusealTemplate->docuseal_id);

        foreach ($docusealTemplate->events as $event) {
            $event->update(['docuseal_template_id' => null]);
        }

        $docusealTemplate->update(['archived_at' => now()]);
    }

    public static function archiveSubmission(DocusealSubmission $docusealSubmission): void
    {
        self::call('archiveSubmission', $docusealSubmission->docuseal_id);
    }

    public static function createSubmission(DocusealTemplate $docusealTemplate, array $submitters, bool $sendEmail = false, ?array $message = null): DocusealSubmission
    {
        $docusealSubmission = new DocusealSubmission([
            'account_id' => $docusealTemplate->account_id,
            'docuseal_template_id' => $docusealTemplate->id,
        ]);
        $docusealSubmitters = [];

        foreach ($submitters as $index => $attrs) {
            $docusealSubmitters[] = $docusealSubmitter = new DocusealSubmitter(Arr::only($attrs, ['name', 'email', 'role']));

            $submitters[$index] = [...$attrs, 'external_id' => $docusealSubmitter->external_id];
        }

        $submission = self::call('createSubmission', array_filter([
            'template_id' => $docusealTemplate->docuseal_id,
            'send_email' => $sendEmail,
            'message' => $message,
            'submitters' => array_values($submitters),
            'expire_at' => now()->addMonthsNoOverflow(self::EXPIRES_IN_MONTHS)->format('Y-m-d H:i:s \U\T\C'),
        ], fn ($value) => $value !== null));

        DB::transaction(function () use ($docusealSubmission, $docusealSubmitters, $submission) {
            $docusealSubmission->docuseal_id = $submission['id'];
            $docusealSubmission->save();

            foreach ($docusealSubmitters as $docusealSubmitter) {
                $submitter = Arr::first($submission['submitters'], fn ($item) => $item['external_id'] === $docusealSubmitter->external_id);

                $docusealSubmitter->fill([
                    'docuseal_submission_id' => $docusealSubmission->id,
                    'docuseal_id' => $submitter['id'],
                    'slug' => $submitter['slug'],
                ])->save();
            }
        });

        return $docusealSubmission->setRelation('docusealSubmitters', collect($docusealSubmitters));
    }

    // The SDK raises a plain Exception for every failed request.
    private static function call(string $method, mixed ...$args): mixed
    {
        try {
            return (new Api(self::apiKey(), self::apiUrl()))->$method(...$args);
        } catch (Exception $e) {
            throw new DocusealApiError($e->getMessage());
        }
    }
}

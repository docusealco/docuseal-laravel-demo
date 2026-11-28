<?php

namespace App\Services;

use App\Models\Account;
use App\Models\DocusealSubmission;
use App\Models\DocusealSubmitter;
use App\Models\DocusealTemplate;
use Docuseal\Api;
use Firebase\JWT\JWT;
use Illuminate\Container\Attributes\Config;
use Illuminate\Container\Attributes\Singleton;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

#[Singleton]
class Docuseal
{
    private const array CLOUD_HOSTS = ['docuseal.com', 'docuseal.eu'];

    private const int TOKEN_TTL_HOURS = 5;

    private const int EXPIRES_IN_MONTHS = 1;

    private const int EXTERNAL_ID_LENGTH = 14;

    private Api $api;

    public function __construct(
        #[Config('docuseal.api_key')] private readonly ?string $apiKey,
        #[Config('docuseal.user_email')] private readonly ?string $userEmail,
        #[Config('docuseal.host')] private readonly string $host,
    ) {}

    public function isConfigured(): bool
    {
        return filled($this->apiKey) && filled($this->userEmail);
    }

    public function builderScriptUrl(): string
    {
        return "https://{$this->embedHost()}/js/builder.js";
    }

    public function formScriptUrl(): string
    {
        return "https://{$this->embedHost()}/js/form.js";
    }

    public function formUrl(DocusealSubmitter $submitter): string
    {
        return "https://{$this->host}/s/{$submitter->slug}";
    }

    public function templateFormUrl(DocusealTemplate $template): string
    {
        return "https://{$this->host}/d/{$template->slug}";
    }

    public function builderToken(Account $account, DocusealTemplate $template): string
    {
        return $this->token([
            'user_email' => $this->userEmail,
            'integration_email' => $account->email,
            'template_id' => $template->docuseal_id,
        ]);
    }

    public function formToken(DocusealSubmitter $submitter): string
    {
        return $this->token(['slug' => $submitter->slug, 'preview' => true]);
    }

    public function templatePreviewToken(DocusealTemplate $template, ?string $role = null): string
    {
        return $this->token(Arr::whereNotNull(['slug' => $template->slug, 'dry_run' => true, 'role' => $role]));
    }

    public function signedDocumentUrl(DocusealSubmission $submission): ?string
    {
        $result = $this->api()->getSubmissionDocuments($submission->docuseal_id, ['merge' => true]);

        return $result['documents'][0]['url'] ?? null;
    }

    public function auditLogUrl(DocusealSubmission $submission): ?string
    {
        return $this->api()->getSubmission($submission->docuseal_id)['audit_log_url'] ?? null;
    }

    public function templateRoles(DocusealTemplate $template): array
    {
        return $template->roles ?: array_column($this->api()->getTemplate($template->docuseal_id)['submitters'], 'name');
    }

    public function createTemplate(Account $account, array $files, ?string $name = null, bool $reusable = true): DocusealTemplate
    {
        $name ??= pathinfo($files[0]->getClientOriginalName(), PATHINFO_FILENAME);
        $externalId = Str::random(self::EXTERNAL_ID_LENGTH);

        $template = $this->api()->createTemplateFromPdf([
            'name' => $name,
            'folder_name' => $account->name,
            'external_id' => $externalId,
            'shared_link' => false,
            'documents' => array_map(fn (UploadedFile $file) => [
                'name' => $file->getClientOriginalName(),
                'file' => base64_encode($file->getContent()),
            ], $files),
        ]);

        return $account->docusealTemplates()->create([
            'name' => $name,
            'reusable' => $reusable,
            'external_id' => $externalId,
            'docuseal_id' => $template['id'],
            'slug' => $template['slug'],
            'roles' => array_column($template['submitters'], 'name'),
        ]);
    }

    public function archiveTemplate(DocusealTemplate $template): void
    {
        $this->api()->archiveTemplate($template->docuseal_id);
    }

    public function archiveSubmission(DocusealSubmission $submission): void
    {
        $this->api()->archiveSubmission($submission->docuseal_id);
    }

    public function createSubmission(DocusealTemplate $template, array $submitters, bool $sendEmail = false, ?array $message = null): DocusealSubmission
    {
        $submitters = array_map(
            fn (array $submitter) => [...$submitter, 'external_id' => Str::random(self::EXTERNAL_ID_LENGTH)],
            $submitters,
        );

        $response = $this->api()->createSubmission(Arr::whereNotNull([
            'template_id' => $template->docuseal_id,
            'send_email' => $sendEmail,
            'message' => $message,
            'submitters' => $submitters,
            'expire_at' => now()->addMonthsNoOverflow(self::EXPIRES_IN_MONTHS)->format('Y-m-d H:i:s \U\T\C'),
        ]));

        $created = collect($response['submitters'])->keyBy('external_id');

        return DB::transaction(function () use ($template, $submitters, $response, $created) {
            $submission = $template->docusealSubmissions()->create([
                'account_id' => $template->account_id,
                'docuseal_id' => $response['id'],
            ]);

            $submission->setRelation('docusealSubmitters', $submission->docusealSubmitters()->createMany(
                array_map(fn (array $submitter) => [
                    ...Arr::only($submitter, ['name', 'email', 'role', 'external_id']),
                    'docuseal_id' => $created[$submitter['external_id']]['id'],
                    'slug' => $created[$submitter['external_id']]['slug'],
                ], $submitters),
            ));

            return $submission;
        });
    }

    private function isCloud(): bool
    {
        return in_array($this->host, self::CLOUD_HOSTS, true);
    }

    private function apiUrl(): string
    {
        return $this->isCloud() ? "https://api.{$this->host}" : "https://{$this->host}/api";
    }

    private function embedHost(): string
    {
        return $this->isCloud() ? "cdn.{$this->host}" : $this->host;
    }

    private function token(array $payload): string
    {
        return JWT::encode(
            [...$payload, 'exp' => now()->addHours(self::TOKEN_TTL_HOURS)->timestamp],
            (string) $this->apiKey,
            'HS256',
        );
    }

    private function api(): Api
    {
        return $this->api ??= new Api($this->apiKey, $this->apiUrl());
    }
}

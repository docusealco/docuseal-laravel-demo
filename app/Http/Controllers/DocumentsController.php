<?php

namespace App\Http\Controllers;

use App\DocusealUtils;
use App\Exceptions\DocusealApiError;
use App\Models\Document;
use App\Models\DocusealTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class DocumentsController extends Controller
{
    public function index(Request $request)
    {
        $account = current_account();
        $counts = [
            '' => $account->documents()->active()->count(),
            'attendees' => $account->documents()->active()->whereNotNull('attendee_id')->count(),
            'sent' => $account->documents()->active()->whereNull('attendee_id')->count(),
            'archived' => $account->documents()->archived()->count(),
        ];

        $documents = match ($request->query('tab')) {
            'archived' => $account->documents()->archived(),
            'attendees' => $account->documents()->active()->whereNotNull('attendee_id'),
            'sent' => $account->documents()->active()->whereNull('attendee_id'),
            default => $account->documents()->active(),
        };

        $documents = $documents->with(['docusealTemplate', 'attendee.event', 'docusealSubmission.docusealSubmitters'])
            ->orderByDesc('created_at');
        [$documents, $pagination] = $this->paginate($documents);

        return view('documents.index', compact('counts', 'documents', 'pagination'));
    }

    public function show(string $id)
    {
        $document = $this->find(current_account()->documents(), $id);

        if ($document->draft()) {
            return redirect("/documents/{$document->id}/edit");
        }

        $formToken = DocusealUtils::formToken($document->docusealSubmitters()->first());

        return view('documents.show', compact('document', 'formToken'));
    }

    public function new(Request $request)
    {
        $templates = current_account()->docusealTemplates()->active()->reusable()->orderByDesc('created_at');
        [$templates, $pagination] = $this->paginate($templates);
        $templateId = $request->query('template_id');
        $template = is_string($templateId) && ctype_digit($templateId)
            ? current_account()->docusealTemplates()->active()->find($templateId)
            : null;
        $roles = $message = null;

        if ($template) {
            $roles = $template->roles ?: DocusealUtils::templateRoles($template);
            $message = $this->defaultMessage($template);
        }

        return view('documents.new', compact('templates', 'pagination', 'template', 'roles', 'message'));
    }

    public function edit(Request $request, string $id)
    {
        $document = $this->find(current_account()->documents()->active()->draft(), $id);
        $template = $document->docusealTemplate;
        $roles = $message = $builderToken = null;

        if ($request->query('step') === 'signers') {
            $roles = $template->roles ?: DocusealUtils::templateRoles($template);
            $message = $this->defaultMessage($template);
        } else {
            $builderToken = DocusealUtils::builderToken(current_account(), $template);
        }

        return view('documents.edit', compact('document', 'template', 'roles', 'message', 'builderToken'));
    }

    public function create(Request $request)
    {
        $files = $this->uploadedFiles($request);

        if ($files) {
            $template = DocusealUtils::createTemplateFromFiles(current_account(), $files, reusable: false);
            $document = current_account()->documents()->create(['docuseal_template_id' => $template->id]);

            return redirect("/documents/{$document->id}/edit");
        }

        $template = $this->find(current_account()->docusealTemplates()->active(), $request->input('template_id'));

        return $this->sendDocument($request, new Document([
            'account_id' => current_account()->id,
            'docuseal_template_id' => $template->id,
        ]));
    }

    public function update(Request $request, string $id)
    {
        $document = $this->find(current_account()->documents()->active()->draft(), $id);

        try {
            return $this->sendDocument($request, $document);
        } catch (DocusealApiError $e) {
            if (! str_contains($e->getMessage(), 'does not contain fields')) {
                throw $e;
            }

            return redirect("/documents/{$document->id}/edit")
                ->with('alert', 'Please add at least one field before inviting signers.');
        }
    }

    public function destroy(string $id)
    {
        $document = $this->find(current_account()->documents()->active(), $id);

        if (! $document->draft()) {
            DocusealUtils::archiveSubmission($document->docusealSubmission);
        }

        $document->update(['archived_at' => now()]);

        return redirect('/documents')->with('notice', 'The document has been archived.');
    }

    private function sendDocument(Request $request, Document $document)
    {
        $submitters = $request->input('submitters');

        abort_unless(is_array($submitters) && $submitters, 400);

        $submitters = array_map(fn ($submitter) => $this->compactBlank($submitter, ['name', 'email', 'role']), array_values($submitters));

        if (Arr::first($submitters, fn ($submitter) => blank($submitter['name'] ?? null))) {
            return redirect_back_or('/documents')->with('alert', 'Please enter a name for every signer.');
        }

        $message = $this->compactBlank($request->input('message'), ['subject', 'body']);
        $sendEmail = $request->input('send_email') === 'true';

        $document->docuseal_submission_id = DocusealUtils::createSubmission(
            $document->docusealTemplate, $submitters, $sendEmail, $message ?: null
        )->id;
        $document->save();

        return redirect('/documents')->with('notice', $sendEmail
            ? 'The document has been sent to its signers.'
            : 'The document has been created. Copy the signing links to share it.');
    }

    private function compactBlank(mixed $params, array $keys): array
    {
        $params = array_filter(Arr::only((array) $params, $keys), 'is_scalar');

        return array_filter(array_map('strval', $params), fn ($value) => filled($value));
    }

    private function defaultMessage(DocusealTemplate $template): array
    {
        $account = current_account();

        return [
            'subject' => "Please sign {$template->name}",
            'body' => <<<TEXT
                Hi there,

                {$account->name} invites you to sign "{$template->name}".

                [Review and sign]({{submitter.link}})

                Please reply to this email if you did not expect this.

                Thanks,
                {$account->name}

                TEXT,
        ];
    }
}

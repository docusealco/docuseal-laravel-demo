<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendDocumentRequest;
use App\Http\Requests\StoreTemplateRequest;
use App\Models\Account;
use App\Models\Document;
use App\Services\Docuseal;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class DocumentController extends Controller
{
    private const array TABS = ['all', 'attendees', 'sent', 'archived'];

    public function __construct(private readonly Docuseal $docuseal) {}

    public function index(Request $request): View
    {
        $account = $request->user();
        $tab = in_array($request->query('tab'), self::TABS, true) ? $request->query('tab') : 'all';

        $documents = $this->tab($account, $tab)
            ->with(['docusealTemplate', 'attendee.event', 'docusealSubmission.docusealSubmitters'])
            ->latest()
            ->simplePaginate()
            ->withQueryString();

        return view('documents.index', [
            'documents' => $documents,
            'tab' => $tab,
            'counts' => Arr::mapWithKeys(self::TABS, fn (string $tab) => [$tab => $this->tab($account, $tab)->count()]),
        ]);
    }

    public function create(Request $request): View
    {
        return view('documents.create', [
            'templates' => $request->user()->docusealTemplates()->active()->reusable()
                ->latest()
                ->simplePaginate()
                ->withQueryString(),
        ]);
    }

    public function store(StoreTemplateRequest $request): RedirectResponse
    {
        $account = $request->user();
        $template = $this->docuseal->createTemplate($account, $request->validated('files'), reusable: false);

        return to_route('documents.edit', $account->documents()->create(['docuseal_template_id' => $template->id]));
    }

    public function show(Document $document): View|RedirectResponse
    {
        if ($document->isDraft()) {
            return to_route('documents.edit', $document);
        }

        return view('documents.show', ['document' => $document]);
    }

    public function edit(Request $request, Document $document): View
    {
        $template = $document->docusealTemplate;
        $step = $request->query('step') === 'signers' ? 'signers' : 'fields';

        return view('documents.edit', [
            'document' => $document,
            'template' => $template,
            'step' => $step,
            'roles' => $step === 'signers' ? $this->docuseal->templateRoles($template) : [],
        ]);
    }

    public function update(SendDocumentRequest $request, Document $document): RedirectResponse
    {
        $submission = $this->docuseal->createSubmission(
            $document->docusealTemplate, $request->submitters(), $request->sendEmail(), $request->message(),
        );

        $document->docusealSubmission()->associate($submission)->save();

        return to_route('documents.index')->with('status', $request->statusMessage());
    }

    public function destroy(Document $document): RedirectResponse
    {
        if (! $document->isDraft()) {
            $this->docuseal->archiveSubmission($document->docusealSubmission);
        }

        $document->archive();

        return to_route('documents.index')->with('status', 'The document has been archived.');
    }

    private function tab(Account $account, string $tab): HasMany
    {
        return match ($tab) {
            'attendees' => $account->documents()->active()->whereNotNull('attendee_id'),
            'sent' => $account->documents()->active()->whereNull('attendee_id'),
            'archived' => $account->documents()->archived(),
            default => $account->documents()->active(),
        };
    }
}

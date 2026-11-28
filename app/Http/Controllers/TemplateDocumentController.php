<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendDocumentRequest;
use App\Models\DocusealTemplate;
use App\Services\Docuseal;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TemplateDocumentController extends Controller
{
    public function create(DocusealTemplate $template, Docuseal $docuseal): View
    {
        return view('templates.documents.create', ['template' => $template, 'roles' => $docuseal->templateRoles($template)]);
    }

    public function store(SendDocumentRequest $request, DocusealTemplate $template, Docuseal $docuseal): RedirectResponse
    {
        $submission = $docuseal->createSubmission(
            $template, $request->submitters(), $request->sendEmail(), $request->message(),
        );

        $template->documents()->create([
            'account_id' => $template->account_id,
            'docuseal_submission_id' => $submission->id,
        ]);

        return to_route('documents.index')->with('status', $request->statusMessage());
    }
}

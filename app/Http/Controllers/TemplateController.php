<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTemplateRequest;
use App\Http\Requests\UpdateTemplateRequest;
use App\Models\DocusealTemplate;
use App\Services\Docuseal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(Request $request): View
    {
        $account = $request->user();
        $archived = $request->boolean('archived');

        $templates = $account->docusealTemplates()->reusable()
            ->when($archived, fn (Builder $query) => $query->archived(), fn (Builder $query) => $query->active())
            ->latest()
            ->simplePaginate()
            ->withQueryString();

        return view('templates.index', [
            'templates' => $templates,
            'archived' => $archived,
            'counts' => [
                'active' => $account->docusealTemplates()->reusable()->active()->count(),
                'archived' => $account->docusealTemplates()->reusable()->archived()->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('templates.create');
    }

    public function store(StoreTemplateRequest $request, Docuseal $docuseal): RedirectResponse
    {
        $template = $docuseal->createTemplate($request->user(), $request->validated('files'), $request->validated('name'));

        return to_route('templates.edit', $template);
    }

    public function show(DocusealTemplate $template): View
    {
        return view('templates.show', ['template' => $template]);
    }

    public function edit(DocusealTemplate $template): View
    {
        return view('templates.edit', ['template' => $template]);
    }

    public function update(UpdateTemplateRequest $request, DocusealTemplate $template): Response
    {
        $template->update([
            'name' => $request->validated('name') ?? $template->name,
            'roles' => array_values($request->validated('roles')),
        ]);

        return response()->noContent();
    }

    public function destroy(DocusealTemplate $template, Docuseal $docuseal): RedirectResponse
    {
        $docuseal->archiveTemplate($template);

        DB::transaction(function () use ($template) {
            $template->events()->update(['docuseal_template_id' => null]);
            $template->archive();
        });

        return to_route('templates.index')->with('status', 'The template has been archived.');
    }
}

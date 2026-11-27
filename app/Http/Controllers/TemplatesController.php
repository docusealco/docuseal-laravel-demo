<?php

namespace App\Http\Controllers;

use App\DocusealUtils;
use Illuminate\Http\Request;

class TemplatesController extends Controller
{
    public function index(Request $request)
    {
        $account = current_account();
        $counts = [
            '' => $account->docusealTemplates()->reusable()->active()->count(),
            'true' => $account->docusealTemplates()->reusable()->archived()->count(),
        ];
        $templates = $account->docusealTemplates()->reusable();
        $templates = $request->query('archived') !== null ? $templates->archived() : $templates->active();
        [$templates, $pagination] = $this->paginate($templates->orderByDesc('created_at'));

        return view('templates.index', compact('counts', 'templates', 'pagination'));
    }

    public function show(string $id)
    {
        $template = $this->find(current_account()->docusealTemplates()->active(), $id);
        $builderToken = DocusealUtils::builderToken(current_account(), $template);

        return view('templates.show', compact('template', 'builderToken'));
    }

    public function new()
    {
        return view('templates.new');
    }

    public function edit(string $id)
    {
        $template = $this->find(current_account()->docusealTemplates()->active(), $id);
        $builderToken = DocusealUtils::builderToken(current_account(), $template);

        return view('templates.edit', compact('template', 'builderToken'));
    }

    public function create(Request $request)
    {
        $files = $this->uploadedFiles($request);

        if (! $files) {
            return redirect('/templates/new')->with('alert', 'Please upload at least one PDF.');
        }

        $name = $request->input('name');
        $template = DocusealUtils::createTemplateFromFiles(current_account(), $files, is_string($name) ? $name : null);

        return redirect("/templates/{$template->id}/edit");
    }

    public function update(Request $request, string $id)
    {
        $template = $this->find(current_account()->docusealTemplates()->active(), $id);
        $name = $request->input('name');

        $template->update([
            'name' => is_string($name) && filled($name) ? $name : $template->name,
            'roles' => array_map('strval', array_filter((array) $request->input('roles'), 'is_scalar')),
        ]);

        return response()->noContent();
    }

    public function destroy(string $id)
    {
        DocusealUtils::archiveTemplate($this->find(current_account()->docusealTemplates()->active(), $id));

        return redirect('/templates')->with('notice', 'The template has been archived.');
    }
}

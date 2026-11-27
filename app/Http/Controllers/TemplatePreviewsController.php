<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TemplatePreviewsController extends Controller
{
    public function show(Request $request, string $templateId)
    {
        $template = $this->find(current_account()->docusealTemplates()->active(), $templateId);
        $role = in_array($request->query('role'), $template->roles, true) ? $request->query('role') : ($template->roles[0] ?? null);

        return view('template_previews.show', compact('template', 'role'));
    }
}

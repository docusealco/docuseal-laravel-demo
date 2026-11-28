<?php

namespace App\Http\Controllers;

use App\Models\DocusealTemplate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplatePreviewController extends Controller
{
    public function __invoke(Request $request, DocusealTemplate $template): View
    {
        $role = $request->query('role');

        return view('templates.preview', [
            'template' => $template,
            'role' => in_array($role, $template->roles, true) ? $role : ($template->roles[0] ?? null),
        ]);
    }
}

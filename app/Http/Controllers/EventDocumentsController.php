<?php

namespace App\Http\Controllers;

use App\DocusealUtils;
use Illuminate\Http\Request;

class EventDocumentsController extends Controller
{
    public function show(string $eventId)
    {
        $event = $this->find(current_account()->events()->active(), $eventId);
        $templates = current_account()->docusealTemplates()->active()->reusable()->orderByDesc('created_at');
        [$templates, $pagination] = $this->paginate($templates);

        return view('event_documents.show', compact('event', 'templates', 'pagination'));
    }

    public function update(Request $request, string $eventId)
    {
        $event = $this->find(current_account()->events()->active(), $eventId);
        $files = $this->uploadedFiles($request);
        $setup = $request->input('setup');

        if ($files) {
            $name = $request->input('name');
            $template = DocusealUtils::createTemplateFromFiles(current_account(), $files, is_string($name) ? $name : null);
            $event->update(['docuseal_template_id' => $template->id]);

            return redirect(path_with_query("/events/{$event->id}/fields", ['setup' => $setup]));
        }

        if (filled($request->input('template_id'))) {
            $template = $this->find(current_account()->docusealTemplates()->active()->reusable(), $request->input('template_id'));
            $event->update(['docuseal_template_id' => $template->id]);

            return redirect($setup !== null ? "/events/{$event->id}/share" : "/events/{$event->id}");
        }

        return redirect(path_with_query("/events/{$event->id}/documents", ['setup' => $setup]))
            ->with('alert', 'Please upload a PDF or choose one of your templates.');
    }
}

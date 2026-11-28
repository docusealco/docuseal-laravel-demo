<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateEventDocumentRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventDocumentController extends Controller
{
    public function edit(Request $request, Event $event): View
    {
        $templates = $request->user()->docusealTemplates()->active()->reusable()
            ->latest()
            ->simplePaginate()
            ->withQueryString();

        return view('events.documents', [
            'event' => $event->loadCount('attendees'),
            'templates' => $templates,
            'setup' => $request->boolean('setup'),
        ]);
    }

    public function update(UpdateEventDocumentRequest $request, Event $event): RedirectResponse
    {
        $event->update(['docuseal_template_id' => $request->validated('template_id')]);

        return $request->boolean('setup') ? to_route('events.share', $event) : to_route('events.show', $event);
    }
}

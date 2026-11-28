<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventFieldsController extends Controller
{
    public function __invoke(Request $request, Event $event): View|RedirectResponse
    {
        $setup = $request->boolean('setup');

        if (! $event->docusealTemplate) {
            return to_route('events.documents.edit', ['event' => $event, 'setup' => $setup ?: null]);
        }

        return view('events.fields', [
            'event' => $event,
            'setup' => $setup,
            'sharedWith' => $event->docusealTemplate->events()->active()
                ->whereKeyNot($event)
                ->orderBy('starts_on')
                ->pluck('name'),
        ]);
    }
}

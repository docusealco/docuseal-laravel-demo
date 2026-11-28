<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventShareController extends Controller
{
    public function __invoke(Event $event): View|RedirectResponse
    {
        if (! $event->docusealTemplate) {
            return to_route('events.documents.edit', ['event' => $event, 'setup' => true]);
        }

        return view('events.share', ['event' => $event]);
    }
}

<?php

namespace App\Http\Controllers;

class EventShareController extends Controller
{
    public function show(string $eventId)
    {
        $event = $this->find(current_account()->events()->active(), $eventId);

        if (! $event->docusealTemplate) {
            return redirect("/events/{$event->id}/documents?setup=true");
        }

        return view('event_share.show', compact('event'));
    }
}

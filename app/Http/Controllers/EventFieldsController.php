<?php

namespace App\Http\Controllers;

use App\DocusealUtils;
use Illuminate\Http\Request;

class EventFieldsController extends Controller
{
    public function show(Request $request, string $eventId)
    {
        $event = $this->find(current_account()->events()->active(), $eventId);

        if (! $event->docusealTemplate) {
            return redirect(path_with_query("/events/{$event->id}/documents", ['setup' => $request->query('setup')]));
        }

        $builderToken = DocusealUtils::builderToken(current_account(), $event->docusealTemplate);
        $sharedWith = $event->docusealTemplate->events()->active()->whereKeyNot($event->id)->orderBy('starts_on')
            ->pluck('name');

        return view('event_fields.show', compact('event', 'builderToken', 'sharedWith'));
    }
}

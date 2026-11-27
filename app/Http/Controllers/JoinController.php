<?php

namespace App\Http\Controllers;

use App\DocusealUtils;
use App\Exceptions\DocusealApiError;
use App\Models\Attendee;
use App\Models\Document;
use App\Models\Event;
use Illuminate\Http\Request;

class JoinController extends Controller
{
    public function show(Request $request, string $slug)
    {
        [$event, $registered] = $this->loadEvent($request, $slug);
        $attendee = new Attendee;

        return view('join.show', compact('event', 'registered', 'attendee'));
    }

    public function update(Request $request, string $slug)
    {
        [$event, $registered] = $this->loadEvent($request, $slug);

        if (! $event->registrationOpen()) {
            return redirect("/join/{$event->slug}");
        }

        $attendee = new Attendee([
            ...$this->permitted($request, 'attendee', ['name', 'email']),
            'account_id' => $event->account_id,
            'event_id' => $event->id,
        ]);

        if (! $attendee->validate()) {
            return response()->view('join.show', compact('event', 'registered', 'attendee'), 422);
        }

        try {
            $docusealSubmission = DocusealUtils::createSubmission(
                $event->docusealTemplate,
                [['name' => $attendee->name, 'email' => $attendee->email, 'values' => ['Full Name' => $attendee->name]]]
            );
        } catch (DocusealApiError) {
            $attendee->errors[] = 'Registration is unavailable right now. Please contact the organizer.';

            return response()->view('join.show', compact('event', 'registered', 'attendee'), 422);
        }

        $docusealSubmitter = $docusealSubmission->docusealSubmitters->first();
        $attendee->docuseal_submitter_id = $docusealSubmitter->id;
        $attendee->save();

        Document::create([
            'account_id' => $event->account_id,
            'docuseal_template_id' => $event->docuseal_template_id,
            'docuseal_submission_id' => $docusealSubmission->id,
            'attendee_id' => $attendee->id,
        ]);

        $request->session()->put("registrations.{$event->id}", $docusealSubmitter->slug);

        return redirect("/sign/{$docusealSubmitter->slug}");
    }

    private function loadEvent(Request $request, string $slug): array
    {
        $event = Event::active()->where('slug', $slug)->firstOrFail();
        $registeredSlug = $request->session()->get("registrations.{$event->id}");
        $registered = is_string($registeredSlug)
            ? $event->attendees()
                ->join('docuseal_submitters', 'docuseal_submitters.id', '=', 'attendees.docuseal_submitter_id')
                ->where('docuseal_submitters.slug', $registeredSlug)
                ->select('attendees.*')->first()
            : null;

        return [$event, $registered];
    }
}

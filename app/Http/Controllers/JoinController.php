<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttendeeRequest;
use App\Models\Attendee;
use App\Models\Event;
use App\Services\Docuseal;
use Docuseal\ApiException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JoinController extends Controller
{
    public function show(Request $request, Event $event): View
    {
        return view('join.show', [
            'event' => $event,
            'registered' => $this->registeredAttendee($request, $event),
        ]);
    }

    public function store(StoreAttendeeRequest $request, Event $event, Docuseal $docuseal): RedirectResponse
    {
        if (! $event->isRegistrationOpen()) {
            return to_route('join.show', $event);
        }

        $attendee = $request->validated();

        try {
            $submission = $docuseal->createSubmission($event->docusealTemplate, [
                [...$attendee, 'values' => ['Full Name' => $attendee['name']], 'metadata' => ['event_id' => $event->id]],
            ]);
        } catch (ApiException $e) {
            report($e);

            return back()->withInput()->with('error', 'Registration is unavailable right now. Please contact the organizer.');
        }

        $submitter = $submission->docusealSubmitters->first();

        DB::transaction(function () use ($event, $attendee, $submission, $submitter) {
            $event->attendees()
                ->create([...$attendee, 'account_id' => $event->account_id, 'docuseal_submitter_id' => $submitter->id])
                ->document()
                ->create([
                    'account_id' => $event->account_id,
                    'docuseal_template_id' => $event->docuseal_template_id,
                    'docuseal_submission_id' => $submission->id,
                ]);
        });

        $request->session()->put("registrations.{$event->id}", $submitter->slug);

        return to_route('sign.show', $submitter);
    }

    private function registeredAttendee(Request $request, Event $event): ?Attendee
    {
        $slug = $request->session()->get("registrations.{$event->id}");

        return is_string($slug)
            ? $event->attendees()->with('docusealSubmitter')->whereRelation('docusealSubmitter', 'slug', $slug)->first()
            : null;
    }
}

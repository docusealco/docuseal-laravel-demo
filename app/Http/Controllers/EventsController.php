<?php

namespace App\Http\Controllers;

use App\Models\Event;
use DateTime;
use Illuminate\Http\Request;

class EventsController extends Controller
{
    public function index(Request $request)
    {
        $account = current_account();
        $counts = ['' => $account->events()->active()->count(), 'true' => $account->events()->archived()->count()];
        $events = $request->query('archived') !== null ? $account->events()->archived() : $account->events()->active();
        [$events, $pagination] = $this->paginate($events->with('docusealTemplate')->orderBy('starts_on'));
        $registeredCounts = $account->attendees()->groupBy('event_id')->selectRaw('event_id, count(*) as count')
            ->pluck('count', 'event_id');
        $signedCounts = $account->attendees()
            ->join('docuseal_submitters', 'docuseal_submitters.id', '=', 'attendees.docuseal_submitter_id')
            ->whereNotNull('docuseal_submitters.completed_at')
            ->groupBy('event_id')->selectRaw('event_id, count(*) as count')->pluck('count', 'event_id');

        return view('events.index', compact('counts', 'events', 'pagination', 'registeredCounts', 'signedCounts'));
    }

    public function show(string $id)
    {
        $event = $this->find(current_account()->events(), $id);
        $attendees = $event->attendees()
            ->with(['docusealSubmitter', 'document.docusealSubmission.docusealSubmitters'])
            ->orderByDesc('created_at');
        [$attendees, $pagination] = $this->paginate($attendees);

        return view('events.show', compact('event', 'attendees', 'pagination'));
    }

    public function new()
    {
        $event = new Event([
            'account_id' => current_account()->id,
            'kind' => 'conference',
            'starts_on' => today()->addMonthNoOverflow(),
        ]);

        return view('events.new', compact('event'));
    }

    public function edit(string $id)
    {
        return view('events.edit', ['event' => $this->find(current_account()->events()->active(), $id)]);
    }

    public function create(Request $request)
    {
        $event = new Event(['account_id' => current_account()->id, ...$this->eventParams($request)]);

        if ($event->validate()) {
            $event->save();

            return redirect("/events/{$event->id}/documents?setup=true");
        }

        return response()->view('events.new', compact('event'), 422);
    }

    public function update(Request $request, string $id)
    {
        $event = $this->find(current_account()->events()->active(), $id);
        $event->fill($this->eventParams($request));

        if ($event->validate()) {
            $event->save();

            return redirect("/events/{$event->id}")->with('notice', 'The event has been updated.');
        }

        return response()->view('events.edit', compact('event'), 422);
    }

    public function destroy(string $id)
    {
        $this->find(current_account()->events()->active(), $id)->update(['archived_at' => now()]);

        return redirect('/events')->with('notice', 'The event has been archived.');
    }

    private function eventParams(Request $request): array
    {
        $params = $this->permitted($request, 'event', ['name', 'kind', 'starts_on', 'description']);

        if (array_key_exists('starts_on', $params)) {
            $date = DateTime::createFromFormat('!Y-m-d', $params['starts_on']);

            $params['starts_on'] = $date && $date->format('Y-m-d') === $params['starts_on'] ? $params['starts_on'] : null;
        }

        return $params;
    }
}

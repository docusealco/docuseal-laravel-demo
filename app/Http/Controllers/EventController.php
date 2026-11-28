<?php

namespace App\Http\Controllers;

use App\Enums\EventKind;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $account = $request->user();
        $archived = $request->boolean('archived');

        $events = $account->events()
            ->when($archived, fn (Builder $query) => $query->archived(), fn (Builder $query) => $query->active())
            ->with('docusealTemplate')
            ->withCount(['attendees', 'attendees as signed_attendees_count' => fn (Builder $query) => $query->signed()])
            ->orderBy('starts_on')
            ->simplePaginate()
            ->withQueryString();

        return view('events.index', [
            'events' => $events,
            'archived' => $archived,
            'counts' => [
                'active' => $account->events()->active()->count(),
                'archived' => $account->events()->archived()->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('events.create', [
            'event' => new Event(['kind' => EventKind::Conference, 'starts_on' => today()->addMonthNoOverflow()]),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $event = $request->user()->events()->create($request->validated());

        return to_route('events.documents.edit', ['event' => $event, 'setup' => true]);
    }

    public function show(Event $event): View
    {
        $attendees = $event->attendees()
            ->with(['docusealSubmitter', 'document.docusealSubmission.docusealSubmitters'])
            ->latest()
            ->simplePaginate()
            ->withQueryString();

        return view('events.show', [
            'event' => $event->loadCount('attendees'),
            'attendees' => $attendees,
        ]);
    }

    public function edit(Event $event): View
    {
        return view('events.edit', ['event' => $event]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return to_route('events.show', $event)->with('status', 'The event has been updated.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->archive();

        return to_route('events.index')->with('status', 'The event has been archived.');
    }
}

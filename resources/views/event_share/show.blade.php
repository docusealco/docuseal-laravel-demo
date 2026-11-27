@extends('layouts.application')
@section('content')
@include('shared.event_steps', ['current' => 'Share'])
<div class="mx-auto max-w-xl text-center">
  <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">{{ $event->name }} {{ $event->registrationOpen() ? 'is ready' : 'is closed' }}</h1>
  <p class="mt-1 mb-8 text-base text-neutral-500">
    @if ($event->registrationOpen())
      Share the registration link. Attendees register and sign <span class="text-neutral-950">{{ $event->docusealTemplate->name }}</span> as the final step.
    @else
      The event date has passed, so the registration link no longer accepts attendees. Change the date to reopen it.
    @endif
  </p>
  @include('shared.share_link', ['event' => $event])
  <a class="mt-8 inline-flex h-11 items-center justify-center rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="/events/{{ $event->id }}">Go to event</a>
</div>
@endsection

@extends('layouts.application')
@section('full_width', '1')
@section('builder', '1')
@section('fixed_height', '1')
@section('head')
  <script src="{{ \App\DocusealUtils::builderScriptUrl() }}"></script>
@endsection
@section('content')
@if (request()->query('setup') !== null)
  @include('shared.event_steps', ['current' => 'Fields'])
@endif
<div class="mb-0.5 border-b border-neutral-200">
  <div class="mx-auto flex w-full max-w-[1600px] flex-col gap-3 px-4 py-2 sm:flex-row sm:items-center sm:justify-between">
    <p class="hidden max-w-4xl text-base text-neutral-500 sm:block">
      Mark where attendees fill in and sign <span class="text-neutral-950">{{ $event->docusealTemplate->name }}</span>. Add at least one field; changes are saved automatically.
      @if ($sharedWith->isNotEmpty())
        <span class="text-neutral-950">This document is also used by {{ to_sentence($sharedWith) }}, so changes apply there too.</span>
      @endif
    </p>
    @if (request()->query('setup') !== null)
      <div class="grid shrink-0 grid-cols-2 gap-2 sm:flex">
        <a class="inline-flex h-11 items-center justify-center rounded-md border border-neutral-500 bg-white px-5 text-base font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="/events/{{ $event->id }}/documents?setup=true">Back</a>
        <fields-required class="grid inert:opacity-40" inert>
          <a class="inline-flex h-11 items-center justify-center rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="/events/{{ $event->id }}/share">Continue</a>
        </fields-required>
      </div>
    @else
      <fields-required class="grid inert:opacity-40" inert>
        <a class="inline-flex h-11 shrink-0 items-center justify-center rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="/events/{{ $event->id }}">Done</a>
      </fields-required>
    @endif
  </div>
</div>
@include('shared.builder', ['token' => $builderToken, 'template' => $event->docusealTemplate, 'roles' => 'Attendee', 'fieldTypes' => ['text', 'signature', 'initials', 'date', 'number', 'image', 'checkbox', 'multiple', 'file', 'radio', 'select', 'phone']])
@endsection

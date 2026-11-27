@extends('layouts.application')
@section('title', $event->name)
@section('public', '1')
@section('brand_path', "/join/{$event->slug}")
@section('content')
@include('shared.join_steps', ['current' => 'Register'])
<div class="mx-auto max-w-xl">
  <p class="text-sm font-medium text-neutral-500">{{ $event->kindLabel() }} &middot; {{ l_date($event->starts_on, 'long') }} &middot; {{ $event->account->name }}</p>
  <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $event->name }}</h1>
  <div class="mt-4 space-y-4 text-base/7 text-neutral-700">{{ simple_format($event->description) }}</div>
  @if ($registered)
    <div class="mt-8 flex flex-col gap-3 rounded-xl border border-neutral-500 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-6">
      <p class="text-base">
        You registered as <span class="font-medium">{{ $registered->name }}</span>.
        <span class="text-neutral-500">{{ $registered->completed() ? 'Your documents are signed.' : 'Your documents are not signed yet.' }}</span>
      </p>
      <a class="inline-flex h-11 shrink-0 items-center justify-center rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="/sign/{{ $registered->slug() }}">{{ $registered->completed() ? 'View confirmation' : 'Continue to signing' }}</a>
    </div>
  @endif
  @if ($event->registrationOpen())
    <form class="mt-8 space-y-4 rounded-xl border border-neutral-200 p-4 sm:p-6" action="/join/{{ $event->slug }}" accept-charset="UTF-8" method="post">
      <input type="hidden" name="_method" value="put">
      @csrf
      <div>
        <h2 class="text-lg font-semibold tracking-tight">{{ $registered ? 'Register someone else' : 'Register' }}</h2>
        <p class="text-base text-neutral-500">{{ $registered ? 'Each person registers with their own email and signs' : 'You sign' }} {{ $event->docusealTemplate->name }} in the next step.</p>
      </div>
      @include('shared.errors', ['record' => $attendee])
      <div>
        <label class="mb-1.5 block text-sm font-medium" for="attendee_name">Full name</label>
        <input required="required" autocomplete="name" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" type="text" @if ($attendee->name !== null) value="{{ $attendee->name }}" @endif name="attendee[name]" id="attendee_name">
      </div>
      <div>
        <label class="mb-1.5 block text-sm font-medium" for="attendee_email">Email</label>
        <input required="required" autocomplete="email" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" type="email" @if ((request()->input('attendee.email') ?? $attendee->email) !== null) value="{{ is_string(request()->input('attendee.email')) ? request()->input('attendee.email') : $attendee->email }}" @endif name="attendee[email]" id="attendee_email">
      </div>
      <button name="button" type="submit" class="group inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60">
        @include('shared.spinner')
        {{ $registered ? 'Register and sign' : 'Continue to signing' }}
      </button>
    </form>
  @else
    <p class="mt-8 rounded-lg border border-dashed border-neutral-300 p-5 text-center text-base text-neutral-500">{{ $event->starts_on < today() ? 'Registration is closed for this event.' : 'Registration is not open yet. Please check back later.' }}</p>
  @endif
</div>
@endsection

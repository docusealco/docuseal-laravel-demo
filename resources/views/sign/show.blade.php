@php
  $name = $event?->name ?? $submission->docusealTemplate->name;
@endphp
<x-layout :title="$name" public :embed="$completed ? null : 'form'" :brand-url="$event ? route('join.show', $event) : route('sign.show', $submitter)">
@if ($event)
  <x-slot:steps>
    <x-steps.join :current="$completed ? 'Done' : 'Sign'" />
  </x-slot:steps>
@endif
@if ($completed)
  <div class="mx-auto max-w-xl text-center">
    <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-black text-white"><x-icon.check class="size-6" /></span>
    @if ($event)
      <h1 class="mt-4 text-2xl font-semibold tracking-tight sm:text-3xl">You're registered, {{ $submitter->name }}</h1>
      <p class="mt-2 text-base text-neutral-500">
        Your signed documents for <span class="text-neutral-950">{{ $event->name }}</span> are with {{ $event->account->name }}. Keep a copy for yourself.
        See you on {{ $event->starts_on->format('F d, Y') }}.
      </p>
    @else
      <h1 class="mt-4 text-2xl font-semibold tracking-tight sm:text-3xl">Thank you, {{ $submitter->name }}</h1>
      <p class="mt-2 text-base text-neutral-500">
        You signed <span class="text-neutral-950">{{ $name }}</span> for {{ $submission->account->name }}. Keep a copy for yourself.
      </p>
    @endif
    <x-download-button :src="route('sign.download', $submitter)" label="Download signed copy" class="mt-8 inline-flex h-11 items-center justify-center gap-2 rounded-md border border-neutral-500 bg-white px-5 text-base font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" />
  </div>
@else
  <p class="border-b border-neutral-200 px-4 py-2 text-center text-sm text-neutral-500">
    <span class="font-medium text-neutral-950">{{ $name }}</span> &middot; Signing as {{ $submitter->name }}
  </p>
  <x-docuseal-form :submitter="$submitter" :email="$submitter->email" :completed-redirect-url="route('sign.show', [$submitter, 'completed' => 'true'])" />
@endif
</x-layout>

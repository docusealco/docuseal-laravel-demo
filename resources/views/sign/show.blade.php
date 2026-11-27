@extends('layouts.application')
@php
  $name = $event?->name ?? $submission->docusealTemplate->name;
  $completed = $submitter->completed() || request()->query('completed') !== null;
@endphp
@section('title', $name)
@section('public', '1')
@section('brand_path', $event ? "/join/{$event->slug}" : "/sign/{$submitter->slug}")
@if ($event)
  @include('shared.join_steps', ['current' => $completed ? 'Done' : 'Sign'])
@endif
@unless ($completed)
  @section('full_width', '1')
  @section('fixed_height', '1')
  @section('head')
    <script src="{{ \App\DocusealUtils::formScriptUrl() }}"></script>
  @endsection
@endunless
@section('content')
@if ($completed)
  <div class="mx-auto max-w-xl text-center">
    <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-black text-white">{{ svg_icon('check', 'size-6') }}</span>
    @if ($event)
      <h1 class="mt-4 text-2xl font-semibold tracking-tight sm:text-3xl">You're registered, {{ $submitter->name }}</h1>
      <p class="mt-2 text-base text-neutral-500">
        Your signed documents for <span class="text-neutral-950">{{ $event->name }}</span> are with {{ $event->account->name }}. Keep a copy for yourself.
        See you on {{ l_date($event->starts_on, 'long') }}.
      </p>
    @else
      <h1 class="mt-4 text-2xl font-semibold tracking-tight sm:text-3xl">Thank you, {{ $submitter->name }}</h1>
      <p class="mt-2 text-base text-neutral-500">
        You signed <span class="text-neutral-950">{{ $name }}</span> for {{ $submission->account->name }}. Keep a copy for yourself.
      </p>
    @endif
    @include('shared.download_button', ['src' => "/sign/{$submitter->slug}/download", 'label' => 'Download signed copy', 'class' => 'mt-8 inline-flex h-11 items-center justify-center gap-2 rounded-md border border-neutral-500 bg-white px-5 text-base font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black'])
  </div>
@else
  <p class="border-b border-neutral-200 px-4 py-2 text-center text-sm text-neutral-500">
    <span class="font-medium text-neutral-950">{{ $name }}</span> &middot; Signing as {{ $submitter->name }}
  </p>
  <div class="relative flex min-h-0 flex-1 flex-col">
    @include('shared.embed_loading')
    @include('shared.form', ['src' => \App\DocusealUtils::formUrl().'/'.$submitter->slug, 'class' => 'block min-h-0 flex-1 overflow-y-auto', 'email' => $submitter->email, 'completedRedirectUrl' => url("/sign/{$submitter->slug}").'?completed=true', 'role' => null, 'token' => null])
  </div>
@endif
@endsection

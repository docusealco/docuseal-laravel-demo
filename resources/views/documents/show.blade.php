@extends('layouts.application')
@section('title', $document->docusealTemplate->name)
@section('full_width', '1')
@section('fixed_height', '1')
@section('head')
  <script src="{{ \App\DocusealUtils::formScriptUrl() }}"></script>
@endsection
@section('content')
<div class="border-b border-neutral-200">
  <div class="mx-auto flex w-full max-w-[1648px] flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
    <div class="min-w-0">
      @php
        $event = $document->attendee?->event;
      @endphp
      <a class="inline-flex items-center gap-1.5 text-sm text-neutral-500 hover:text-neutral-950" href="{{ $event ? "/events/{$event->id}" : '/documents' }}">
        {{ svg_icon('arrow_left', 'size-4 shrink-0') }}
        {{ $event ? $event->name : 'Documents' }}
      </a>
      <p class="truncate text-base">
        <span class="font-medium">{{ to_sentence($document->docusealSubmitters()->pluck('name')) }}</span>
        <span class="text-neutral-500">&middot; {{ $document->docusealTemplate->name }} &middot; {{ $document->completed() ? 'Signed '.l_date($document->completedAt(), 'long') : ($document->expired() ? 'Expired' : 'Not signed yet') }}{{ $document->archived_at ? ' · Archived' : '' }}</span>
      </p>
    </div>
    @if ($document->completed())
      <div class="flex shrink-0 gap-2">
        @include('shared.download_button', ['src' => "/documents/{$document->id}/audit_log", 'label' => 'Audit log', 'class' => 'inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-md border border-neutral-500 bg-white px-5 text-base font-medium whitespace-nowrap hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black'])
        @include('shared.download_button', ['src' => "/documents/{$document->id}/download", 'label' => 'Download', 'class' => 'inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black'])
      </div>
    @endif
  </div>
</div>
<div class="relative flex min-h-0 flex-1 flex-col">
  @include('shared.embed_loading')
  @include('shared.form', ['src' => \App\DocusealUtils::formUrl().'/'.$document->docusealSubmitters()->first()->slug, 'class' => 'block min-h-0 flex-1 overflow-y-auto', 'token' => $formToken, 'preview' => true, 'role' => null, 'email' => null])
</div>
@endsection

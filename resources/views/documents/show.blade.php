<x-layout :title="$document->docusealTemplate->name" embed="form">
<div class="border-b border-neutral-200">
  <div class="mx-auto flex w-full max-w-[1648px] flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
    <div class="min-w-0">
      @php
        $event = $document->attendee?->event;
      @endphp
      <a class="inline-flex items-center gap-1.5 text-sm text-neutral-500 hover:text-neutral-950" href="{{ $event ? route('events.show', $event) : route('documents.index') }}">
        <x-icon.arrow-left class="size-4 shrink-0" />
        {{ $event ? $event->name : 'Documents' }}
      </a>
      <p class="truncate text-base">
        <span class="font-medium">{{ $document->submitters->pluck('name')->join(', ', ' and ') }}</span>
        <span class="text-neutral-500">&middot; {{ $document->docusealTemplate->name }} &middot; {{ $document->isCompleted() ? 'Signed '.$document->completed_at->format('F d, Y') : ($document->isExpired() ? 'Expired' : 'Not signed yet') }}{{ $document->isArchived() ? ' · Archived' : '' }}</span>
      </p>
    </div>
    @if ($document->isCompleted())
      <div class="flex shrink-0 gap-2">
        <x-download-button :src="route('documents.audit-log', $document)" label="Audit log" class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-md border border-neutral-500 bg-white px-5 text-base font-medium whitespace-nowrap hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" />
        <x-download-button :src="route('documents.download', $document)" label="Download" class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" />
      </div>
    @endif
  </div>
</div>
<x-docuseal-form :submitter="$document->submitters->first()" preview />
</x-layout>

@extends('layouts.application')
@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Documents</h1>
    <p class="mt-1 text-base text-neutral-500">Documents you sent for signing without an event, and the ones attendees sign when they register.</p>
  </div>
  <a class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="/documents/new">
    {{ svg_icon('plus', 'size-4 shrink-0') }}
    New document
  </a>
</div>
@php
  $currentTab = filled(request()->query('tab')) ? request()->query('tab') : '';
@endphp
<nav class="mt-8 flex flex-wrap items-center gap-1 text-base font-medium">
  @foreach (['' => 'All', 'attendees' => 'Event registrations', 'sent' => 'One-off', 'archived' => 'Archived'] as $tab => $tabLabel)
    @continue($tab === 'archived' && $counts[$tab] === 0 && $currentTab !== $tab)
    <a @if ($currentTab === $tab) aria-current="page" @endif class="inline-flex h-9 items-center gap-1.5 rounded-md px-3 whitespace-nowrap {{ $currentTab === $tab ? 'bg-neutral-100 text-neutral-950' : 'text-neutral-500 hover:text-neutral-950' }}" href="{{ path_with_query('/documents', ['tab' => $tab ?: null]) }}">
      {{ $tabLabel }} <span class="font-normal text-neutral-500">{{ $counts[$tab] }}</span>
    </a>
  @endforeach
</nav>
@if ($documents->isEmpty())
  <div class="mt-3 rounded-xl border border-dashed border-neutral-300 p-8 text-center text-base text-neutral-500">
    {{ ['attendees' => 'No attendee has registered yet.', 'archived' => 'No archived documents.'][request()->query('tab')] ?? 'Nothing sent yet. Send a template or a PDF for signing, without an event.' }}
  </div>
@else
  <div class="mt-3 rounded-xl border border-neutral-200 md:overflow-x-auto">
    <table class="w-full text-left text-base">
      <thead class="hidden border-b border-neutral-200 bg-neutral-50 text-xs tracking-wide text-neutral-600 uppercase md:table-header-group">
        <tr>
          <th class="px-6 py-3 font-medium">Signers</th>
          <th class="px-6 py-3 font-medium">Document</th>
          <th class="px-6 py-3 font-medium">Status</th>
          <th class="px-6 py-3"></th>
        </tr>
      </thead>
      <tbody class="block divide-y divide-neutral-200 md:table-row-group">
        @foreach ($documents as $document)
          @php
            $submitters = $document->docusealSubmitters();
            $attendee = $document->attendee;
            $viewable = $document->archived_at === null || $document->completed();
            $path = $document->draft() ? "/documents/{$document->id}/edit" : "/documents/{$document->id}";
          @endphp
          <tr class="relative block p-4 md:table-row md:p-0 {{ $viewable ? 'hover:bg-neutral-50' : '' }}">
            <td class="block space-y-2 md:table-cell md:px-6 md:py-4">
              @if ($document->draft())
                <p class="font-medium">@if ($viewable)<a class="after:absolute after:inset-0" href="{{ $path }}">No signers yet</a>@else No signers yet @endif</p>
              @endif
              @foreach ($submitters as $index => $submitter)
                <div class="flex items-center justify-between gap-4">
                  <div class="min-w-0">
                    <p class="font-medium">@if ($index === 0 && $viewable)<a class="after:absolute after:inset-0" href="{{ $path }}">{{ $submitter->name }}</a>@else{{ $submitter->name }}@endif</p>
                    <p class="truncate text-sm text-neutral-500">{{ implode(' · ', array_filter([$submitters->count() > 1 ? $submitter->role : null, $submitter->email ?? 'No email'], fn ($value) => $value !== null)) }}</p>
                  </div>
                  @unless ($submitter->completed() || $document->expired() || $document->archived_at)
                    <clipboard-copy class="relative z-10 inline-block shrink-0" data-text="{{ url("/sign/{$submitter->slug}") }}">
                      <button type="button" title="Copy the signing link for {{ $submitter->name }}" class="group inline-grid h-8 cursor-pointer items-center justify-items-center rounded-md border border-neutral-300 bg-white px-2.5 text-xs font-medium whitespace-nowrap text-neutral-700 hover:border-neutral-500 hover:text-neutral-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black">
                        <span class="col-start-1 row-start-1 inline-flex items-center gap-1.5 group-data-copied:invisible">{{ svg_icon('copy', 'size-3.5 shrink-0') }}Copy link</span>
                        <span class="invisible col-start-1 row-start-1 inline-flex items-center gap-1.5 group-data-copied:visible">{{ svg_icon('check', 'size-3.5 shrink-0') }}Copied</span>
                      </button>
                    </clipboard-copy>
                  @endunless
                </div>
              @endforeach
            </td>
            <td class="mt-2 block md:mt-0 md:table-cell md:px-6 md:py-4">
              <p>{{ $document->docusealTemplate->name }}</p>
              <p class="text-sm text-neutral-500">{{ $attendee ? $attendee->event->name : l_date($document->created_at, 'long') }}</p>
            </td>
            <td class="mt-2 block md:mt-0 md:table-cell md:px-6 md:py-4">
              @include('shared.status', ['status' => $document->status(), 'completedAt' => $document->completedAt()])
            </td>
            <td class="mt-3 block md:mt-0 md:table-cell md:px-6 md:py-4">
              <div class="relative z-10 flex gap-2 w-fit md:ml-auto">
                @if ($viewable)
                  <a class="inline-flex h-10 items-center gap-2 rounded-md border border-neutral-500 bg-white px-3 text-sm font-medium whitespace-nowrap hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black md:h-9" href="{{ $path }}">
                    {{ svg_icon($document->draft() ? 'pencil' : 'eye', 'size-4 shrink-0') }}
                    {{ $document->draft() ? 'Continue' : 'View' }}
                  </a>
                @endif
                @if ($document->completed())
                  @include('shared.download_button', ['src' => "/documents/{$document->id}/download", 'label' => 'Download', 'class' => 'inline-flex h-10 items-center gap-2 rounded-md border border-neutral-500 bg-white px-3 text-sm font-medium whitespace-nowrap hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black md:h-9'])
                @endif
                @if ($document->archived_at)
                  <span class="ml-3 inline-flex items-center text-sm whitespace-nowrap text-neutral-500">Archived {{ l_date($document->archived_at, 'short') }}</span>
                @else
                  <form data-confirm="Archive this document? Its signing links stop working. It stays listed under Archived." class="button_to" method="post" action="/documents/{{ $document->id }}">
                    <input type="hidden" name="_method" value="delete">
                    <button title="Archive" aria-label="Archive document" class="group inline-flex h-10 cursor-pointer items-center justify-center rounded-md border border-neutral-500 bg-white gap-2 px-3 md:w-9 md:px-0 text-sm font-medium whitespace-nowrap hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60 md:h-9" type="submit">
                      @include('shared.spinner')
                      {{ svg_icon('archive', 'size-4 shrink-0 group-disabled:hidden') }}
                      <span class="md:hidden">Archive</span>
                    </button>
                    @csrf
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif
@include('shared.pagination', ['pagination' => $pagination])
@endsection

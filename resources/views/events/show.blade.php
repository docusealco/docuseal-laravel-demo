<x-layout>
<div class="flex flex-wrap items-start justify-between gap-4">
  <div>
    <a class="-mt-3 inline-flex h-11 items-center gap-1.5 text-base text-neutral-500 hover:text-neutral-950" href="{{ route('events.index', $event->isArchived() ? ['archived' => 'true'] : []) }}">
      <x-icon.arrow-left class="size-4 shrink-0" />
      Events
    </a>
    <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">{{ $event->name }}</h1>
    <p class="mt-2 text-base text-neutral-500">{{ $event->kind->label() }} &middot; {{ $event->starts_on->format('F d, Y') }}{{ $event->archived_at ? ' · Archived '.$event->archived_at->format('F d, Y') : '' }}</p>
  </div>
  @unless ($event->archived_at)
    <div class="flex gap-2">
      <a class="inline-flex h-11 items-center justify-center rounded-md border border-neutral-500 bg-white px-5 text-base font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="{{ route('events.edit', $event) }}">Edit</a>
      <form onsubmit="return confirm('Archive this event? Registration closes and the event leaves your list. Its documents stay in Documents.')" method="post" action="{{ route('events.destroy', $event) }}">
        @method('DELETE')
        <button class="group inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-md border border-neutral-500 bg-white px-5 text-base font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60" type="submit">
          <x-spinner />
          <x-icon.archive class="size-4 shrink-0 group-disabled:hidden" />
          Archive
        </button>
        @csrf
      </form>
    </div>
  @endunless
</div>
@if (filled($event->description))
  <p class="mt-6 max-w-prose text-base/7 text-neutral-700 whitespace-pre-line">{{ $event->description }}</p>
@endif
<section class="mt-10 rounded-xl border border-neutral-200 p-4 sm:p-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h2 class="text-lg font-semibold tracking-tight">Waivers and agreements</h2>
      <p class="text-base text-neutral-500">{{ $event->docusealTemplate?->name ?? ($event->archived_at ? 'No documents attached.' : 'Registration opens once documents are attached.') }}</p>
    </div>
    @unless ($event->archived_at)
      <div class="flex gap-2">
        @if ($event->docusealTemplate)
          <a class="inline-flex h-11 items-center justify-center gap-2 rounded-md border border-neutral-500 bg-white px-5 text-base font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="{{ route('events.fields', $event) }}">
            <x-icon.pencil class="size-4 shrink-0" />
            Edit fields
          </a>
          <a class="inline-flex h-11 items-center justify-center rounded-md border border-neutral-500 bg-white px-5 text-base font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="{{ route('events.documents.edit', $event) }}">Replace</a>
        @else
          <a class="inline-flex h-11 items-center justify-center rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="{{ route('events.documents.edit', [$event, 'setup' => true]) }}">Add documents</a>
        @endif
      </div>
    @endunless
  </div>
  @if ($event->docusealTemplate && ! $event->archived_at)
    <div class="mt-5 border-t border-neutral-200 pt-5">
      <h2 class="mb-1.5 text-sm font-medium">Registration link</h2>
      @unless ($event->isRegistrationOpen())
        <p class="mb-3 text-sm text-neutral-500">Registration is closed because the event date has passed.</p>
      @endunless
      <x-share-link :event="$event" />
    </div>
  @endif
</section>
<section class="mt-10">
  <h2 class="text-lg font-semibold tracking-tight">Attendees <span class="font-normal text-neutral-500">{{ $event->attendees_count }}</span></h2>
  @if ($attendees->isEmpty())
    <div class="mt-3 rounded-xl border border-dashed border-neutral-300 p-8 text-center text-base text-neutral-500">
      <x-icon.users class="mx-auto mb-3 size-8 text-neutral-500" />
      No registrations yet.
    </div>
  @else
    <div class="mt-3 rounded-xl border border-neutral-200 md:overflow-x-auto">
      <table class="w-full text-left text-base">
        <thead class="hidden border-b border-neutral-200 bg-neutral-50 text-xs tracking-wide text-neutral-600 uppercase md:table-header-group">
          <tr>
            <th class="px-6 py-3 font-medium">Name</th>
            <th class="px-6 py-3 font-medium">Email</th>
            <th class="px-6 py-3 font-medium">Registered</th>
            <th class="px-6 py-3 font-medium">Status</th>
            <th class="px-6 py-3"></th>
          </tr>
        </thead>
        <tbody class="block divide-y divide-neutral-200 md:table-row-group">
          @foreach ($attendees as $attendee)
            @php
              $viewable = $attendee->document->isViewable();
            @endphp
            <tr class="relative grid grid-cols-[1fr_auto] items-center gap-x-4 gap-y-2 p-4 hover:bg-neutral-50 md:table-row md:p-0">
              <td class="block font-medium md:table-cell md:px-6 md:py-4">
                @if ($viewable)
                  <a class="after:absolute after:inset-0" href="{{ route('documents.show', $attendee->document) }}">{{ $attendee->name }}</a>
                @else
                  {{ $attendee->name }}
                @endif
              </td>
              <td class="col-start-1 row-start-2 block truncate text-sm text-neutral-500 md:table-cell md:px-6 md:py-4 md:text-base">{{ $attendee->email }}</td>
              <td class="hidden text-neutral-500 md:table-cell md:px-6 md:py-4">{{ $attendee->created_at->format('M d') }}</td>
              <td class="col-start-2 row-start-1 block justify-self-end md:table-cell md:px-6 md:py-4">
                <x-status-badge :status="$attendee->document->status" :completed-at="$attendee->docusealSubmitter->completed_at" />
              </td>
              <td class="col-span-2 row-start-3 block md:table-cell md:px-6 md:py-4 md:text-right">
                <div class="relative z-10 flex gap-2 w-fit md:ml-auto">
                  @if ($viewable)
                    <a class="inline-flex h-10 items-center gap-2 rounded-md border border-neutral-500 bg-white px-3 text-sm font-medium whitespace-nowrap hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black md:h-9" href="{{ route('documents.show', $attendee->document) }}">
                      <x-icon.eye class="size-4 shrink-0" />
                      View
                    </a>
                  @else
                    <span class="text-sm whitespace-nowrap text-neutral-500">Document archived</span>
                  @endif
                  @if ($attendee->docusealSubmitter->isCompleted())
                    <x-download-button :src="route('documents.download', $attendee->document)" label="Download" class="inline-flex h-10 items-center gap-2 rounded-md border border-neutral-500 bg-white px-3 text-sm font-medium whitespace-nowrap hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black md:h-9" />
                  @elseif (! $attendee->document->isExpired() && ! $attendee->document->archived_at)
                    <clipboard-copy class="inline-block" data-text="{{ route('sign.show', $attendee->docusealSubmitter) }}">
                      <button type="button" title="Copy the signing link for this attendee" class="group inline-grid h-10 cursor-pointer items-center justify-items-center rounded-md border border-neutral-500 bg-white px-3 text-sm font-medium whitespace-nowrap hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black md:h-9">
                        <span class="col-start-1 row-start-1 inline-flex items-center gap-2 group-data-copied:invisible"><x-icon.copy class="size-4 shrink-0" />Copy link</span>
                        <span class="invisible col-start-1 row-start-1 inline-flex items-center gap-2 group-data-copied:visible"><x-icon.check class="size-4 shrink-0" />Copied</span>
                      </button>
                    </clipboard-copy>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
  {{ $attendees->links() }}
</section>
</x-layout>

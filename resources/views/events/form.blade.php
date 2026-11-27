<form class="space-y-6" action="{{ $event->exists ? "/events/{$event->id}" : '/events' }}" accept-charset="UTF-8" method="post">
  @if ($event->exists)
    <input type="hidden" name="_method" value="patch">
  @endif
  @csrf
  @include('shared.errors', ['record' => $event])
  <div>
    <label class="mb-1.5 block text-sm font-medium" for="event_name">Name</label>
    <input required="required" autofocus="autofocus" autocomplete="off" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" type="text" @if ($event->name !== null) value="{{ $event->name }}" @endif name="event[name]" id="event_name">
  </div>
  <div>
    <span class="mb-1.5 block text-sm font-medium">Event type</span>
    <div class="grid grid-cols-3 gap-2">
      @foreach (\App\Models\Event::KINDS as $kind => $kindLabel)
        <label class="flex h-11 cursor-pointer items-center justify-center rounded-md border border-neutral-500 px-3 text-base font-medium hover:bg-neutral-50 has-checked:border-black has-checked:bg-black has-checked:text-white has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-black">
          <input class="sr-only" type="radio" value="{{ $kind }}" @if ($event->kind === $kind) checked="checked" @endif name="event[kind]" id="event_kind_{{ $kind }}">
          {{ $kindLabel }}
        </label>
      @endforeach
    </div>
  </div>
  <div>
    <label class="mb-1.5 block text-sm font-medium" for="event_starts_on">Date</label>
    <input required="required" min="{{ min(array_filter([today(), $event->getOriginal('starts_on')]))->toDateString() }}" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" @if ($event->starts_on) value="{{ $event->starts_on->toDateString() }}" @endif type="date" name="event[starts_on]" id="event_starts_on">
  </div>
  <div>
    <label class="mb-1.5 block text-sm font-medium" for="event_description">Description</label>
    <textarea rows="4" class="block w-full rounded-md border border-neutral-500 px-3.5 py-2.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" name="event[description]" id="event_description">
{{ $event->description }}</textarea>
  </div>
  <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
    <a class="inline-flex h-11 items-center justify-center rounded-md border border-neutral-500 bg-white px-5 text-base font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="{{ $event->exists ? "/events/{$event->id}" : '/events' }}">Cancel</a>
    <button name="button" type="submit" class="group inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60">
      @include('shared.spinner')
      {{ $submit }}
    </button>
  </div>
</form>

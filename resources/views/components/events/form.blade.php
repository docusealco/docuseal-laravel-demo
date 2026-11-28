@props(['event', 'submit'])

<form class="space-y-6" action="{{ $event->exists ? route('events.update', $event) : route('events.store') }}" method="post">
  @if ($event->exists)
    @method('PATCH')
  @endif
  @csrf
  <x-form-errors />
  <div>
    <label class="mb-1.5 block text-sm font-medium" for="name">Name</label>
    <input required autofocus autocomplete="off" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" type="text" value="{{ old('name', $event->name) }}" name="name" id="name">
  </div>
  <div>
    <span class="mb-1.5 block text-sm font-medium">Event type</span>
    <div class="grid grid-cols-3 gap-2">
      @foreach (App\Enums\EventKind::cases() as $kind)
        <label class="flex h-11 cursor-pointer items-center justify-center rounded-md border border-neutral-500 px-3 text-base font-medium hover:bg-neutral-50 has-checked:border-black has-checked:bg-black has-checked:text-white has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-black">
          <input class="sr-only" type="radio" value="{{ $kind->value }}" @checked(old('kind', $event->kind?->value) === $kind->value) name="kind" id="kind_{{ $kind->value }}">
          {{ $kind->label() }}
        </label>
      @endforeach
    </div>
  </div>
  <div>
    <label class="mb-1.5 block text-sm font-medium" for="starts_on">Date</label>
    <input required min="{{ min(today(), $event->getOriginal('starts_on') ?? today())->toDateString() }}" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" value="{{ old('starts_on', $event->starts_on?->toDateString()) }}" type="date" name="starts_on" id="starts_on">
  </div>
  <div>
    <label class="mb-1.5 block text-sm font-medium" for="description">Description</label>
    <textarea rows="4" class="block w-full rounded-md border border-neutral-500 px-3.5 py-2.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" name="description" id="description">
{{ old('description', $event->description) }}</textarea>
  </div>
  <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
    <a class="inline-flex h-11 items-center justify-center rounded-md border border-neutral-500 bg-white px-5 text-base font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="{{ $event->exists ? route('events.show', $event) : route('events.index') }}">Cancel</a>
    <button type="submit" class="group inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60">
      <x-spinner />
      {{ $submit }}
    </button>
  </div>
</form>

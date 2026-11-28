<x-layout>
@if ($setup)
  <x-slot:steps>
    <x-steps.event current="Documents" />
  </x-slot:steps>
@endif
<div class="mx-auto max-w-xl">
  <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Waivers and agreements</h1>
  <p class="mt-1 mb-8 text-base text-neutral-500">Attendees of <span class="text-neutral-950">{{ $event->name }}</span> sign these when they register.</p>
  @if ($event->docusealTemplate && $event->attendees_count > 0)
    <p class="mb-8 rounded-md border border-neutral-500 px-4 py-3 text-sm">
      {{ $event->attendees_count }} {{ Str::plural('attendee', $event->attendees_count) }} already registered with <span class="font-medium">{{ $event->docusealTemplate->name }}</span> and keep that document. A new document applies to people who register from now on.
    </p>
  @endif
  <x-form-errors />
  <form enctype="multipart/form-data" class="space-y-4 rounded-xl border border-neutral-200 p-4 sm:p-6" action="{{ route('events.templates.store', [$event, 'setup' => $setup ?: null]) }}" method="post">
    @csrf
    <div>
      <h2 class="text-lg font-semibold tracking-tight">Upload files</h2>
      <p class="text-base text-neutral-500">Upload one or more PDFs. Next you mark where attendees fill in and sign.</p>
    </div>
    <input multiple accept="application/pdf" required class="block w-full cursor-pointer rounded-md border border-dashed border-neutral-500 p-5 text-sm text-neutral-500 hover:border-neutral-400 file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-black file:px-3 file:py-1.5 file:text-base file:text-white" type="file" name="files[]" id="files">
    <div>
      <label class="mb-1.5 block text-sm font-medium" for="name">Name (optional)</label>
      <input placeholder="Defaults to the file name" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" type="text" name="name" id="name">
    </div>
    <div class="flex justify-end">
      <button type="submit" class="group inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60 sm:w-auto">
        <x-spinner />
        <x-icon.upload class="size-4 shrink-0 group-disabled:hidden" />
        Upload and add fields
      </button>
    </div>
  </form>
  @if ($templates->isNotEmpty())
    <div class="my-6 flex items-center gap-4 text-sm text-neutral-500">
      <span class="h-px flex-1 bg-neutral-200"></span>OR<span class="h-px flex-1 bg-neutral-200"></span>
    </div>
    <form class="space-y-4 rounded-xl border border-neutral-200 p-4 sm:p-6" action="{{ route('events.documents.update', [$event, 'setup' => $setup ?: null]) }}" method="post">
      @method('PATCH')
      @csrf
      <div>
        <h2 class="text-lg font-semibold tracking-tight">Use one of your templates</h2>
        <p class="text-base text-neutral-500">Documents you uploaded before, with fields already in place. Events that use the same document share its fields.</p>
      </div>
      <div class="space-y-2">
        @foreach ($templates as $template)
          <label class="flex h-11 cursor-pointer items-center gap-3 rounded-md border border-neutral-500 px-3.5 text-base hover:bg-neutral-50 has-checked:border-black has-checked:ring-1 has-checked:ring-black">
            <input required class="accent-black" type="radio" value="{{ $template->id }}" @checked($template->id === $event->docuseal_template_id) name="template_id" id="template_id_{{ $template->id }}">
            <span class="flex-1">{{ $template->name }}</span>
            <span class="text-sm text-neutral-500">{{ $template->created_at->format('M d') }}</span>
          </label>
        @endforeach
      </div>
      {{ $templates->links() }}
      <div class="flex justify-end">
        <button type="submit" class="group inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60 sm:w-auto">
          <x-spinner />
          Use template
        </button>
      </div>
    </form>
  @endif
  <p class="mt-4 text-center text-base">
    <a class="inline-flex h-11 items-center text-neutral-500 underline-offset-4 hover:underline" href="{{ route('events.show', $event) }}">{{ $setup ? 'Skip for now' : 'Cancel' }}</a>
  </p>
</div>
</x-layout>

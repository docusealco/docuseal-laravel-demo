<x-layout :title="$event->name" public :brand-url="route('join.show', $event)">
<x-slot:steps>
  <x-steps.join current="Register" />
</x-slot:steps>
<div class="mx-auto max-w-xl">
  <p class="text-sm font-medium text-neutral-500">{{ $event->kind->label() }} &middot; {{ $event->starts_on->format('F d, Y') }} &middot; {{ $event->account->name }}</p>
  <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $event->name }}</h1>
  <p class="mt-4 text-base/7 text-neutral-700 whitespace-pre-line">{{ $event->description }}</p>
  @if ($registered)
    <div class="mt-8 flex flex-col gap-3 rounded-xl border border-neutral-500 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-6">
      <p class="text-base">
        You registered as <span class="font-medium">{{ $registered->name }}</span>.
        <span class="text-neutral-500">{{ $registered->docusealSubmitter->isCompleted() ? 'Your documents are signed.' : 'Your documents are not signed yet.' }}</span>
      </p>
      <a class="inline-flex h-11 shrink-0 items-center justify-center rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="{{ route('sign.show', $registered->docusealSubmitter) }}">{{ $registered->docusealSubmitter->isCompleted() ? 'View confirmation' : 'Continue to signing' }}</a>
    </div>
  @endif
  @if ($event->isRegistrationOpen())
    <form class="mt-8 space-y-4 rounded-xl border border-neutral-200 p-4 sm:p-6" action="{{ route('join.store', $event) }}" method="post">
      @csrf
      <div>
        <h2 class="text-lg font-semibold tracking-tight">{{ $registered ? 'Register someone else' : 'Register' }}</h2>
        <p class="text-base text-neutral-500">{{ $registered ? 'Each person registers with their own email and signs' : 'You sign' }} {{ $event->docusealTemplate->name }} in the next step.</p>
      </div>
      <x-form-errors />
      <div>
        <label class="mb-1.5 block text-sm font-medium" for="name">Full name</label>
        <input required autocomplete="name" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" type="text" value="{{ old('name') }}" name="name" id="name">
      </div>
      <div>
        <label class="mb-1.5 block text-sm font-medium" for="email">Email</label>
        <input required autocomplete="email" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" type="email" value="{{ old('email') }}" name="email" id="email">
      </div>
      <button type="submit" class="group inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60">
        <x-spinner />
        {{ $registered ? 'Register and sign' : 'Continue to signing' }}
      </button>
    </form>
  @else
    <p class="mt-8 rounded-lg border border-dashed border-neutral-300 p-5 text-center text-base text-neutral-500">{{ $event->isPast() ? 'Registration is closed for this event.' : 'Registration is not open yet. Please check back later.' }}</p>
  @endif
</div>
</x-layout>

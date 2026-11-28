<x-layout>
<x-slot:steps>
  <x-steps.event current="Details" />
</x-slot:steps>
<div class="mx-auto max-w-xl">
  <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">New event</h1>
  <p class="mt-1 mb-8 text-base text-neutral-500">Describe the event. Waivers and agreements come next.</p>
  <x-events.form :event="$event" submit="Continue" />
</div>
</x-layout>

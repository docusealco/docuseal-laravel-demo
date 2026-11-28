<x-layout :title="$template->name">
<div class="mx-auto max-w-xl">
  <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">New document</h1>
  <p class="mt-1 mb-8 text-base text-neutral-500">
    Invite {{ count($roles) === 1 ? 'the signer' : 'the '.count($roles).' signers' }} of <span class="text-neutral-950">{{ $template->name }}</span>.
    DocuSeal can email the signing link to signers with an email; you can also copy each link and share it yourself.
  </p>
  <x-documents.invite-form :action="route('templates.documents.store', $template)" :template="$template" :roles="$roles" />
  <p class="mt-4 text-center text-base">
    <a class="inline-flex h-11 items-center text-neutral-500 underline-offset-4 hover:underline" href="{{ route('documents.create') }}">Choose another template</a>
  </p>
</div>
</x-layout>

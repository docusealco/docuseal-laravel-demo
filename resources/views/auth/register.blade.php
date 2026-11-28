<x-layout>
<div class="mx-auto max-w-sm">
  <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Create an account</h1>
  <p class="mt-1 text-base text-neutral-500">Start with an empty workspace for your own events.</p>
  <form class="mt-8 space-y-4" action="{{ route('register.store') }}" method="post">
    @csrf
    <x-form-errors />
    <div>
      <label class="mb-1.5 block text-sm font-medium" for="name">Organization name</label>
      <input required autofocus autocomplete="organization" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" type="text" value="{{ old('name') }}" name="name" id="name">
    </div>
    <div>
      <label class="mb-1.5 block text-sm font-medium" for="email">Email</label>
      <input required autocomplete="email" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" type="email" value="{{ old('email') }}" name="email" id="email">
    </div>
    <div>
      <label class="mb-1.5 block text-sm font-medium" for="password">Password</label>
      <input required minlength="6" autocomplete="new-password" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none" type="password" name="password" id="password">
    </div>
    <button type="submit" class="group inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60">
      <x-spinner />
      Create account
    </button>
  </form>
  @if ($canSignIn)
    <p class="mt-6 text-base text-neutral-500">
      Already have one? <a class="text-neutral-950 underline underline-offset-4" href="{{ route('login') }}">Sign in</a>
    </p>
  @endif
</div>
</x-layout>

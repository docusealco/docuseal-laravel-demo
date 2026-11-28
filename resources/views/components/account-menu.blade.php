<details class="group relative">
  <summary class="flex h-11 cursor-pointer list-none items-center gap-1.5 text-base font-medium whitespace-nowrap group-open:before:fixed group-open:before:inset-0 group-open:before:z-10 group-open:before:cursor-default [&::-webkit-details-marker]:hidden">
    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-black text-xs font-medium text-white">{{ Str::upper(Str::substr($account->name, 0, 1)) }}</span>
    <span class="hidden max-w-64 truncate md:inline">{{ $account->name }}</span>
    <x-icon.chevron-down class="size-4 shrink-0 text-neutral-500 group-open:rotate-180" />
  </summary>
  <div class="absolute right-0 z-20 mt-1 w-64 rounded-xl border border-neutral-200 bg-white p-1.5 shadow-lg">
    @if ($demoAccounts->isNotEmpty())
      <p class="px-2.5 pt-1.5 pb-1 text-xs font-medium text-neutral-500">Switch to a demo account</p>
    @endif
    @foreach ($demoAccounts as $demoAccount)
      <form method="post" action="{{ route('login.store') }}">
        @csrf
        <input type="hidden" name="email" value="{{ $demoAccount->email }}">
        <input type="hidden" name="password" value="{{ App\Models\Account::DEMO_PASSWORD }}">
        <button class="flex w-full cursor-pointer items-center gap-2.5 rounded-md px-2.5 py-2 text-left hover:bg-neutral-100 disabled:cursor-wait disabled:opacity-60" type="submit">
          <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-black text-xs font-medium text-white">{{ Str::substr($demoAccount->name, 0, 1) }}</span>
          <span class="truncate font-medium">{{ $demoAccount->name }}</span>
        </button>
      </form>
    @endforeach
    <div @class(['mt-1.5 border-t border-neutral-200 pt-1.5' => $demoAccounts->isNotEmpty()])>
      <form method="post" action="{{ route('logout') }}">
        @csrf
        <button class="flex w-full cursor-pointer items-center gap-2.5 rounded-md px-2.5 py-2 text-left font-medium hover:bg-neutral-100 disabled:cursor-wait disabled:opacity-60" type="submit">
          <x-icon.logout class="size-4 shrink-0" />
          Sign out
        </button>
      </form>
    </div>
  </div>
</details>

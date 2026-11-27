<!DOCTYPE html>
<html lang="en">
  <head>
    <title>@yield('title', 'Event Registrations')</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-param" content="_token">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/icon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('head')
  </head>
  <body class="flex flex-col bg-white text-neutral-950 antialiased {{ $__env->hasSection('fixed_height') ? 'h-dvh overflow-hidden' : 'min-h-dvh' }}">
    <header class="sticky top-0 z-30 shrink-0 border-b border-neutral-200 bg-white">
      @php
        $currentAccount = current_account();
        $public = $__env->hasSection('public');
        $headerWidth = match (true) {
            $__env->hasSection('builder') => 'max-w-[1600px] px-4',
            $__env->hasSection('full_width') => 'max-w-[1648px] px-4 sm:px-6 lg:px-8',
            default => 'max-w-6xl px-4 sm:px-6 lg:px-8',
        };
      @endphp
      <div class="mx-auto flex h-14 w-full items-center justify-between gap-2 md:grid md:gap-4 md:h-16 md:grid-cols-[1fr_auto_1fr] {{ $headerWidth }}">
        <a class="inline-flex h-11 items-center gap-2.5 text-base font-semibold tracking-tight whitespace-nowrap" href="@yield('brand_path', $currentAccount ? '/' : '/session/new')">
          <img src="/icon.svg" alt="Event Registrations" class="size-7">
          <span class="{{ $__env->hasSection('steps') || ($currentAccount && ! $public) ? 'hidden md:inline' : '' }}">Event Registrations</span>
        </a>
        <div>
          @if ($currentAccount && ! $public && ! $__env->hasSection('steps'))
            @include('shared.nav')
          @else
            @yield('steps')
          @endif
        </div>
        <div class="flex items-center justify-end gap-5 text-sm">
          @if ($currentAccount && ! $public)
            <details class="group relative">
              <summary class="flex h-11 cursor-pointer list-none items-center gap-1.5 text-base font-medium whitespace-nowrap group-open:before:fixed group-open:before:inset-0 group-open:before:z-10 group-open:before:cursor-default [&::-webkit-details-marker]:hidden">
                <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-black text-xs font-medium text-white">{{ mb_strtoupper(mb_substr($currentAccount->name, 0, 1)) }}</span>
                <span class="hidden max-w-64 truncate md:inline">{{ $currentAccount->name }}</span>
                {{ svg_icon('chevron_down', 'size-4 shrink-0 text-neutral-500 group-open:rotate-180') }}
              </summary>
              <div class="absolute right-0 z-20 mt-1 w-64 rounded-xl border border-neutral-200 bg-white p-1.5 shadow-lg">
                @php
                  $otherEmails = \App\Models\Account::whereIn('email', array_column(\App\Models\Account::DEMO_ACCOUNTS, 'email'))->whereKeyNot($currentAccount->id)->pluck('email')->all();
                  $otherAccounts = array_filter(\App\Models\Account::DEMO_ACCOUNTS, fn ($account) => in_array($account['email'], $otherEmails));
                @endphp
                @if ($otherAccounts)
                  <p class="px-2.5 pt-1.5 pb-1 text-xs font-medium text-neutral-500">Switch to a demo account</p>
                @endif
                @foreach ($otherAccounts as $account)
                  <form class="button_to" method="post" action="/session">
                    <button class="flex w-full cursor-pointer items-center gap-2.5 rounded-md px-2.5 py-2 text-left hover:bg-neutral-100 disabled:cursor-wait disabled:opacity-60" type="submit">
                      <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-black text-xs font-medium text-white">{{ mb_substr($account['name'], 0, 1) }}</span>
                      <span class="truncate font-medium">{{ $account['name'] }}</span>
                    </button>
                    @csrf
                    <input type="hidden" name="email" value="{{ $account['email'] }}">
                    <input type="hidden" name="password" value="{{ \App\Models\Account::DEMO_PASSWORD }}">
                  </form>
                @endforeach
                <div class="{{ $otherAccounts ? 'mt-1.5 border-t border-neutral-200 pt-1.5' : '' }}">
                  <form class="button_to" method="post" action="/session">
                    <input type="hidden" name="_method" value="delete">
                    <button class="flex w-full cursor-pointer items-center gap-2.5 rounded-md px-2.5 py-2 text-left font-medium hover:bg-neutral-100 disabled:cursor-wait disabled:opacity-60" type="submit">
                      {{ svg_icon('logout', 'size-4 shrink-0') }}
                      Sign out
                    </button>
                    @csrf
                  </form>
                </div>
              </div>
            </details>
          @endif
        </div>
      </div>
    </header>
    @unless (\App\DocusealUtils::isConfigured() || $public)
      <p class="border-b border-neutral-200 bg-neutral-50 px-4 py-3 text-center text-sm sm:px-6">
        DocuSeal is not connected, so documents and signing are unavailable. Set <span class="font-mono">DOCUSEAL_API_KEY</span> and <span class="font-mono">DOCUSEAL_USER_EMAIL</span> in <span class="font-mono">.env</span> and restart the server.
      </p>
    @endunless
    @if ($alert ?? session('alert'))
      <p class="border-b border-red-200 bg-red-50 px-4 py-3 text-center text-sm font-medium text-red-700 sm:px-6">{{ $alert ?? session('alert') }}</p>
    @elseif (session('notice'))
      <p class="border-b border-neutral-200 bg-neutral-50 px-4 py-3 text-center text-sm font-medium sm:px-6">{{ session('notice') }}</p>
    @endif
    <main class="{{ $__env->hasSection('full_width') ? 'flex min-h-0 flex-1 flex-col' : 'mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 sm:py-12 lg:px-8' }}">
      @yield('content')
    </main>
  </body>
</html>

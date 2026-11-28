@props(['title' => null, 'embed' => null, 'public' => false, 'brandUrl' => null])
@inject('docuseal', 'App\Services\Docuseal')
@php
  $signedIn = auth()->check() && ! $public;
  $brandUrl ??= auth()->check() ? route('events.index') : route('login');
  $headerWidth = match ($embed) {
      'builder' => 'max-w-[1600px] px-4',
      'form' => 'max-w-[1648px] px-4 sm:px-6 lg:px-8',
      default => 'max-w-6xl px-4 sm:px-6 lg:px-8',
  };
@endphp
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>{{ $title ?? config('app.name') }}</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
  </head>
  <body class="flex flex-col bg-white text-neutral-950 antialiased {{ $embed ? 'h-dvh overflow-hidden' : 'min-h-dvh' }}">
    <header class="sticky top-0 z-30 shrink-0 border-b border-neutral-200 bg-white">
      <div class="mx-auto flex h-14 w-full items-center justify-between gap-2 md:grid md:gap-4 md:h-16 md:grid-cols-[1fr_auto_1fr] {{ $headerWidth }}">
        <a class="inline-flex h-11 items-center gap-2.5 text-base font-semibold tracking-tight whitespace-nowrap" href="{{ $brandUrl }}">
          <img src="{{ asset('icon.svg') }}" alt="{{ config('app.name') }}" class="size-7">
          <span class="{{ isset($steps) || $signedIn ? 'hidden md:inline' : '' }}">{{ config('app.name') }}</span>
        </a>
        <div>
          @isset($steps)
            {{ $steps }}
          @elseif ($signedIn)
            <x-nav />
          @endisset
        </div>
        <div class="flex items-center justify-end gap-5 text-sm">
          @if ($signedIn)
            <x-account-menu />
          @endif
        </div>
      </div>
    </header>
    @unless ($docuseal->isConfigured() || $public)
      <p class="border-b border-neutral-200 bg-neutral-50 px-4 py-3 text-center text-sm sm:px-6">
        DocuSeal is not connected, so documents and signing are unavailable. Set <span class="font-mono">DOCUSEAL_API_KEY</span> and <span class="font-mono">DOCUSEAL_USER_EMAIL</span> in <span class="font-mono">.env</span> and restart the server.
      </p>
    @endunless
    @if (session('error'))
      <p class="border-b border-red-200 bg-red-50 px-4 py-3 text-center text-sm font-medium text-red-700 sm:px-6">{{ session('error') }}</p>
    @elseif (session('status'))
      <p class="border-b border-neutral-200 bg-neutral-50 px-4 py-3 text-center text-sm font-medium sm:px-6">{{ session('status') }}</p>
    @endif
    <main class="{{ $embed ? 'flex min-h-0 flex-1 flex-col' : 'mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 sm:py-12 lg:px-8' }}">
      {{ $slot }}
    </main>
  </body>
</html>

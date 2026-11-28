@props(['route', 'counts', 'archived' => false])
@if ($counts['archived'] > 0 || $archived)
  <nav class="mt-8 flex flex-wrap items-center gap-1 text-base font-medium">
    @foreach (['active' => 'Active', 'archived' => 'Archived'] as $tab => $label)
      @php
        $current = $archived === ($tab === 'archived');
      @endphp
      <a @if ($current) aria-current="page" @endif class="inline-flex h-9 items-center gap-1.5 rounded-md px-3 {{ $current ? 'bg-neutral-100 text-neutral-950' : 'text-neutral-500 hover:text-neutral-950' }}" href="{{ route($route, $tab === 'archived' ? ['archived' => 'true'] : []) }}">
        {{ $label }} <span class="font-normal text-neutral-500">{{ $counts[$tab] }}</span>
      </a>
    @endforeach
  </nav>
@else
  <div class="mt-5"></div>
@endif

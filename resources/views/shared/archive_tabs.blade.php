@if ($counts['true'] > 0 || request()->query('archived') !== null)
  <nav class="mt-8 flex flex-wrap items-center gap-1 text-base font-medium">
    @foreach (['' => 'Active', 'true' => 'Archived'] as $archived => $label)
      @php
        $current = (filled(request()->query('archived')) ? request()->query('archived') : '') === $archived;
      @endphp
      <a @if ($current) aria-current="page" @endif class="inline-flex h-9 items-center gap-1.5 rounded-md px-3 {{ $current ? 'bg-neutral-100 text-neutral-950' : 'text-neutral-500 hover:text-neutral-950' }}" href="{{ path_with_query($path, ['archived' => $archived ?: null]) }}">
        {{ $label }} <span class="font-normal text-neutral-500">{{ $counts[$archived] }}</span>
      </a>
    @endforeach
  </nav>
@else
  <div class="mt-5"></div>
@endif

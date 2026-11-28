<nav class="flex items-center gap-0.5 text-sm font-medium md:gap-1 md:text-base">
  @foreach (['events' => 'Events', 'documents' => 'Documents', 'templates' => 'Templates'] as $resource => $label)
    @php
      $current = request()->routeIs("{$resource}.*");
    @endphp
    <a @if ($current) aria-current="page" @endif class="inline-flex h-9 items-center rounded-md px-2 md:px-3 {{ $current ? 'bg-neutral-100 text-neutral-950' : 'text-neutral-500 hover:text-neutral-950' }}" href="{{ route("{$resource}.index") }}">{{ $label }}</a>
  @endforeach
</nav>

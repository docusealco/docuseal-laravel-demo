@php
  $controller = class_basename(request()->route()?->getControllerClass() ?? '');
  $links = [
      'Events' => ['/', str_starts_with($controller, 'Event')],
      'Documents' => ['/documents', str_starts_with($controller, 'Document')],
      'Templates' => ['/templates', str_starts_with($controller, 'Template')],
  ];
@endphp
<nav class="flex items-center gap-0.5 text-sm font-medium md:gap-1 md:text-base">
  @foreach ($links as $label => [$path, $current])
    <a @if ($current) aria-current="page" @endif class="inline-flex h-9 items-center rounded-md px-2 md:px-3 {{ $current ? 'bg-neutral-100 text-neutral-950' : 'text-neutral-500 hover:text-neutral-950' }}" href="{{ $path }}">{{ $label }}</a>
  @endforeach
</nav>

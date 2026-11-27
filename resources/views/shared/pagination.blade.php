@if ($pagination['page'] > 1 || $pagination['next'])
  @php
    $link = 'inline-flex h-10 items-center gap-2 rounded-md border border-neutral-500 bg-white px-3 text-sm font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black';
    $disabled = 'inline-flex h-10 items-center gap-2 rounded-md border border-neutral-200 px-3 text-sm font-medium text-neutral-400';
    // Rails resolves the events index to the root route, so its page links point at "/".
    $path = request()->getPathInfo() === '/events' ? '/' : request()->getPathInfo();
  @endphp
  <nav class="mt-4 flex items-center justify-between gap-4" aria-label="Pagination">
    @if ($pagination['page'] > 1)
      <a class="{{ $link }}" rel="prev" href="{{ path_with_query($path, [...request()->query(), 'page' => $pagination['page'] - 1]) }}">
        {{ svg_icon('arrow_left', 'size-4 shrink-0') }}
        Previous
      </a>
    @else
      <span class="{{ $disabled }}">{{ svg_icon('arrow_left', 'size-4 shrink-0') }}Previous</span>
    @endif
    <span class="text-sm text-neutral-500">Page {{ $pagination['page'] }}</span>
    @if ($pagination['next'])
      <a class="{{ $link }}" rel="next" href="{{ path_with_query($path, [...request()->query(), 'page' => $pagination['page'] + 1]) }}">
        Next
        {{ svg_icon('arrow_right', 'size-4 shrink-0') }}
      </a>
    @else
      <span class="{{ $disabled }}">Next{{ svg_icon('arrow_right', 'size-4 shrink-0') }}</span>
    @endif
  </nav>
@endif

@if ($paginator->hasPages())
  @php
    $link = 'inline-flex h-10 items-center gap-2 rounded-md border border-neutral-500 bg-white px-3 text-sm font-medium hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black';
    $disabled = 'inline-flex h-10 items-center gap-2 rounded-md border border-neutral-200 px-3 text-sm font-medium text-neutral-400';
  @endphp
  <nav class="mt-4 flex items-center justify-between gap-4" aria-label="Pagination">
    @if ($paginator->onFirstPage())
      <span class="{{ $disabled }}"><x-icon.arrow-left class="size-4 shrink-0" />Previous</span>
    @else
      <a class="{{ $link }}" rel="prev" href="{{ $paginator->previousPageUrl() }}">
        <x-icon.arrow-left class="size-4 shrink-0" />
        Previous
      </a>
    @endif
    <span class="text-sm text-neutral-500">Page {{ $paginator->currentPage() }}</span>
    @if ($paginator->hasMorePages())
      <a class="{{ $link }}" rel="next" href="{{ $paginator->nextPageUrl() }}">
        Next
        <x-icon.arrow-right class="size-4 shrink-0" />
      </a>
    @else
      <span class="{{ $disabled }}">Next<x-icon.arrow-right class="size-4 shrink-0" /></span>
    @endif
  </nav>
@endif

@props(['steps', 'current'])
@php
  $current = array_search($current, $steps);
@endphp
<ol class="flex items-center gap-1.5 text-sm sm:gap-3">
  @foreach ($steps as $index => $step)
    @if ($index > 0)
      <li class="h-px w-2 sm:w-8 {{ $index <= $current ? 'bg-black' : 'bg-neutral-300' }}"></li>
    @endif
    <li class="flex items-center gap-1.5 sm:gap-2 {{ $index > $current ? 'text-neutral-500' : '' }}">
      @if ($index < $current)
        <span class="flex size-6 shrink-0 items-center sm:size-7 justify-center rounded-full bg-black text-xs text-white"><x-icon.check class="size-4" /></span>
      @elseif ($index == $current)
        <span class="flex size-6 shrink-0 items-center sm:size-7 justify-center rounded-full bg-black text-xs font-medium text-white">{{ $index + 1 }}</span>
      @else
        <span class="flex size-6 shrink-0 items-center sm:size-7 justify-center rounded-full border border-neutral-500 text-xs">{{ $index + 1 }}</span>
      @endif
      <span class="{{ $index == $current ? 'font-medium' : 'hidden sm:inline' }}">{{ $step }}</span>
    </li>
  @endforeach
</ol>

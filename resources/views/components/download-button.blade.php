@props(['src', 'label' => 'Download'])
<download-button class="inline-block" data-src="{{ $src }}">
  <button type="button" {{ $attributes->class('group cursor-pointer disabled:cursor-wait disabled:opacity-60') }}>
    <x-spinner />
    <x-icon.download class="size-4 shrink-0 group-disabled:hidden" />
    {{ $label }}
  </button>
</download-button>

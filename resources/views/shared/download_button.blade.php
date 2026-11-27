<download-button class="inline-block" data-src="{{ $src }}">
  <button type="button" class="group cursor-pointer {{ $class }} disabled:cursor-wait disabled:opacity-60">
    @include('shared.spinner')
    {{ svg_icon('download', 'size-4 shrink-0 group-disabled:hidden') }}
    {{ $label ?? 'Download' }}
  </button>
</download-button>

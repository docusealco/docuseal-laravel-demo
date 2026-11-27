@extends('layouts.application')
@section('title', $template->name)
@section('full_width', '1')
@section('fixed_height', '1')
@section('head')
  <script src="{{ \App\DocusealUtils::formScriptUrl() }}"></script>
@endsection
@section('content')
<div class="border-b border-neutral-200">
  <div class="mx-auto flex w-full max-w-[1648px] items-center justify-between gap-3 px-4 py-2 sm:px-6 lg:px-8">
    <div class="flex min-w-0 flex-wrap items-center gap-x-3 gap-y-1">
      <p class="truncate text-base text-neutral-500">
        Signing preview of <span class="text-neutral-950">{{ $template->name }}</span>
      </p>
      @if (count($template->roles) > 1)
        <nav class="flex items-center gap-1 text-sm font-medium">
          @foreach ($template->roles as $templateRole)
            <a @if ($templateRole === $role) aria-current="page" @endif class="inline-flex h-9 items-center rounded-md px-3 whitespace-nowrap {{ $templateRole === $role ? 'bg-neutral-100 text-neutral-950' : 'text-neutral-500 hover:text-neutral-950' }}" href="{{ path_with_query("/templates/{$template->id}/preview", ['role' => $templateRole]) }}">{{ $templateRole }}</a>
          @endforeach
        </nav>
      @endif
    </div>
    <a class="inline-flex h-11 items-center justify-center gap-2 rounded-md border border-neutral-500 bg-white px-5 text-base font-medium whitespace-nowrap hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black shrink-0" href="/templates/{{ $template->id }}">Exit preview</a>
  </div>
</div>
<div class="relative flex min-h-0 flex-1 flex-col">
  @include('shared.embed_loading')
  @include('shared.form', ['src' => \App\DocusealUtils::templateFormUrl().'/'.$template->slug, 'class' => 'block min-h-0 flex-1 overflow-y-auto', 'dryRun' => true, 'role' => $role])
</div>
@endsection

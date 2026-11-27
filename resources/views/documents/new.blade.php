@extends('layouts.application')
@section('content')
<div class="mx-auto max-w-xl">
  <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">New document</h1>
  @if ($template)
    <p class="mt-1 mb-8 text-base text-neutral-500">
      Invite {{ count($roles) === 1 ? 'the signer' : 'the '.count($roles).' signers' }} of <span class="text-neutral-950">{{ $template->name }}</span>.
      DocuSeal can email the signing link to signers with an email; you can also copy each link and share it yourself.
    </p>
    @include('documents.invite_form', ['url' => '/documents', 'method' => 'post', 'templateId' => $template->id, 'roles' => $roles, 'message' => $message])
    <p class="mt-4 text-center text-base">
      <a class="inline-flex h-11 items-center text-neutral-500 underline-offset-4 hover:underline" href="/documents/new">Choose another template</a>
    </p>
  @else
    <p class="mt-1 mb-8 text-base text-neutral-500">Send a document for signing without an event. Choose one of your templates or upload a PDF; next you invite its signers.</p>
    @if ($templates->isNotEmpty())
      <div class="space-y-2">
        @foreach ($templates as $item)
          <a class="flex h-11 w-full items-center gap-3 rounded-md border border-neutral-500 px-3.5 text-left text-base hover:border-black hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="/documents/new?template_id={{ $item->id }}">
            <span class="flex-1 truncate">{{ $item->name }}</span>
            <span class="text-sm text-neutral-500">{{ l_date($item->created_at, 'short') }}</span>
            {{ svg_icon('arrow_right', 'size-4 shrink-0 text-neutral-500') }}
          </a>
        @endforeach
      </div>
      @include('shared.pagination', ['pagination' => $pagination])
      <div class="my-6 flex items-center gap-4 text-sm text-neutral-500">
        <span class="h-px flex-1 bg-neutral-200"></span>OR<span class="h-px flex-1 bg-neutral-200"></span>
      </div>
    @endif
    <form enctype="multipart/form-data" class="space-y-4 rounded-xl border border-neutral-200 p-4 sm:p-6" action="/documents" accept-charset="UTF-8" method="post">
      @csrf
      <div>
        <h2 class="text-lg font-semibold tracking-tight">Upload files</h2>
        <p class="text-base text-neutral-500">Upload one or more PDFs. Next you place the fields for each signer.</p>
      </div>
      <input multiple="multiple" accept="application/pdf" required="required" class="block w-full cursor-pointer rounded-md border border-dashed border-neutral-500 p-5 text-sm text-neutral-500 hover:border-neutral-400 file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-black file:px-3 file:py-1.5 file:text-base file:text-white" type="file" name="files[]" id="files">
      <div class="flex justify-end">
        <button name="button" type="submit" class="group inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60 sm:w-auto">
          @include('shared.spinner')
          {{ svg_icon('upload', 'size-4 shrink-0 group-disabled:hidden') }}
          Upload and add fields
        </button>
      </div>
    </form>
    <p class="mt-4 text-center text-base">
      <a class="inline-flex h-11 items-center text-neutral-500 underline-offset-4 hover:underline" href="/documents">Cancel</a>
    </p>
  @endif
</div>
@endsection

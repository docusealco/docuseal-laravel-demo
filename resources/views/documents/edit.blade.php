@extends('layouts.application')
@section('title', $template->name)
@if (request()->query('step') === 'signers')
  @include('shared.document_steps', ['current' => 'Signers'])
@else
  @include('shared.document_steps', ['current' => 'Fields'])
  @section('full_width', '1')
  @section('builder', '1')
  @section('fixed_height', '1')
  @section('head')
    <script src="{{ \App\DocusealUtils::builderScriptUrl() }}"></script>
  @endsection
@endif
@section('content')
@if (request()->query('step') === 'signers')
  <div class="mx-auto max-w-xl">
    <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Invite signers</h1>
    <p class="mt-1 mb-8 text-base text-neutral-500">
      Invite {{ count($roles) === 1 ? 'the signer' : 'the '.count($roles).' signers' }} of <span class="text-neutral-950">{{ $template->name }}</span>.
      DocuSeal can email the signing link to signers with an email; you can also copy each link and share it yourself.
    </p>
    @include('documents.invite_form', ['url' => "/documents/{$document->id}", 'method' => 'patch', 'templateId' => null, 'roles' => $roles, 'message' => $message])
    <p class="mt-4 text-center text-base">
      <a class="inline-flex h-11 items-center text-neutral-500 underline-offset-4 hover:underline" href="/documents/{{ $document->id }}/edit">Back to fields</a>
    </p>
  </div>
@else
  <div class="mb-0.5 border-b border-neutral-200">
    <div class="mx-auto flex w-full max-w-[1600px] flex-col gap-3 px-4 py-2 sm:flex-row sm:items-center sm:justify-between">
      <p class="hidden max-w-4xl text-base text-neutral-500 sm:block">
        Place the fields signers fill in and sign on <span class="text-neutral-950">{{ $template->name }}</span>. Add at least one field; changes are saved automatically.
        To add a second signing party, click the + icon next to the first party.
      </p>
      <fields-required class="grid shrink-0 inert:opacity-40" inert>
        <a class="inline-flex h-11 items-center justify-center rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" href="/documents/{{ $document->id }}/edit?step=signers">Next</a>
      </fields-required>
    </div>
  </div>
  @include('shared.builder', ['token' => $builderToken, 'template' => $template])
@endif
@endsection

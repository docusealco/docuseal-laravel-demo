@extends('layouts.application')
@section('content')
<div class="mx-auto max-w-xl">
  <h1 class="mb-8 text-2xl font-semibold tracking-tight sm:text-3xl">Edit event</h1>
  @include('events.form', ['event' => $event, 'submit' => 'Save'])
</div>
@endsection

@extends('layouts.application')
@section('title', $template->name)
@section('full_width', '1')
@section('builder', '1')
@section('fixed_height', '1')
@section('head')
  <script src="{{ \App\DocusealUtils::builderScriptUrl() }}"></script>
@endsection
@section('content')
@include('shared.builder', ['token' => $builderToken, 'template' => $template, 'title' => true, 'revisions' => true, 'autosave' => false, 'redirectUrl' => '/templates', 'customButton' => ['title' => 'Preview', 'url' => "/templates/{$template->id}/preview"]])
@endsection

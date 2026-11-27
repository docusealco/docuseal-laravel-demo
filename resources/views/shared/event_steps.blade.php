@section('steps')
  @include('shared.steps', ['steps' => ['Details', 'Documents', 'Fields', 'Share'], 'current' => array_search($current, ['Details', 'Documents', 'Fields', 'Share'])])
@endsection

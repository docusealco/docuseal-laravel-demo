@section('steps')
  @include('shared.steps', ['steps' => ['Register', 'Sign', 'Done'], 'current' => array_search($current, ['Register', 'Sign', 'Done'])])
@endsection

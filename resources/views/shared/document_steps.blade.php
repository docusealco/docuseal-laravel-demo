@section('steps')
  @include('shared.steps', ['steps' => ['Upload', 'Fields', 'Signers'], 'current' => array_search($current, ['Upload', 'Fields', 'Signers'])])
@endsection

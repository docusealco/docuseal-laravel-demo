@if ($errors->any())
  <ul class="space-y-1 rounded-md border border-black px-4 py-3 text-sm">
    @foreach ($errors->all() as $message)
      <li>{{ $message }}</li>
    @endforeach
  </ul>
@endif

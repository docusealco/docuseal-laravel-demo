@if ($record->errors)
  <ul class="space-y-1 rounded-md border border-black px-4 py-3 text-sm">
    @foreach ($record->errors as $message)
      <li>{{ $message }}</li>
    @endforeach
  </ul>
@endif

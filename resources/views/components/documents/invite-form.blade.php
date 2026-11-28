@props(['action', 'template', 'roles', 'method' => null])

<form class="group space-y-4 rounded-xl border border-neutral-200 p-4 sm:p-6" action="{{ $action }}" method="post">
  @csrf
  @if ($method)
    @method($method)
  @endif
  <x-form-errors />
  @foreach ($roles as $index => $role)
    <div class="space-y-4 {{ $loop->first ? '' : 'border-t border-neutral-200 pt-4' }}">
      <h2 class="text-lg font-semibold tracking-tight">{{ $role }}</h2>
      <input type="hidden" name="submitters[{{ $index }}][role]" value="{{ $role }}">
      <div>
        <label class="mb-1.5 block text-sm font-medium" for="submitters_{{ $index }}_name">Full name</label>
        <input type="text" name="submitters[{{ $index }}][name]" id="submitters_{{ $index }}_name" value="{{ old("submitters.{$index}.name") }}" required class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none">
      </div>
      <div>
        <label class="mb-1.5 block text-sm font-medium" for="submitters_{{ $index }}_email">Email (optional)</label>
        <input type="email" name="submitters[{{ $index }}][email]" id="submitters_{{ $index }}_email" value="{{ old("submitters.{$index}.email") }}" class="block h-11 w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none">
      </div>
    </div>
  @endforeach
  <input type="checkbox" id="edit-message" class="peer sr-only">
  <div class="hidden space-y-4 border-t border-neutral-200 pt-4 peer-checked:block group-has-[#send-email:not(:checked)]:hidden">
    <h2 class="text-lg font-semibold tracking-tight">Email message</h2>
    <p class="text-sm text-neutral-500">Sent to the signers who have an email. Keep <span class="font-mono">@{{submitter.link}}</span> in the message: DocuSeal replaces it with the signing link.</p>
    <div>
      <label class="mb-1.5 block text-sm font-medium" for="message_subject">Subject</label>
      <input type="text" name="message[subject]" id="message_subject" value="{{ old('message.subject', __('invitation.subject', ['template' => $template->name])) }}" class="h-11 block w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none">
    </div>
    <div>
      <label class="mb-1.5 block text-sm font-medium" for="message_body">Message</label>
      <textarea name="message[body]" id="message_body" rows="9" class="py-2.5 block w-full rounded-md border border-neutral-500 px-3.5 text-base placeholder:text-neutral-500 focus:border-black focus:ring-1 focus:ring-black focus:outline-none">
{{ old('message.body', __('invitation.body', ['template' => $template->name, 'account' => $template->account->name])) }}</textarea>
    </div>
  </div>
  <div class="flex items-center justify-between gap-4 border-t border-neutral-200 pt-4">
    <label class="inline-flex h-11 cursor-pointer items-center gap-3 text-base font-medium">
      <input type="checkbox" name="send_email" id="send-email" value="1" @checked(old('send_email')) class="size-4 accent-black">
      Send email
    </label>
    <label for="edit-message" class="group-has-[#edit-message:checked]:hidden inline-flex h-11 cursor-pointer items-center gap-2 text-base font-medium text-neutral-500 hover:text-neutral-950 group-has-[#send-email:not(:checked)]:pointer-events-none group-has-[#send-email:not(:checked)]:opacity-40">
      <x-icon.pencil class="size-4 shrink-0" />
      Edit message
    </label>
  </div>
  <button type="submit" class="group/button inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-black px-5 text-base font-medium text-white hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-wait disabled:opacity-60">
    <span class="hidden size-4 shrink-0 animate-spin rounded-full border-2 border-current border-t-transparent group-disabled/button:inline-block"></span>
    <span class="group-has-[#send-email:not(:checked)]:hidden">Send document</span>
    <span class="hidden group-has-[#send-email:not(:checked)]:inline">Create document</span>
  </button>
</form>

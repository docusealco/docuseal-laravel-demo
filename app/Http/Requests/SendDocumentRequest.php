<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;

class SendDocumentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'submitters' => ['required', 'array'],
            'submitters.*.name' => ['required', 'string', 'max:255'],
            'submitters.*.email' => ['nullable', 'string', 'email:rfc,filter'],
            'submitters.*.role' => ['nullable', 'string'],
            'message.subject' => ['nullable', 'string'],
            'message.body' => ['nullable', 'string'],
            'send_email' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'submitters.*.name.required' => 'Please enter a name for every signer.',
        ];
    }

    public function attributes(): array
    {
        return [
            'submitters.*.email' => 'email',
        ];
    }

    public function submitters(): array
    {
        return array_map(Arr::whereNotNull(...), array_values($this->validated('submitters')));
    }

    public function message(): ?array
    {
        return Arr::whereNotNull($this->validated('message', [])) ?: null;
    }

    public function sendEmail(): bool
    {
        return $this->boolean('send_email');
    }

    public function statusMessage(): string
    {
        return $this->sendEmail()
            ? 'The document has been sent to its signers.'
            : 'The document has been created. Copy the signing links to share it.';
    }
}

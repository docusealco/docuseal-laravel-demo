<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAttendeeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'email:rfc,filter', 'max:255',
                Rule::unique('attendees')->where('event_id', $this->route('event')->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered for this event.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => $this->string('email', strict: true)->lower()->value()]);
    }
}

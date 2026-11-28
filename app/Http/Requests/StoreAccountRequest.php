<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccountRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc,filter', 'max:255', 'unique:accounts'],
            'password' => ['required', 'string', 'min:6', 'max:72'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => $this->string('email', strict: true)->lower()->value()]);
    }
}

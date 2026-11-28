<?php

namespace App\Http\Requests;

use App\Enums\EventKind;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'kind' => ['required', Rule::enum(EventKind::class)],
            'starts_on' => ['required', 'date_format:Y-m-d', Rule::when($this->changesDate(), 'after_or_equal:today')],
            'description' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'kind' => 'event type',
            'starts_on' => 'date',
        ];
    }

    private function changesDate(): bool
    {
        return $this->input('starts_on') !== $this->route('event')?->starts_on->toDateString();
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEventDocumentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'template_id' => [
                'bail', 'required', 'integer',
                Rule::exists('docuseal_templates', 'id')
                    ->where('account_id', $this->user()->id)
                    ->where('reusable', true)
                    ->whereNull('archived_at'),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'template_id' => 'template',
        ];
    }
}

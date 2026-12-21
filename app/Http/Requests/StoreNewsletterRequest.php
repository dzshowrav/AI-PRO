<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsletterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email:rfc', 'max:160'],
            'source_page' => ['nullable', 'string', 'max:64'],
            'region' => ['nullable', 'string', 'max:16'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'university_name' => ['required', 'string', 'min:2', 'max:160'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:'.now()->subYears(18)->toDateString()],
            'country_code' => ['required', 'string', 'size:2'],
            'plan_slug' => ['required', 'string', 'exists:plans,slug'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'terms_accepted' => ['accepted'],
            'utm_source' => ['nullable', 'string', 'max:120'],
            'utm_medium' => ['nullable', 'string', 'max:120'],
            'utm_campaign' => ['nullable', 'string', 'max:160'],
            'landing_variant' => ['nullable', 'string', 'max:40'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_of_birth.before_or_equal' => 'You must be at least 18 years old to claim a student offer.',
            'document.mimes' => 'Enrollment proof must be a PDF, JPG, or PNG file.',
            'document.max' => 'Enrollment proof file size cannot exceed 5 MB.',
            'terms_accepted.accepted' => 'Please accept the eligibility terms before submitting.',
        ];
    }
}

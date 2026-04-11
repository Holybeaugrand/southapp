<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user()?->id)],
            'phone_number' => ['required', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'city_id' => ['required', 'exists:cities,id'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'display_name' => ['required', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:160'],
            'about' => ['nullable', 'string', 'max:1200'],
            'preferred_contact_method' => ['required', 'in:whatsapp,call,inquiry'],
            'show_phone' => ['nullable', 'boolean'],
        ];
    }
}

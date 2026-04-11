<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['nullable', 'exists:subcategories,id'],
            'city_id' => ['required', 'exists:cities,id'],
            'title' => ['required', 'string', 'min:8', 'max:120'],
            'description' => ['required', 'string', 'min:30', 'max:5000'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'is_price_negotiable' => ['nullable', 'boolean'],
            'condition' => ['required', 'string', 'max:60'],
            'allow_whatsapp' => ['nullable', 'boolean'],
            'allow_call' => ['nullable', 'boolean'],
            'allow_inquiry' => ['nullable', 'boolean'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'preferred_contact_method' => ['required', 'string', 'max:30'],
            'submission_action' => ['nullable', 'in:draft,publish'],
            'cover_image_index' => ['nullable', 'integer', 'min:0'],
            'existing_cover_image_id' => ['nullable', 'integer', 'exists:listing_images,id'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}

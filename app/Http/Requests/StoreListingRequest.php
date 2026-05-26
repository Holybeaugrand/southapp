<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $isService = $this->isServiceCategory();

        return [
            'category_id'    => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'city_id'        => 'required|exists:cities,id',
            'title'          => 'required|string|max:150',
            'description'    => 'required|string|max:5000',
            'price'          => 'required|numeric|min:0|max:99999999',
            'condition'      => $isService ? 'nullable|in:new,like_new,good,fair' : 'required|in:new,like_new,good,fair',
            'contact_whatsapp' => 'nullable|string|max:20',
            'contact_phone'    => 'nullable|string|max:20',
            'contact_email'    => 'nullable|email|max:255',
            'location_detail'  => 'nullable|string|max:255',
            'images'           => 'required|array|min:1|max:10',
            'images.*'         => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'cover_index'      => 'nullable|integer|min:0',

            // Service-specific fields (only validated when service category)
            'service_meta'                    => $isService ? 'nullable|array' : 'nullable',
            'service_meta.service_type'       => 'nullable|string|max:100',
            'service_meta.pricing_model'      => 'nullable|string|in:hourly,fixed,quote,per_project,negotiable',
            'service_meta.pricing_note'       => 'nullable|string|max:255',
            'service_meta.availability'       => 'nullable|string|max:255',
            'service_meta.booking_preference' => 'nullable|string|in:whatsapp,call,email,in_person,online',
            'service_meta.remote_options'     => 'nullable|string|in:remote,in_person,both',
            'service_meta.service_areas'      => 'nullable|string|max:255',
            'service_meta.response_time'      => 'nullable|string|max:100',
            'service_meta.certifications'     => 'nullable|string|max:500',
            'service_meta.experience_level'   => 'nullable|string|in:entry,intermediate,expert',
        ];
    }

    public function messages(): array
    {
        return [
            'images.required' => 'Please upload at least one photo.',
            'images.min'      => 'Please upload at least one photo.',
            'images.*.max'    => 'Each image must be under 5MB.',
        ];
    }

    private function isServiceCategory(): bool
    {
        if (! $this->filled('category_id')) {
            return false;
        }
        $category = Category::find($this->category_id);
        return $category && $category->is_service;
    }
}

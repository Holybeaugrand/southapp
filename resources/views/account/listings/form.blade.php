@extends('layouts.app')

@section('content')
    <section class="listing-form-card" data-listing-wizard>
        <x-section-heading
            :title="$listing->exists ? 'Edit listing' : 'Post a listing'"
            subtitle="A guided seven-step flow designed to feel simple and premium on mobile."
        />

        <div class="wizard-steps">
            @foreach(['Category', 'Photos', 'Details', 'Price', 'Location', 'Contact', 'Preview'] as $index => $label)
                <div class="wizard-step-pill {{ $index === 0 ? 'is-active' : '' }}">{{ $index + 1 }}. {{ $label }}</div>
            @endforeach
        </div>

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
            @csrf
            @if($formMethod !== 'POST')
                @method($formMethod)
            @endif

            <input type="hidden" name="current_step" value="1">

            <div class="wizard-step is-active">
                <h3>Select category</h3>
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $listing->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Subcategory</label>
                        <select name="subcategory_id" class="form-select">
                            <option value="">Select one</option>
                            @foreach($categories as $category)
                                @foreach($category->subcategories as $subcategory)
                                    <option value="{{ $subcategory->id }}" @selected(old('subcategory_id', $listing->subcategory_id) == $subcategory->id)>{{ $category->name }} / {{ $subcategory->name }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="wizard-step">
                <h3>Upload photos</h3>
                <p class="meta-copy">Add up to eight images and choose a cover photo.</p>
                <input type="file" name="images[]" class="form-control mt-3" multiple accept="image/*" data-image-input>
                <div class="gallery-strip mt-3" data-image-preview></div>

                @if($listing->images->count())
                    <div class="mt-4">
                        <h4 class="mb-3">Current images</h4>
                        <div class="gallery-strip">
                            @foreach($listing->images as $image)
                                <label class="gallery-strip__item">
                                    <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $listing->title }}">
                                    <input type="radio" name="existing_cover_image_id" value="{{ $image->id }}" @checked($image->is_cover)>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="wizard-step">
                <h3>Add title and description</h3>
                <div class="row g-3 mt-2">
                    <div class="col-12">
                        <input type="text" name="title" class="form-control" placeholder="Listing title" value="{{ old('title', $listing->title) }}">
                    </div>
                    <div class="col-12">
                        <textarea name="description" rows="6" class="form-control" placeholder="Describe the item, service, or offer">{{ old('description', $listing->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="wizard-step">
                <h3>Add price and condition</h3>
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <input type="number" name="price" class="form-control" placeholder="Price in rand" value="{{ old('price', $listing->price) }}">
                    </div>
                    <div class="col-md-6">
                        <select name="condition" class="form-select">
                            @foreach($listingConditions as $condition)
                                <option value="{{ $condition }}" @selected(old('condition', $listing->condition ?: 'Used - Good') === $condition)>{{ $condition }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="is_price_negotiable" name="is_price_negotiable" value="1" @checked(old('is_price_negotiable', $listing->is_price_negotiable))>
                            <label class="form-check-label" for="is_price_negotiable">Price is negotiable</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wizard-step">
                <h3>Add location</h3>
                <div class="row g-3 mt-2">
                    <div class="col-12">
                        <select name="city_id" class="form-select">
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}" @selected(old('city_id', $listing->city_id ?: auth()->user()->city_id) == $city->id)>{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="wizard-step">
                <h3>Set contact method</h3>
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <input type="text" name="whatsapp_number" class="form-control" placeholder="WhatsApp number" value="{{ old('whatsapp_number', $listing->whatsapp_number ?: auth()->user()->whatsapp_number) }}">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="phone_number" class="form-control" placeholder="Phone number" value="{{ old('phone_number', $listing->phone_number ?: auth()->user()->phone_number) }}">
                    </div>
                    <div class="col-md-6">
                        <select name="preferred_contact_method" class="form-select">
                            @foreach(['whatsapp' => 'WhatsApp', 'call' => 'Call', 'inquiry' => 'Inquiry form'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('preferred_contact_method', $listing->preferred_contact_method ?: 'whatsapp') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 d-grid gap-2">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="allow_whatsapp" name="allow_whatsapp" value="1" @checked(old('allow_whatsapp', $listing->allow_whatsapp ?? true))>
                            <label class="form-check-label" for="allow_whatsapp">Allow WhatsApp</label>
                        </div>
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="allow_call" name="allow_call" value="1" @checked(old('allow_call', $listing->allow_call ?? true))>
                            <label class="form-check-label" for="allow_call">Allow calls</label>
                        </div>
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="allow_inquiry" name="allow_inquiry" value="1" @checked(old('allow_inquiry', $listing->allow_inquiry ?? true))>
                            <label class="form-check-label" for="allow_inquiry">Allow inquiry form</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wizard-step">
                <h3>Preview and publish</h3>
                <div class="surface-card p-4 mt-3">
                    <div class="detail-chip mb-3" data-preview-target="price">Price preview</div>
                    <h4 data-preview-target="title">Listing title</h4>
                    <p class="meta-copy mt-3" data-preview-target="description">Description preview</p>
                    <div class="detail-meta mt-3">
                        <span><i class="bi bi-patch-check"></i><span data-preview-target="condition">Condition</span></span>
                        <span><i class="bi bi-whatsapp"></i><span data-preview-target="whatsapp_number">WhatsApp</span></span>
                    </div>
                </div>
            </div>

            <div class="wizard-nav">
                <button type="button" class="btn btn-premium-outline" data-prev-step>Back</button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-premium-soft" data-next-step>Next</button>
                    <button type="submit" name="submission_action" value="draft" class="btn btn-premium-outline">Save draft</button>
                    <button type="submit" name="submission_action" value="publish" class="btn btn-premium">Publish</button>
                </div>
            </div>
        </form>
    </section>
@endsection

@extends('layouts.admin')
@section('title', 'Edit Listing')

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h1 class="mb-2">Edit Listing</h1>
                <p class="text-secondary mb-0" style="font-size:0.875rem;">
                    Editing: <strong>{{ $listing->title }}</strong> by {{ $listing->user->name }}
                </p>
            </div>
            <a href="{{ route('admin.listings.index') }}" class="sa-btn sa-btn-outline sa-btn-sm">
                <i class="bi bi-arrow-left"></i> Back to Listings
            </a>
        </div>
    </div>

    {{-- Edit Form --}}
    <form action="{{ route('admin.listings.update', $listing) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            {{-- Main Info --}}
            <div class="col-lg-8">
                <div class="sa-card sa-card-body">
                    <h4 style="font-size:0.9375rem;margin-bottom:1rem;"><i class="bi bi-file-text"></i> Listing Details</h4>

                    <div class="mb-3">
                        <label class="sa-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="sa-input @error('title') is-invalid @enderror" value="{{ old('title', $listing->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="sa-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="sa-input @error('description') is-invalid @enderror" rows="6" required>{{ old('description', $listing->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="sa-label">Price (R) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="sa-input @error('price') is-invalid @enderror" value="{{ old('price', $listing->price) }}" min="0" step="0.01" required>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="sa-label">Condition <span class="text-danger">*</span></label>
                            <select name="condition" class="sa-input @error('condition') is-invalid @enderror" required>
                                @foreach($conditions as $condition)
                                    <option value="{{ $condition }}" {{ old('condition', $listing->condition) == $condition ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $condition)) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('condition')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="sa-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="sa-input @error('category_id') is-invalid @enderror" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $listing->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="sa-label">City <span class="text-danger">*</span></label>
                            <select name="city_id" class="sa-input @error('city_id') is-invalid @enderror" required>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}" {{ old('city_id', $listing->city_id) == $city->id ? 'selected' : '' }}>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Images --}}
                <div class="sa-card sa-card-body mt-3">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h4 class="mb-0" style="font-size:0.9375rem;"><i class="bi bi-images"></i> Images</h4>
                        <span class="sa-badge sa-badge-muted">{{ $listing->images->count() }} image(s)</span>
                    </div>

                    {{-- Existing Images --}}
                    @if($listing->images->count() > 0)
                        <div class="row g-2 mb-3">
                            @foreach($listing->images as $image)
                                <div class="col-4 col-md-3">
                                    <div class="position-relative" style="aspect-ratio:1;border-radius:8px;overflow:hidden;border:2px solid {{ $image->is_cover ? 'var(--sa-red)' : 'var(--sa-border)' }};">
                                        <img src="{{ $image->url }}" style="width:100%;height:100%;object-fit:cover;" alt="">
                                        
                                        @if($image->is_cover)
                                            <div class="position-absolute top-0 start-0 m-1">
                                                <span class="badge bg-danger" style="font-size:0.625rem;">COVER</span>
                                            </div>
                                        @endif

                                        <div class="position-absolute bottom-0 end-0 m-1 d-flex gap-1">
                                            @if(!$image->is_cover)
                                                <form action="{{ route('admin.listings.images.cover', [$listing, $image]) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-light" style="padding:0.125rem 0.375rem;" title="Set as Cover">
                                                        <i class="bi bi-star" style="font-size:0.75rem;"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.listings.images.delete', [$listing, $image]) }}" method="POST" onsubmit="return confirm('Delete this image?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" style="padding:0.125rem 0.375rem;" title="Delete">
                                                    <i class="bi bi-trash" style="font-size:0.75rem;"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-images" style="font-size:2rem;"></i>
                            <p class="mb-0 mt-2">No images uploaded</p>
                        </div>
                    @endif

                    {{-- Upload Form --}}
                    <form action="{{ route('admin.listings.images.upload', $listing) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="sa-label">Upload New Images</label>
                            <input type="file" name="images[]" class="sa-input @error('images') is-invalid @enderror" accept="image/*" multiple required>
                            <small class="text-muted">Max 5MB per image. You can select multiple images.</small>
                            @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">
                            <i class="bi bi-upload"></i> Upload Images
                        </button>
                    </form>
                </div>

                {{-- Contact Info --}}
                <div class="sa-card sa-card-body mt-3">
                    <h4 style="font-size:0.9375rem;margin-bottom:1rem;"><i class="bi bi-person"></i> Contact Information</h4>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="sa-label">Contact Name</label>
                            <input type="text" name="contact_name" class="sa-input @error('contact_name') is-invalid @enderror" value="{{ old('contact_name', $listing->contact_name) }}">
                            @error('contact_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="sa-label">Contact Phone</label>
                            <input type="text" name="contact_phone" class="sa-input @error('contact_phone') is-invalid @enderror" value="{{ old('contact_phone', $listing->contact_phone) }}">
                            @error('contact_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="sa-label">Contact Email</label>
                            <input type="email" name="contact_email" class="sa-input @error('contact_email') is-invalid @enderror" value="{{ old('contact_email', $listing->contact_email) }}">
                            @error('contact_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                {{-- Status & Actions --}}
                <div class="sa-card sa-card-body mb-3">
                    <h4 style="font-size:0.9375rem;margin-bottom:1rem;"><i class="bi bi-gear"></i> Status & Settings</h4>

                    <div class="mb-3">
                        <label class="sa-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="sa-input @error('status') is-invalid @enderror" required>
                            @foreach(['active', 'pending', 'sold', 'draft', 'rejected', 'expired'] as $status)
                                <option value="{{ $status }}" {{ old('status', $listing->status) == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $listing->is_featured) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--sa-red);">
                            <span>Featured Listing</span>
                        </label>
                    </div>

                    <div class="mb-3">
                        <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                            <input type="checkbox" name="is_promoted" value="1" {{ old('is_promoted', $listing->is_promoted) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--sa-red);">
                            <span>Promoted (30 days)</span>
                        </label>
                        @if($listing->is_promoted && $listing->promoted_until)
                            <small class="text-muted d-block mt-1">Promoted until: {{ $listing->promoted_until->format('M d, Y') }}</small>
                        @endif
                    </div>

                    <button type="submit" class="sa-btn sa-btn-red w-100">
                        <i class="bi bi-save"></i> Save Changes
                    </button>
                </div>

                {{-- Listing Info --}}
                <div class="sa-card sa-card-body">
                    <h4 style="font-size:0.9375rem;margin-bottom:1rem;"><i class="bi bi-info-circle"></i> Listing Info</h4>

                    <div style="font-size:0.8125rem;">
                        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--sa-border-light);">
                            <span class="text-muted">ID:</span>
                            <span>#{{ $listing->id }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--sa-border-light);">
                            <span class="text-muted">Owner:</span>
                            <span>{{ $listing->user->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--sa-border-light);">
                            <span class="text-muted">Created:</span>
                            <span>{{ $listing->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--sa-border-light);">
                            <span class="text-muted">Updated:</span>
                            <span>{{ $listing->updated_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted">Views:</span>
                            <span>{{ $listing->views_count ?? 0 }}</span>
                        </div>
                    </div>

                    <a href="{{ route('listings.show', $listing) }}" target="_blank" class="sa-btn sa-btn-outline sa-btn-sm w-100 mt-3">
                        <i class="bi bi-box-arrow-up-right"></i> View on Site
                    </a>
                </div>
            </div>
        </div>
    </form>

</div>
@endsection

@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <h1 class="mb-1">Edit Ad: {{ $communityAd->title }}</h1>
    <p class="text-secondary mb-0" style="font-size:0.875rem;">Update advertising campaign details</p>
</div>

<form method="POST" action="{{ route('admin.community-ads.update', $communityAd) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-info-circle"></i> Ad Details</h3>
                
                <div class="mb-3">
                    <label class="sa-label">Ad Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="sa-input @error('title') is-invalid @enderror" value="{{ old('title', $communityAd->title) }}" required>
                    @error('title')<div class="sa-error">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="sa-label">Campaign Name</label>
                    <input type="text" name="campaign_name" class="sa-input" value="{{ old('campaign_name', $communityAd->campaign_name) }}">
                </div>

                <div class="mb-3">
                    <label class="sa-label">Headline</label>
                    <input type="text" name="headline" class="sa-input" value="{{ old('headline', $communityAd->headline) }}">
                </div>

                <div class="mb-3">
                    <label class="sa-label">Description</label>
                    <textarea name="description" class="sa-input" rows="3">{{ old('description', $communityAd->description) }}</textarea>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">CTA Text</label>
                        <input type="text" name="cta_text" class="sa-input" value="{{ old('cta_text', $communityAd->cta_text) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">CTA URL</label>
                        <input type="url" name="cta_url" class="sa-input" value="{{ old('cta_url', $communityAd->cta_url) }}">
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="sa-label">WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" class="sa-input" value="{{ old('whatsapp_number', $communityAd->whatsapp_number) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Internal Link</label>
                        <input type="text" name="internal_link" class="sa-input" value="{{ old('internal_link', $communityAd->internal_link) }}">
                    </div>
                </div>
            </div>

            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-image"></i> Banner Images</h3>
                
                @if($communityAd->assets->count() > 0)
                    <div class="mb-3">
                        <label class="sa-label">Current Banners</label>
                        <div class="row g-2">
                            @foreach($communityAd->assets as $asset)
                                <div class="col-md-6">
                                    <div class="border rounded p-2">
                                        <img src="{{ asset('storage/' . $asset->image_path) }}" alt="{{ $asset->alt_text }}" class="img-fluid rounded mb-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">{{ ucfirst($asset->device_type) }}</small>
                                            <label class="form-check-label">
                                                <input type="checkbox" name="remove_assets[]" value="{{ $asset->id }}" class="form-check-input">
                                                Remove
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">Desktop Banner</label>
                        <input type="file" name="banner_desktop" class="sa-input" accept="image/*">
                        <small class="text-muted">Recommended: 1200x300px</small>
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Tablet Banner</label>
                        <input type="file" name="banner_tablet" class="sa-input" accept="image/*">
                        <small class="text-muted">Recommended: 800x200px</small>
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Mobile Banner</label>
                        <input type="file" name="banner_mobile" class="sa-input" accept="image/*">
                        <small class="text-muted">Recommended: 600x150px</small>
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Universal Banner</label>
                        <input type="file" name="banner_all" class="sa-input" accept="image/*">
                        <small class="text-muted">Used for all devices</small>
                    </div>
                </div>
            </div>

            <div class="sa-card sa-card-body">
                <h3 class="mb-3"><i class="bi bi-grid-3x3"></i> Ad Placements</h3>
                
                <div class="row g-2">
                    @foreach($slots as $slot)
                        <div class="col-md-6">
                            <label class="d-flex align-items-center p-3 border rounded" style="cursor:pointer;">
                                <input type="checkbox" name="slots[]" value="{{ $slot->id }}" 
                                    {{ $communityAd->slots->contains($slot->id) ? 'checked' : '' }} 
                                    class="form-check-input me-2">
                                <div>
                                    <div style="font-weight:600;font-size:0.875rem;">{{ $slot->name }}</div>
                                    <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $slot->page }} - {{ $slot->position }}</div>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-building"></i> Advertiser</h3>
                
                <select name="advertiser_id" class="sa-input" required>
                    @foreach($advertisers as $advertiser)
                        <option value="{{ $advertiser->id }}" {{ $communityAd->advertiser_id == $advertiser->id ? 'selected' : '' }}>
                            {{ $advertiser->business_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-gear"></i> Settings</h3>
                
                <div class="mb-3">
                    <label class="sa-label">Ad Type</label>
                    <select name="type" class="sa-input" required>
                        <option value="banner" {{ $communityAd->type === 'banner' ? 'selected' : '' }}>Banner</option>
                        <option value="card" {{ $communityAd->type === 'card' ? 'selected' : '' }}>Card</option>
                        <option value="sponsored_listing" {{ $communityAd->type === 'sponsored_listing' ? 'selected' : '' }}>Sponsored Listing</option>
                        <option value="featured_business" {{ $communityAd->type === 'featured_business' ? 'selected' : '' }}>Featured Business</option>
                        <option value="promotional" {{ $communityAd->type === 'promotional' ? 'selected' : '' }}>Promotional</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="sa-label">Priority</label>
                    <input type="number" name="priority" class="sa-input" value="{{ old('priority', $communityAd->priority) }}" min="0" max="100">
                </div>

                <div class="mb-3">
                    <label class="sa-label">Status</label>
                    <select name="status" class="sa-input" required>
                        <option value="draft" {{ $communityAd->status === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ $communityAd->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="paused" {{ $communityAd->status === 'paused' ? 'selected' : '' }}>Paused</option>
                        <option value="scheduled" {{ $communityAd->status === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="expired" {{ $communityAd->status === 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="archived" {{ $communityAd->status === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
            </div>

            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-calendar"></i> Schedule</h3>
                
                <div class="mb-3">
                    <label class="sa-label">Start Date</label>
                    <input type="datetime-local" name="starts_at" class="sa-input" 
                        value="{{ $communityAd->starts_at ? $communityAd->starts_at->format('Y-m-d\TH:i') : '' }}">
                </div>

                <div class="mb-3">
                    <label class="sa-label">End Date</label>
                    <input type="datetime-local" name="ends_at" class="sa-input" 
                        value="{{ $communityAd->ends_at ? $communityAd->ends_at->format('Y-m-d\TH:i') : '' }}">
                </div>
            </div>

            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-sticky"></i> Internal Notes</h3>
                <textarea name="notes" class="sa-input" rows="4">{{ old('notes', $communityAd->notes) }}</textarea>
            </div>

            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-graph-up"></i> Performance</h3>
                <div class="mb-2">
                    <strong>Impressions:</strong> {{ number_format($communityAd->impressions) }}
                </div>
                <div class="mb-2">
                    <strong>Clicks:</strong> {{ number_format($communityAd->clicks) }}
                </div>
                <div>
                    <strong>CTR:</strong> {{ $communityAd->ctr }}%
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="sa-btn sa-btn-red">
                    <i class="bi bi-check-circle"></i> Update Ad
                </button>
                <a href="{{ route('admin.community-ads.index') }}" class="sa-btn sa-btn-muted">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </div>
    </div>
</form>
@endsection

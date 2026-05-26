@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <h1 class="mb-1">Edit Advertiser: {{ $advertiser->business_name }}</h1>
    <p class="text-secondary mb-0" style="font-size:0.875rem;">Update advertiser information</p>
</div>

<form method="POST" action="{{ route('admin.advertisers.update', $advertiser) }}">
    @csrf
    @method('PUT')
    
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sa-card sa-card-body">
                <h3 class="mb-3">Business Information</h3>
                
                <div class="mb-3">
                    <label class="sa-label">Business Name <span class="text-danger">*</span></label>
                    <input type="text" name="business_name" class="sa-input" value="{{ old('business_name', $advertiser->business_name) }}" required>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">Contact Name</label>
                        <input type="text" name="contact_name" class="sa-input" value="{{ old('contact_name', $advertiser->contact_name) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Email</label>
                        <input type="email" name="email" class="sa-input" value="{{ old('email', $advertiser->email) }}">
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="sa-label">Phone</label>
                        <input type="text" name="phone" class="sa-input" value="{{ old('phone', $advertiser->phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">WhatsApp</label>
                        <input type="text" name="whatsapp" class="sa-input" value="{{ old('whatsapp', $advertiser->whatsapp) }}">
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label class="sa-label">Address</label>
                    <textarea name="address" class="sa-input" rows="3">{{ old('address', $advertiser->address) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="sa-label">Internal Notes</label>
                    <textarea name="notes" class="sa-input" rows="3">{{ old('notes', $advertiser->notes) }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3">Status</h3>
                
                <select name="status" class="sa-input" required>
                    <option value="active" {{ $advertiser->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $advertiser->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ $advertiser->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>

            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3">Active Ads</h3>
                <div style="font-size:2rem;font-weight:700;color:var(--sa-red);">{{ $advertiser->ads->count() }}</div>
                <p class="text-muted mb-0" style="font-size:0.875rem;">Total campaigns</p>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="sa-btn sa-btn-red">
                    <i class="bi bi-check-circle"></i> Update Advertiser
                </button>
                <a href="{{ route('admin.advertisers.index') }}" class="sa-btn sa-btn-muted">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </div>
    </div>
</form>
@endsection

@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <h1 class="mb-1">Add Advertiser</h1>
    <p class="text-secondary mb-0" style="font-size:0.875rem;">Create a new advertiser profile</p>
</div>

<form method="POST" action="{{ route('admin.advertisers.store') }}">
    @csrf
    
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sa-card sa-card-body">
                <h3 class="mb-3">Business Information</h3>
                
                <div class="mb-3">
                    <label class="sa-label">Business Name <span class="text-danger">*</span></label>
                    <input type="text" name="business_name" class="sa-input @error('business_name') is-invalid @enderror" value="{{ old('business_name') }}" required>
                    @error('business_name')<div class="sa-error">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">Contact Name</label>
                        <input type="text" name="contact_name" class="sa-input" value="{{ old('contact_name') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Email</label>
                        <input type="email" name="email" class="sa-input" value="{{ old('email') }}">
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="sa-label">Phone</label>
                        <input type="text" name="phone" class="sa-input" value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">WhatsApp</label>
                        <input type="text" name="whatsapp" class="sa-input" value="{{ old('whatsapp') }}">
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label class="sa-label">Address</label>
                    <textarea name="address" class="sa-input" rows="3">{{ old('address') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="sa-label">Internal Notes</label>
                    <textarea name="notes" class="sa-input" rows="3">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3">Status</h3>
                
                <select name="status" class="sa-input" required>
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="sa-btn sa-btn-red">
                    <i class="bi bi-check-circle"></i> Create Advertiser
                </button>
                <a href="{{ route('admin.advertisers.index') }}" class="sa-btn sa-btn-muted">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </div>
    </div>
</form>
@endsection

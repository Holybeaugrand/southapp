@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="sa-page py-3">
    <h1 class="mb-3">My Profile</h1>

    <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Avatar --}}
        <div class="text-center mb-4">
            <img src="{{ $user->avatar_url }}" alt="" class="sa-seller-avatar mb-2" style="width:80px;height:80px;">
            <div>
                <label class="sa-btn sa-btn-ghost sa-btn-sm" style="cursor:pointer;">
                    <i class="bi bi-camera"></i> Change Photo
                    <input type="file" name="avatar" accept="image/*" class="d-none" onchange="this.form.querySelector('.avatar-preview')?.remove();">
                </label>
            </div>
        </div>

        <div class="sa-card sa-card-body mb-3">
            <h3 class="mb-3">Personal Info</h3>
            <div class="sa-form-group">
                <label class="sa-label">Full Name</label>
                <input type="text" name="name" class="sa-input" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Email</label>
                <input type="email" class="sa-input" value="{{ $user->email }}" disabled style="background:var(--sa-bg);">
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Phone</label>
                <input type="tel" name="phone" class="sa-input" value="{{ old('phone', $user->phone) }}">
            </div>
        </div>

        <div class="sa-card sa-card-body mb-3">
            <h3 class="mb-3">Seller Profile</h3>
            <div class="sa-form-group">
                <label class="sa-label">Business / Shop Name</label>
                <input type="text" name="business_name" class="sa-input" value="{{ old('business_name', $user->sellerProfile?->business_name) }}" placeholder="Optional">
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Bio / About</label>
                <textarea name="bio" class="sa-input" rows="3">{{ old('bio', $user->sellerProfile?->bio) }}</textarea>
            </div>
            <div class="sa-form-group">
                <label class="sa-label">WhatsApp Number</label>
                <input type="tel" name="whatsapp" class="sa-input" value="{{ old('whatsapp', $user->sellerProfile?->whatsapp) }}">
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Seller Phone</label>
                <input type="tel" name="seller_phone" class="sa-input" value="{{ old('seller_phone', $user->sellerProfile?->phone) }}">
            </div>
            <div class="sa-form-group">
                <label class="sa-label">City</label>
                <select name="city_id" class="sa-input">
                    <option value="">Select city</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" {{ old('city_id', $user->sellerProfile?->city_id) == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Location Detail</label>
                <input type="text" name="location_detail" class="sa-input" value="{{ old('location_detail', $user->sellerProfile?->location_detail) }}">
            </div>
        </div>

        <button type="submit" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block mb-4">Save Profile</button>
    </form>
</div>
@endsection

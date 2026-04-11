@extends('layouts.app')

@section('content')
    <section class="listing-form-card">
        <x-section-heading title="My profile" subtitle="Update your account and seller identity details." />

        <form method="POST" action="{{ route('account.profile.update') }}" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-md-6">
                <label class="form-label">Full name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Seller display name</label>
                <input type="text" name="display_name" class="form-control" value="{{ old('display_name', $user->sellerProfile?->display_name ?? $user->name) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">City</label>
                <select name="city_id" class="form-select">
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" @selected(old('city_id', $user->city_id) == $city->id)>{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone number</label>
                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $user->phone_number) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">WhatsApp number</label>
                <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $user->whatsapp_number) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Short headline</label>
                <input type="text" name="headline" class="form-control" value="{{ old('headline', $user->sellerProfile?->headline ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Bio</label>
                <textarea name="bio" rows="4" class="form-control">{{ old('bio', $user->bio) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Seller about</label>
                <textarea name="about" rows="4" class="form-control">{{ old('about', $user->sellerProfile?->about ?? '') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Preferred contact</label>
                <select name="preferred_contact_method" class="form-select">
                    @foreach(['whatsapp' => 'WhatsApp', 'call' => 'Call', 'inquiry' => 'Inquiry form'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('preferred_contact_method', $user->sellerProfile?->preferred_contact_method ?? 'whatsapp') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="show_phone" name="show_phone" value="1" @checked(old('show_phone', $user->sellerProfile?->show_phone ?? true))>
                    <label class="form-check-label" for="show_phone">Show my phone number publicly</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-premium">Save profile</button>
            </div>
        </form>
    </section>
@endsection

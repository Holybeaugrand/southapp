@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <div class="auth-wrap">
        <section class="auth-card">
            <span class="hero-panel__eyebrow"><i class="bi bi-person-plus"></i>Create your account</span>
            <h1 class="mt-3">Join the community marketplace</h1>
            <p class="meta-copy mt-2">Register once to save favorites, post listings, and build a trusted seller profile.</p>

            <form method="POST" action="{{ route('register') }}" class="row g-3 mt-3">
                @csrf
                <div class="col-12">
                    <input type="text" name="name" class="form-control" placeholder="Full name" value="{{ old('name') }}">
                </div>
                <div class="col-md-6">
                    <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
                </div>
                <div class="col-md-6">
                    <select name="city_id" class="form-select">
                        <option value="">Choose your city</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" @selected(old('city_id') == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <input type="text" name="phone_number" class="form-control" placeholder="Phone number" value="{{ old('phone_number') }}">
                </div>
                <div class="col-md-6">
                    <input type="text" name="whatsapp_number" class="form-control" placeholder="WhatsApp number" value="{{ old('whatsapp_number') }}">
                </div>
                <div class="col-md-6">
                    <input type="password" name="password" class="form-control" placeholder="Password">
                </div>
                <div class="col-md-6">
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-premium w-100">Create account</button>
                </div>
            </form>
        </section>

        <section class="surface-card p-4">
            <h3>Why register?</h3>
            <div class="hero-stat-grid mt-4">
                <div class="hero-stat"><strong>Favorites</strong><span>Save listings for later</span></div>
                <div class="hero-stat"><strong>Seller profile</strong><span>Build trust in one place</span></div>
                <div class="hero-stat"><strong>Inquiries</strong><span>Track marketplace messages</span></div>
            </div>
        </section>
    </div>
@endsection

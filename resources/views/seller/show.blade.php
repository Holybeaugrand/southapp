@extends('layouts.app')
@section('title', ($user->sellerProfile->business_name ?? $user->name) . ' — Seller')

@section('content')
<div class="sa-page py-3">
    {{-- Seller header --}}
    <div class="text-center mb-4">
        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="sa-seller-avatar mb-2" style="width:80px;height:80px;">
        <h1 style="font-size:1.25rem;">{{ $user->sellerProfile->business_name ?? $user->name }}</h1>
        @include('components.user-badges', ['user' => $user, 'context' => 'profile'])
        <p class="text-secondary mt-1" style="font-size:0.8125rem;">
            @if($user->sellerProfile?->city)
                <i class="bi bi-geo-alt"></i> {{ $user->sellerProfile->city->name }}
                @if($user->sellerProfile->location_detail) &middot; {{ $user->sellerProfile->location_detail }} @endif
                <br>
            @endif
            Member since {{ $user->created_at->format('F Y') }}
        </p>
        @if($user->sellerProfile?->bio)
            <p style="font-size:0.8125rem;color:var(--sa-text-secondary);max-width:400px;margin:0 auto;">{{ $user->sellerProfile->bio }}</p>
        @endif
    </div>

    {{-- Contact buttons --}}
    <div class="d-flex gap-2 mb-4">
        @if($user->sellerProfile?->whatsapp)
            @php
                $num = preg_replace('/[^0-9]/', '', $user->sellerProfile->whatsapp);
                if(str_starts_with($num, '0')) $num = '27' . substr($num, 1);
            @endphp
            <a href="https://wa.me/{{ $num }}" target="_blank" class="sa-btn sa-btn-whatsapp sa-btn-sm flex-fill">
                <i class="bi bi-whatsapp"></i> WhatsApp
            </a>
        @endif
        @if($user->sellerProfile?->phone)
            <a href="tel:{{ $user->sellerProfile->phone }}" class="sa-btn sa-btn-outline sa-btn-sm flex-fill">
                <i class="bi bi-telephone"></i> Call
            </a>
        @endif
    </div>

    {{-- Listings --}}
    <div class="sa-section-header">
        <h2>Listings ({{ $listings->total() }})</h2>
    </div>

    @if($listings->count())
        <div class="sa-listing-grid">
            @foreach($listings as $listing)
                @include('components.listing-card', ['listing' => $listing])
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4 sa-pagination">
            {{ $listings->links('vendor.pagination.bootstrap-5') }}
        </div>
    @else
        <div class="sa-empty">
            <i class="bi bi-box-seam"></i>
            <h3>No active listings</h3>
            <p>This seller has no active listings at the moment</p>
        </div>
    @endif
</div>
@endsection

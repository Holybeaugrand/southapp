@extends('layouts.app')
@section('title', $business->name)

@section('content')
<div class="sa-page sa-page-wide py-3">
    {{-- Back link --}}
    <a href="{{ route('businesses.index') }}" class="sa-back-link mb-3">
        <i class="bi bi-arrow-left"></i> All Businesses
    </a>

    {{-- Cover --}}
    <div class="sa-biz-cover mb-3">
        @if($business->cover_url)
            <img src="{{ $business->cover_url }}" alt="{{ $business->name }}">
        @else
            <div class="sa-biz-cover-placeholder">
                <i class="bi {{ $business->category->icon ?? 'bi-shop' }}"></i>
            </div>
        @endif
    </div>

    <div class="row g-3">
        {{-- Main column --}}
        <div class="col-lg-8">
            {{-- Identity card --}}
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-start gap-3 mb-3">
                    @if($business->logo_url)
                        <img src="{{ $business->logo_url }}" alt="" class="sa-biz-detail-logo">
                    @else
                        <div class="sa-biz-detail-logo sa-biz-card-logo-fallback">
                            <i class="bi {{ $business->category->icon ?? 'bi-shop' }}" style="font-size:1.5rem;"></i>
                        </div>
                    @endif
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h1 class="mb-0" style="font-size:1.25rem;font-weight:800;">{{ $business->name }}</h1>
                            @if($business->is_verified)
                                <span style="color:#1DA1F2;font-size:1.125rem;" title="Verified Business"><i class="bi bi-patch-check-fill"></i></span>
                            @endif
                            @if($business->is_featured)
                                <span class="sa-badge sa-badge-red">Featured</span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-2 mt-1 flex-wrap" style="font-size:0.8125rem;color:var(--sa-text-secondary);">
                            @if($business->category)
                                <span><i class="bi {{ $business->category->icon }}"></i> {{ $business->category->name }}</span>
                            @endif
                            @if($business->city)
                                <span>&middot;</span>
                                <span><i class="bi bi-geo-alt"></i> {{ $business->city->name }}</span>
                            @endif
                        </div>
                        @if($business->relationLoaded('user') && $business->user)
                            <div class="mt-1">
                                @include('components.user-badges', ['user' => $business->user, 'context' => 'listing', 'size' => 'sm'])
                            </div>
                        @endif
                        <div class="mt-1">
                            @include('components.business-badges', ['business' => $business, 'context' => 'profile', 'size' => 'sm'])
                        </div>
                    </div>
                </div>

                @if($business->short_description)
                    <p style="font-size:0.875rem;color:var(--sa-text-secondary);margin-bottom:0.75rem;font-weight:500;">{{ $business->short_description }}</p>
                @endif

                <div style="font-size:0.875rem;line-height:1.8;color:var(--sa-text);white-space:pre-line;">{{ $business->description }}</div>
            </div>

            {{-- Operating Hours --}}
            @if($business->operating_hours)
                <div class="sa-card sa-card-body mb-3">
                    <h3 style="font-size:0.9375rem;font-weight:700;margin-bottom:0.5rem;"><i class="bi bi-clock"></i> Operating Hours</h3>
                    <p style="font-size:0.875rem;color:var(--sa-text-secondary);margin-bottom:0;white-space:pre-line;">{{ $business->operating_hours }}</p>
                </div>
            @endif

            {{-- Address --}}
            @if($business->address)
                <div class="sa-card sa-card-body mb-3">
                    <h3 style="font-size:0.9375rem;font-weight:700;margin-bottom:0.5rem;"><i class="bi bi-geo-alt"></i> Location</h3>
                    <p style="font-size:0.875rem;color:var(--sa-text-secondary);margin-bottom:0;">{{ $business->address }}</p>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            {{-- Contact card --}}
            <div class="sa-card sa-card-body mb-3">
                <h3 style="font-size:0.9375rem;font-weight:700;margin-bottom:0.75rem;"><i class="bi bi-telephone"></i> Contact</h3>
                <div class="d-flex flex-column gap-2">
                    @if($business->whatsapp_link)
                        <a href="{{ $business->whatsapp_link }}" target="_blank" class="sa-btn sa-btn-success sa-btn-block sa-btn-sm">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </a>
                    @endif
                    @if($business->phone)
                        <a href="tel:{{ $business->phone }}" class="sa-btn sa-btn-outline sa-btn-block sa-btn-sm">
                            <i class="bi bi-telephone"></i> {{ $business->phone }}
                        </a>
                    @endif
                    @if($business->email)
                        <a href="mailto:{{ $business->email }}" class="sa-btn sa-btn-outline sa-btn-block sa-btn-sm">
                            <i class="bi bi-envelope"></i> {{ $business->email }}
                        </a>
                    @endif
                    @if($business->website)
                        <a href="{{ $business->website }}" target="_blank" class="sa-btn sa-btn-outline sa-btn-block sa-btn-sm">
                            <i class="bi bi-globe"></i> Website
                        </a>
                    @endif
                </div>
            </div>

            {{-- Social links --}}
            @if($business->facebook || $business->instagram || $business->tiktok)
                <div class="sa-card sa-card-body mb-3">
                    <h3 style="font-size:0.9375rem;font-weight:700;margin-bottom:0.75rem;"><i class="bi bi-share"></i> Social</h3>
                    <div class="d-flex gap-2">
                        @if($business->facebook)
                            <a href="{{ $business->facebook }}" target="_blank" class="sa-biz-social-link"><i class="bi bi-facebook"></i></a>
                        @endif
                        @if($business->instagram)
                            <a href="{{ $business->instagram }}" target="_blank" class="sa-biz-social-link"><i class="bi bi-instagram"></i></a>
                        @endif
                        @if($business->tiktok)
                            <a href="{{ $business->tiktok }}" target="_blank" class="sa-biz-social-link"><i class="bi bi-tiktok"></i></a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Owner card --}}
            <div class="sa-card sa-card-body mb-3">
                <h3 style="font-size:0.9375rem;font-weight:700;margin-bottom:0.5rem;"><i class="bi bi-person"></i> Owner</h3>
                <div class="d-flex align-items-center gap-2">
                    <div class="sa-avatar sa-avatar-sm">{{ strtoupper(substr($business->user->name, 0, 1)) }}</div>
                    <div>
                        <div style="font-size:0.875rem;font-weight:600;">{{ $business->user->name }}</div>
                        <div style="font-size:0.6875rem;color:var(--sa-text-muted);">Member since {{ $business->user->created_at->format('M Y') }}</div>
                    </div>
                </div>
            </div>

            <div style="text-align:center;font-size:0.6875rem;color:var(--sa-text-muted);margin-top:0.5rem;">
                <i class="bi bi-eye"></i> {{ number_format($business->views_count) }} views
            </div>
        </div>
    </div>

    {{-- Related --}}
    @if($related->count())
        <div class="mt-4 mb-section">
            <div class="sa-section-header">
                <h2>Similar Businesses</h2>
            </div>
            <div class="sa-biz-grid">
                @foreach($related as $biz)
                    @include('businesses._card', ['business' => $biz])
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

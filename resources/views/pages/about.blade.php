@extends('layouts.app')
@section('title', 'About')

@section('content')
<div class="sa-page py-3">
    <h1 class="mb-3">About SouthApp</h1>

    <div class="sa-card sa-card-body mb-3">
        <h3 class="text-red mb-2">Our Mission</h3>
        <p style="font-size:0.875rem;color:var(--sa-text-secondary);line-height:1.8;">
            {{ site_content('about.mission', 'SouthApp is the trusted community marketplace built specifically for the Congolese community in South Africa. We believe in empowering our community through safe, simple, and accessible trade.') }}
        </p>
    </div>

    <div class="sa-card sa-card-body mb-3">
        <h3 class="mb-2">What We Offer</h3>
        <div class="d-flex flex-column gap-3 mt-3">
            <div class="d-flex gap-3">
                <div class="sa-cat-icon" style="flex-shrink:0;"><i class="bi bi-shop"></i></div>
                <div>
                    <strong style="font-size:0.875rem;">Buy & Sell</strong>
                    <p style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-bottom:0;">Post listings, browse products, and connect with sellers directly.</p>
                </div>
            </div>
            <div class="d-flex gap-3">
                <div class="sa-cat-icon" style="flex-shrink:0;"><i class="bi bi-shield-check"></i></div>
                <div>
                    <strong style="font-size:0.875rem;">Trust & Safety</strong>
                    <p style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-bottom:0;">Verified sellers, reporting tools, and community moderation keep everyone safe.</p>
                </div>
            </div>
            <div class="d-flex gap-3">
                <div class="sa-cat-icon" style="flex-shrink:0;"><i class="bi bi-people"></i></div>
                <div>
                    <strong style="font-size:0.875rem;">Community Focused</strong>
                    <p style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-bottom:0;">Built by and for the Congolese community in South Africa.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

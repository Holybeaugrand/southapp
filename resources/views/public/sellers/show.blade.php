@extends('layouts.app')

@section('content')
    <section class="listing-detail-card">
        <div class="seller-card">
            <div class="seller-card__avatar">
                {{ strtoupper(substr($sellerProfile->display_name, 0, 1)) }}
            </div>
            <div>
                <span class="hero-panel__eyebrow">Seller profile</span>
                <h1 class="mt-3 mb-2">{{ $sellerProfile->display_name }}</h1>
                <p class="meta-copy">{{ $sellerProfile->headline }}</p>
                <div class="detail-meta mt-3">
                    <span><i class="bi bi-geo-alt"></i>{{ $sellerProfile->city?->name ?? 'South Africa' }}</span>
                    <span><i class="bi bi-chat-dots"></i>{{ $sellerProfile->preferred_contact_method }}</span>
                </div>
            </div>
        </div>

        <div class="surface-card p-4 mt-4">
            <h3>About this seller</h3>
            <p class="meta-copy mt-3">{{ $sellerProfile->about ?: 'This seller has not added a longer profile yet.' }}</p>
        </div>
    </section>

    <section class="premium-panel p-4">
        <x-section-heading title="Active listings" subtitle="Published items and services from this seller." />

        <div class="listing-grid">
            @forelse($listings as $listing)
                <x-listing-card :listing="$listing" />
            @empty
                <x-empty-state title="No active listings yet" message="This seller does not currently have any live listings." icon="bag" />
            @endforelse
        </div>

        <div class="mt-4">{{ $listings->links() }}</div>
    </section>
@endsection

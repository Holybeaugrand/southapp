@extends('layouts.app')

@section('content')
    <section class="dashboard-wrap">
        <div class="dashboard-card">
            <span class="hero-panel__eyebrow"><i class="bi bi-grid"></i>Your dashboard</span>
            <h1 class="mt-3 mb-2">Welcome back, {{ $user->name }}.</h1>
            <p class="meta-copy">Track your listings, favorites, messages, and seller profile from one clean mobile-first workspace.</p>

            <div class="dashboard-stat-grid mt-4">
                <div class="dashboard-stat"><strong>{{ $stats['listings'] }}</strong><span>My listings</span></div>
                <div class="dashboard-stat"><strong>{{ $stats['pending'] }}</strong><span>Pending moderation</span></div>
                <div class="dashboard-stat"><strong>{{ $stats['favorites'] }}</strong><span>Favorites saved</span></div>
                <div class="dashboard-stat"><strong>{{ $stats['inquiries'] }}</strong><span>Received inquiries</span></div>
            </div>
        </div>

        <div class="surface-card p-4">
            <h3>Quick actions</h3>
            <div class="d-grid gap-2 mt-3">
                <a href="{{ route('account.listings.create') }}" class="btn btn-premium">Post a listing</a>
                <a href="{{ route('account.profile.edit') }}" class="btn btn-premium-soft">Edit profile</a>
                <a href="{{ route('account.inquiries.index') }}" class="btn btn-premium-outline">View inquiries</a>
            </div>
        </div>
    </section>

    <section class="premium-panel p-4">
        <x-section-heading title="Recent listings" subtitle="Your latest marketplace activity." action-label="Manage listings" :action-url="route('account.listings.index')" />
        <div class="listing-grid">
            @forelse($recentListings as $listing)
                <x-listing-card :listing="$listing" />
            @empty
                <x-empty-state title="No listings yet" message="Create your first community listing in a guided seven-step flow." icon="plus-circle" action-label="Post a listing" :action-url="route('account.listings.create')" />
            @endforelse
        </div>
    </section>

    <section class="premium-panel p-4">
        <x-section-heading title="Recent notifications" subtitle="What happened recently in your marketplace activity." action-label="All notifications" :action-url="route('account.notifications.index')" />
        <div class="d-grid gap-3">
            @forelse($recentNotifications as $notification)
                <article class="surface-card p-4">
                    <strong>{{ $notification->title }}</strong>
                    <p class="meta-copy mt-2">{{ $notification->body }}</p>
                </article>
            @empty
                <x-empty-state title="No notifications yet" message="When someone inquires about your listing or moderation updates arrive, they will appear here." icon="bell" />
            @endforelse
        </div>
    </section>
@endsection

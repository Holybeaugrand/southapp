@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="sa-page py-3">
    {{-- Greeting --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="sa-seller-avatar" style="width:52px;height:52px;">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h2 class="mb-0" style="font-size:1.125rem;">Hello, {{ Str::words($user->name, 1, '') }}</h2>
                @include('components.user-badges', ['user' => $user, 'context' => 'profile', 'size' => 'sm'])
            </div>
            <p class="mb-0 text-secondary" style="font-size:0.8125rem;">{{ $user->email }}</p>
        </div>
    </div>

    {{-- KPI cards --}}
    <div class="row g-2 mb-4">
        <div class="col-6">
            <div class="sa-kpi sa-kpi-accent">
                <div class="sa-kpi-value">{{ $activeListings }}</div>
                <div class="sa-kpi-label">Active Listings</div>
            </div>
        </div>
        <div class="col-6">
            <div class="sa-kpi">
                <div class="sa-kpi-value">{{ $totalViews }}</div>
                <div class="sa-kpi-label">Total Views</div>
            </div>
        </div>
        <div class="col-6">
            <div class="sa-kpi">
                <div class="sa-kpi-value">{{ $totalFavorites }}</div>
                <div class="sa-kpi-label">Saves</div>
            </div>
        </div>
        <div class="col-6">
            <div class="sa-kpi">
                <div class="sa-kpi-value">{{ $unreadInquiries }}</div>
                <div class="sa-kpi-label">New Messages</div>
            </div>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="sa-card mb-4">
        <a href="{{ route('listings.create') }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:var(--sa-text);border-bottom:1px solid var(--sa-border-light);">
            <div class="sa-cat-icon"><i class="bi bi-plus-circle" style="color:var(--sa-red);"></i></div>
            <div class="flex-grow-1"><strong style="font-size:0.9375rem;">Post New Listing</strong></div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="{{ route('account.listings') }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:var(--sa-text);border-bottom:1px solid var(--sa-border-light);">
            <div class="sa-cat-icon"><i class="bi bi-box-seam" style="color:var(--sa-red);"></i></div>
            <div class="flex-grow-1"><strong style="font-size:0.9375rem;">My Listings</strong></div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="{{ route('account.businesses') }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:var(--sa-text);border-bottom:1px solid var(--sa-border-light);">
            <div class="sa-cat-icon"><i class="bi bi-shop" style="color:var(--sa-red);"></i></div>
            <div class="flex-grow-1"><strong style="font-size:0.9375rem;">My Businesses</strong></div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="{{ route('account.favorites') }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:var(--sa-text);border-bottom:1px solid var(--sa-border-light);">
            <div class="sa-cat-icon"><i class="bi bi-heart" style="color:var(--sa-red);"></i></div>
            <div class="flex-grow-1"><strong style="font-size:0.9375rem;">Saved Items</strong></div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="{{ route('account.inquiries') }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:var(--sa-text);border-bottom:1px solid var(--sa-border-light);">
            <div class="sa-cat-icon"><i class="bi bi-chat-dots" style="color:var(--sa-red);"></i></div>
            <div class="flex-grow-1">
                <strong style="font-size:0.9375rem;">Messages</strong>
                @if($unreadInquiries > 0)<span class="sa-badge sa-badge-red ms-2">{{ $unreadInquiries }}</span>@endif
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="{{ route('account.notifications') }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:var(--sa-text);border-bottom:1px solid var(--sa-border-light);">
            <div class="sa-cat-icon"><i class="bi bi-bell" style="color:var(--sa-red);"></i></div>
            <div class="flex-grow-1">
                <strong style="font-size:0.9375rem;">Notifications</strong>
                @if(auth()->user()->appNotifications()->inbox()->unread()->count() > 0)
                    <span class="sa-badge sa-badge-red ms-2">{{ auth()->user()->appNotifications()->inbox()->unread()->count() }}</span>
                @endif
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="{{ route('account.badges') }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:var(--sa-text);border-bottom:1px solid var(--sa-border-light);">
            <div class="sa-cat-icon"><i class="bi bi-award" style="color:var(--sa-red);"></i></div>
            <div class="flex-grow-1"><strong style="font-size:0.9375rem;">My Badges</strong></div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="{{ route('account.profile') }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:var(--sa-text);border-bottom:1px solid var(--sa-border-light);">
            <div class="sa-cat-icon"><i class="bi bi-person" style="color:var(--sa-red);"></i></div>
            <div class="flex-grow-1"><strong style="font-size:0.9375rem;">Edit Profile</strong></div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="{{ route('account.settings') }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:var(--sa-text);">
            <div class="sa-cat-icon"><i class="bi bi-gear" style="color:var(--sa-red);"></i></div>
            <div class="flex-grow-1"><strong style="font-size:0.9375rem;">Settings</strong></div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
    </div>

    {{-- Recent listings --}}
    @if($recentListings->count())
        <div class="sa-section-header">
            <h2>Recent Listings</h2>
            <a href="{{ route('account.listings') }}" class="sa-view-all">View All</a>
        </div>
        @foreach($recentListings as $listing)
            <a href="{{ route('listings.show', $listing) }}" class="sa-card d-flex align-items-center gap-3 p-3 mb-2 text-decoration-none" style="color:var(--sa-text);">
                <div style="width:56px;height:56px;border-radius:10px;overflow:hidden;flex-shrink:0;background:var(--sa-border-light);">
                    @if($listing->images->isNotEmpty())
                        <img src="{{ asset('storage/' . $listing->images->first()->path) }}" style="width:100%;height:100%;object-fit:cover;" alt="">
                    @endif
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div style="font-size:0.875rem;font-weight:600;">{{ Str::limit($listing->title, 35) }}</div>
                    <div style="font-size:0.75rem;color:var(--sa-text-secondary);">{{ $listing->formatted_price }} &middot; {{ $listing->city->name ?? '' }}</div>
                </div>
                <span class="sa-badge {{ $listing->status === 'active' ? 'sa-badge-success' : ($listing->status === 'sold' ? 'sa-badge-muted' : 'sa-badge-warning') }}">{{ ucfirst($listing->status) }}</span>
            </a>
        @endforeach
    @endif

    {{-- Admin link --}}
    @if($user->isAdmin())
        <div class="sa-divider"></div>
        <a href="{{ route('admin.dashboard') }}" class="sa-btn sa-btn-outline sa-btn-block mb-3">
            <i class="bi bi-shield-check"></i> Admin Dashboard
        </a>
    @endif

    {{-- Logout --}}
    <form action="{{ route('logout') }}" method="POST" class="mb-4">
        @csrf
        <button type="submit" class="sa-btn sa-btn-ghost sa-btn-block" style="color:var(--sa-danger);">
            <i class="bi bi-box-arrow-left"></i> Log Out
        </button>
    </form>
</div>
@endsection

@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <section class="admin-wrap">
        <div class="admin-table-card">
            <span class="hero-panel__eyebrow"><i class="bi bi-speedometer2"></i>Admin dashboard</span>
            <h1 class="mt-3 mb-2">Marketplace overview</h1>
            <div class="admin-kpi-grid mt-4">
                <div class="admin-kpi"><strong>{{ $kpis['total_listings'] }}</strong><span>Total listings</span></div>
                <div class="admin-kpi"><strong>{{ $kpis['pending_listings'] }}</strong><span>Pending moderation</span></div>
                <div class="admin-kpi"><strong>{{ $kpis['reported_listings'] }}</strong><span>Pending reports</span></div>
                <div class="admin-kpi"><strong>{{ $kpis['users'] }}</strong><span>Users</span></div>
            </div>
        </div>

        <div class="surface-card p-4">
            <h3>Quick admin actions</h3>
            <div class="d-grid gap-2 mt-3">
                <a href="{{ route('admin.listings.index', ['status' => 'pending']) }}" class="btn btn-premium">Review pending listings</a>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-premium-soft">Manage reports</a>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-premium-outline">Homepage banners</a>
            </div>
        </div>
    </section>

    <section class="admin-table-card">
        <x-section-heading title="Recent listings" subtitle="Latest activity across the marketplace." action-label="All listings" :action-url="route('admin.listings.index')" />
        <table class="admin-table">
            <thead><tr><th>Title</th><th>Seller</th><th>Status</th><th>City</th></tr></thead>
            <tbody>
                @foreach($recentListings as $listing)
                    <tr>
                        <td>{{ $listing->title }}</td>
                        <td>{{ $listing->user->name }}</td>
                        <td><span class="status-pill status-pill--{{ $listing->status }}">{{ ucfirst($listing->status) }}</span></td>
                        <td>{{ $listing->city?->name ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <div class="row g-4">
        <div class="col-lg-6">
            <section class="admin-table-card h-100">
                <x-section-heading title="Category overview" subtitle="Where marketplace activity is concentrated." />
                <div class="d-grid gap-3">
                    @foreach($categoryOverview as $category)
                        <article class="surface-card p-3 d-flex justify-content-between align-items-center">
                            <strong>{{ $category->name }}</strong>
                            <span class="status-pill">{{ $category->listings_count }} listings</span>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
        <div class="col-lg-6">
            <section class="admin-table-card h-100">
                <x-section-heading title="City overview" subtitle="Top cities by listing volume." />
                <div class="d-grid gap-3">
                    @foreach($cityOverview as $city)
                        <article class="surface-card p-3 d-flex justify-content-between align-items-center">
                            <strong>{{ $city->name }}</strong>
                            <span class="status-pill">{{ $city->listings_count }} listings</span>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection

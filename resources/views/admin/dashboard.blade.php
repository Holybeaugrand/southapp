@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
<h1 class="mb-1">Dashboard</h1>
<p class="text-secondary mb-4" style="font-size:0.875rem;">Overview of your marketplace</p>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    @foreach([
        ['label' => 'Total Users', 'value' => $stats['total_users'], 'icon' => 'bi-people', 'accent' => false],
        ['label' => 'Active Listings', 'value' => $stats['active_listings'], 'icon' => 'bi-box-seam', 'accent' => true],
        ['label' => 'Pending Review', 'value' => $stats['pending_listings'], 'icon' => 'bi-clock', 'accent' => false],
        ['label' => 'Reports', 'value' => $stats['reported_listings'], 'icon' => 'bi-flag', 'accent' => false],
        ['label' => 'Categories', 'value' => $stats['total_categories'], 'icon' => 'bi-tag', 'accent' => false],
        ['label' => 'Cities', 'value' => $stats['total_cities'], 'icon' => 'bi-geo-alt', 'accent' => false],
    ] as $kpi)
        <div class="col-6 col-md-4 col-lg-2">
            <div class="sa-kpi {{ $kpi['accent'] ? 'sa-kpi-accent' : '' }}">
                <div class="sa-kpi-value">{{ $kpi['value'] }}</div>
                <div class="sa-kpi-label">{{ $kpi['label'] }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    {{-- Pending Listings --}}
    <div class="col-lg-6">
        <div class="sa-card">
            <div class="p-3 d-flex align-items-center justify-content-between" style="border-bottom:1px solid var(--sa-border-light);">
                <h3 class="mb-0" style="font-size:0.9375rem;">Pending Moderation</h3>
                <a href="{{ route('admin.listings.index', ['status' => 'pending']) }}" class="sa-view-all">View All</a>
            </div>
            @forelse($pendingListings as $listing)
                <div class="d-flex align-items-center gap-3 p-3" style="border-bottom:1px solid var(--sa-border-light);">
                    <div class="flex-grow-1 min-w-0">
                        <div style="font-size:0.8125rem;font-weight:600;">{{ Str::limit($listing->title, 35) }}</div>
                        <div style="font-size:0.6875rem;color:var(--sa-text-muted);">by {{ $listing->user->name }} &middot; {{ $listing->created_at->diffForHumans(short:true) }}</div>
                    </div>
                    <div class="d-flex gap-1">
                        <form action="{{ route('admin.listings.approve', $listing) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="sa-btn sa-btn-success sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;"><i class="bi bi-check-lg"></i></button>
                        </form>
                        <form action="{{ route('admin.listings.reject', $listing) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="sa-btn sa-btn-danger sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;"><i class="bi bi-x-lg"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-3 text-center text-muted" style="font-size:0.8125rem;">No pending listings</div>
            @endforelse
        </div>
    </div>

    {{-- Reports --}}
    <div class="col-lg-6">
        <div class="sa-card">
            <div class="p-3 d-flex align-items-center justify-content-between" style="border-bottom:1px solid var(--sa-border-light);">
                <h3 class="mb-0" style="font-size:0.9375rem;">Recent Reports</h3>
                <a href="{{ route('admin.reports.index') }}" class="sa-view-all">View All</a>
            </div>
            @forelse($pendingReports as $report)
                <div class="d-flex align-items-center gap-3 p-3" style="border-bottom:1px solid var(--sa-border-light);">
                    <div class="flex-grow-1 min-w-0">
                        <div style="font-size:0.8125rem;font-weight:600;">{{ $report->reason }}</div>
                        <div style="font-size:0.6875rem;color:var(--sa-text-muted);">
                            {{ Str::limit($report->listing->title ?? 'Deleted', 25) }} &middot; by {{ $report->user->name }}
                        </div>
                    </div>
                    <span class="sa-badge sa-badge-warning">Pending</span>
                </div>
            @empty
                <div class="p-3 text-center text-muted" style="font-size:0.8125rem;">No pending reports</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent Listings --}}
<div class="sa-card mt-4">
    <div class="p-3 d-flex align-items-center justify-content-between" style="border-bottom:1px solid var(--sa-border-light);">
        <h3 class="mb-0" style="font-size:0.9375rem;">Recent Listings</h3>
        <a href="{{ route('admin.listings.index') }}" class="sa-view-all">View All</a>
    </div>
    <div class="table-responsive">
        <table class="sa-table">
            <thead>
                <tr><th>Title</th><th>User</th><th>Category</th><th>City</th><th>Status</th><th>Date</th></tr>
            </thead>
            <tbody>
                @foreach($recentListings as $listing)
                    <tr>
                        <td><strong>{{ Str::limit($listing->title, 30) }}</strong></td>
                        <td>{{ $listing->user->name }}</td>
                        <td>{{ $listing->category->name }}</td>
                        <td>{{ $listing->city->name ?? '-' }}</td>
                        <td><span class="sa-badge {{ $listing->status === 'active' ? 'sa-badge-success' : ($listing->status === 'pending' ? 'sa-badge-warning' : 'sa-badge-muted') }}">{{ ucfirst($listing->status) }}</span></td>
                        <td style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $listing->created_at->format('M d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Manage Listings')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="mb-0">Manage Listings</h1>
</div>

<div class="sa-card sa-card-body mb-3">
    <form action="{{ route('admin.listings.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" class="sa-input" placeholder="Search listings..." value="{{ request('q') }}" style="max-width:300px;">
        <select name="status" class="sa-input" style="max-width:160px;">
            <option value="">All Status</option>
            @foreach(['active','pending','sold','draft','rejected','expired'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Filter</button>
    </form>
</div>

<div class="sa-card">
    <div class="table-responsive">
        <table class="sa-table">
            <thead>
                <tr><th>Listing</th><th>User</th><th>Category</th><th>Price</th><th>Status</th><th>Featured</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($listings as $listing)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:40px;height:40px;border-radius:8px;overflow:hidden;flex-shrink:0;background:var(--sa-border-light);">
                                    @if($listing->images->isNotEmpty())
                                        <img src="{{ asset('storage/' . $listing->images->first()->path) }}" style="width:100%;height:100%;object-fit:cover;" alt="">
                                    @endif
                                </div>
                                <strong style="font-size:0.8125rem;">{{ Str::limit($listing->title, 30) }}</strong>
                            </div>
                        </td>
                        <td style="font-size:0.8125rem;">{{ $listing->user->name }}</td>
                        <td style="font-size:0.8125rem;">{{ $listing->category->name }}</td>
                        <td style="font-size:0.8125rem;font-weight:600;">R {{ number_format($listing->price, 0) }}</td>
                        <td><span class="sa-badge {{ $listing->status === 'active' ? 'sa-badge-success' : ($listing->status === 'pending' ? 'sa-badge-warning' : 'sa-badge-muted') }}">{{ ucfirst($listing->status) }}</span></td>
                        <td>
                            <form action="{{ route('admin.listings.featured', $listing) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;color:{{ $listing->is_featured ? 'var(--sa-red)' : 'var(--sa-text-muted)' }};">
                                    <i class="bi {{ $listing->is_featured ? 'bi-star-fill' : 'bi-star' }}"></i>
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.listings.edit', $listing) }}" class="sa-btn sa-btn-primary sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($listing->status === 'pending')
                                    <form action="{{ route('admin.listings.approve', $listing) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="sa-btn sa-btn-success sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;" title="Approve"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                    <form action="{{ route('admin.listings.reject', $listing) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="sa-btn sa-btn-danger sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;" title="Reject"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.listings.destroy', $listing) }}" method="POST" onsubmit="return confirm('Delete this listing?')">
                                    @csrf @method('DELETE')
                                    <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;color:var(--sa-danger);" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No listings found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 d-flex justify-content-center sa-pagination">
        {{ $listings->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>
@endsection

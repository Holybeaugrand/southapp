@extends('layouts.app')
@section('title', 'My Listings')

@section('content')
<div class="sa-page py-3">
    <h1 class="mb-3">My Listings</h1>

    {{-- Status filter --}}
    <div class="sa-scroll-row mb-3" style="gap:0.5rem;">
        @foreach(['all' => 'All', 'active' => 'Active', 'pending' => 'Pending', 'sold' => 'Sold', 'draft' => 'Draft'] as $key => $label)
            <a href="{{ route('account.listings', ['status' => $key]) }}" class="sa-chip {{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    @forelse($listings as $listing)
        <div class="sa-card d-flex align-items-center gap-3 p-3 mb-2">
            <a href="{{ route('listings.show', $listing) }}" style="width:64px;height:64px;border-radius:10px;overflow:hidden;flex-shrink:0;background:var(--sa-border-light);display:block;">
                @if($listing->images->isNotEmpty())
                    <img src="{{ asset('storage/' . $listing->images->first()->path) }}" style="width:100%;height:100%;object-fit:cover;" alt="">
                @endif
            </a>
            <div class="flex-grow-1 min-w-0">
                <a href="{{ route('listings.show', $listing) }}" style="font-size:0.875rem;font-weight:600;color:var(--sa-text);text-decoration:none;">{{ Str::limit($listing->title, 40) }}</a>
                <div style="font-size:0.75rem;color:var(--sa-text-secondary);">{{ $listing->formatted_price }} &middot; {{ $listing->views_count }} views</div>
                <span class="sa-badge {{ $listing->status === 'active' ? 'sa-badge-success' : ($listing->status === 'sold' ? 'sa-badge-muted' : 'sa-badge-warning') }}">{{ ucfirst($listing->status) }}</span>
            </div>
            <a href="{{ route('listings.edit', $listing) }}" class="sa-btn sa-btn-ghost sa-btn-icon" title="Edit">
                <i class="bi bi-pencil"></i>
            </a>
        </div>
    @empty
        <div class="sa-empty">
            <i class="bi bi-box-seam"></i>
            <h3>No listings yet</h3>
            <p>Start selling by posting your first listing</p>
            <a href="{{ route('listings.create') }}" class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-plus-lg"></i> Post a Listing</a>
        </div>
    @endforelse

    <div class="d-flex justify-content-center mt-3 sa-pagination">
        {{ $listings->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>
@endsection

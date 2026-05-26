@extends('layouts.app')
@section('title', 'My Businesses')

@section('content')
<div class="sa-page py-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="mb-0">My Businesses</h1>
        <a href="{{ route('businesses.create') }}" class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-plus-lg"></i> Add</a>
    </div>

    @forelse($businesses as $biz)
        <div class="sa-card d-flex align-items-center gap-3 p-3 mb-2">
            <a href="{{ route('businesses.show', $biz) }}" style="width:56px;height:56px;border-radius:12px;overflow:hidden;flex-shrink:0;background:var(--sa-border-light);display:flex;align-items:center;justify-content:center;">
                @if($biz->logo_url)
                    <img src="{{ $biz->logo_url }}" style="width:100%;height:100%;object-fit:cover;" alt="">
                @else
                    <i class="bi {{ $biz->category->icon ?? 'bi-shop' }}" style="font-size:1.25rem;color:var(--sa-text-muted);"></i>
                @endif
            </a>
            <div class="flex-grow-1 min-w-0">
                <a href="{{ route('businesses.show', $biz) }}" style="font-size:0.875rem;font-weight:600;color:var(--sa-text);text-decoration:none;">{{ Str::limit($biz->name, 40) }}</a>
                <div style="font-size:0.75rem;color:var(--sa-text-secondary);">{{ $biz->category->name ?? '' }} &middot; {{ number_format($biz->views_count) }} views</div>
                <span class="sa-badge {{ $biz->status_badge }}">{{ ucfirst($biz->status) }}</span>
                @include('components.business-badges', ['business' => $biz, 'size' => 'xs', 'max' => 3])
            </div>
            <div class="d-flex gap-1">
                <a href="{{ route('businesses.edit', $biz) }}" class="sa-btn sa-btn-ghost sa-btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('businesses.destroy', $biz) }}" method="POST" onsubmit="return confirm('Delete this business?');">
                    @csrf @method('DELETE')
                    <button class="sa-btn sa-btn-ghost sa-btn-icon" title="Delete" style="color:var(--sa-danger);"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    @empty
        <div class="sa-empty">
            <i class="bi bi-shop-window"></i>
            <h3>No businesses yet</h3>
            <p>List your business and reach the community!</p>
            <a href="{{ route('businesses.create') }}" class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-plus-lg"></i> List Your Business</a>
        </div>
    @endforelse
</div>
@endsection

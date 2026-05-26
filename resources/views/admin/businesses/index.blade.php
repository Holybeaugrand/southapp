@extends('layouts.admin')
@section('title', 'Businesses')

@push('styles')
<style>
    .adm-biz-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    .adm-biz-header h1 { margin: 0; font-size: clamp(1.25rem, 2vw, 1.75rem); }
    .adm-biz-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
    .adm-biz-tabs {
        display: flex;
        gap: 0.5rem;
        overflow-x: auto;
        padding-bottom: 0.25rem;
        margin-bottom: 1rem;
        scrollbar-width: none;
    }
    .adm-biz-tabs::-webkit-scrollbar { display: none; }
    .adm-biz-search {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    .adm-biz-search .sa-input { flex: 1; min-width: 0; min-height: 40px; }

    /* Desktop: table view */
    .adm-biz-table { display: block; }
    .adm-biz-cards { display: none; }

    /* Mobile: card view */
    @media (max-width: 767px) {
        .adm-biz-table { display: none; }
        .adm-biz-cards { display: grid; gap: 0.75rem; }
        .adm-biz-card {
            background: var(--sa-card);
            border: 1px solid var(--sa-border-light);
            border-radius: var(--sa-radius-lg);
            padding: 0.875rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .adm-biz-card__top {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .adm-biz-card__thumb {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .adm-biz-card__thumb-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--sa-border-light);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .adm-biz-card__info { flex: 1; min-width: 0; }
        .adm-biz-card__name {
            font-weight: 700;
            font-size: 0.875rem;
            line-height: 1.3;
            margin-bottom: 0.125rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .adm-biz-card__badges {
            display: flex;
            gap: 0.25rem;
            margin-top: 0.125rem;
        }
        .adm-biz-card__meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1rem;
            font-size: 0.75rem;
            color: var(--sa-text-secondary);
        }
        .adm-biz-card__meta span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        .adm-biz-card__actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            border-top: 1px solid var(--sa-border-light);
            padding-top: 0.75rem;
        }
        .adm-biz-card__actions .sa-btn,
        .adm-biz-card__actions form { flex: 1; min-width: 0; }
        .adm-biz-card__actions .sa-btn { justify-content: center; min-height: 36px; font-size: 0.75rem; }
        .adm-biz-card__actions form .sa-btn { width: 100%; }
    }

    @media (min-width: 768px) {
        .adm-biz-search .sa-input { max-width: 320px; flex: none; }
    }
</style>
@endpush

@section('content')
<div class="adm-biz-header">
    <h1>Community Businesses</h1>
    <div class="adm-biz-actions">
        <a href="{{ route('admin.businesses.categories') }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-tag"></i> Categories</a>
        <a href="{{ route('admin.businesses.badges') }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-award"></i> Badges</a>
    </div>
</div>

{{-- Status tabs --}}
<div class="adm-biz-tabs">
    @foreach(['all' => 'All', 'pending' => 'Pending', 'active' => 'Active', 'rejected' => 'Rejected', 'suspended' => 'Suspended'] as $key => $label)
        <a href="{{ route('admin.businesses.index', ['status' => $key]) }}" class="sa-chip {{ $status === $key ? 'active' : '' }}">
            {{ $label }} ({{ $counts[$key] ?? 0 }})
        </a>
    @endforeach
</div>

{{-- Search --}}
<form action="{{ route('admin.businesses.index') }}" method="GET" class="adm-biz-search">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search businesses..." class="sa-input">
    <button class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-search"></i></button>
</form>

@if($businesses->count())
    {{-- Desktop Table --}}
    <div class="adm-biz-table">
        <div class="sa-table-wrap">
            <table class="sa-table">
                <thead>
                    <tr>
                        <th>Business</th>
                        <th>Owner</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th style="width:180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($businesses as $biz)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($biz->logo)
                                        <img src="{{ asset('storage/' . $biz->logo) }}" style="width:32px;height:32px;border-radius:8px;object-fit:cover;">
                                    @else
                                        <div style="width:32px;height:32px;border-radius:8px;background:var(--sa-border-light);display:flex;align-items:center;justify-content:center;">
                                            <i class="bi bi-shop" style="font-size:0.75rem;color:var(--sa-text-muted);"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div style="font-weight:600;font-size:0.8125rem;">{{ Str::limit($biz->name, 30) }}</div>
                                        @if($biz->is_featured) <span class="sa-badge sa-badge-red" style="font-size:0.5625rem;">Featured</span> @endif
                                        @if($biz->is_verified) <span class="sa-badge sa-badge-info" style="font-size:0.5625rem;">Verified</span> @endif
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:0.8125rem;">{{ $biz->user->name ?? '—' }}</td>
                            <td style="font-size:0.8125rem;">{{ $biz->category->name ?? '—' }}</td>
                            <td><span class="sa-badge {{ $biz->status_badge }}">{{ ucfirst($biz->status) }}</span></td>
                            <td style="font-size:0.8125rem;">{{ number_format($biz->views_count) }}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    @if($biz->status !== 'active')
                                        <form action="{{ route('admin.businesses.status', $biz) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="active">
                                            <button class="sa-btn sa-btn-success sa-btn-xs">Approve</button>
                                        </form>
                                    @endif
                                    @if($biz->status !== 'rejected')
                                        <form action="{{ route('admin.businesses.status', $biz) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button class="sa-btn sa-btn-outline sa-btn-xs">Reject</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.businesses.toggle-featured', $biz) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="sa-btn sa-btn-ghost sa-btn-xs" title="{{ $biz->is_featured ? 'Unfeature' : 'Feature' }}">
                                            <i class="bi bi-star{{ $biz->is_featured ? '-fill' : '' }}" style="color:#F5A623;"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.businesses.toggle-verified', $biz) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="sa-btn sa-btn-ghost sa-btn-xs" title="{{ $biz->is_verified ? 'Unverify' : 'Verify' }}">
                                            <i class="bi bi-patch-check{{ $biz->is_verified ? '-fill' : '' }}" style="color:#1DA1F2;"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.community-ads.from-business', $biz) }}" class="sa-btn sa-btn-ghost sa-btn-xs" title="Create Ad from this business" style="color:var(--sa-red);"><i class="bi bi-badge-ad"></i></a>
                                    <a href="{{ route('admin.businesses.edit', $biz) }}" class="sa-btn sa-btn-ghost sa-btn-xs"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.businesses.destroy', $biz) }}" method="POST" onsubmit="return confirm('Delete?');">
                                        @csrf @method('DELETE')
                                        <button class="sa-btn sa-btn-ghost sa-btn-xs" style="color:var(--sa-danger);"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Mobile Cards --}}
    <div class="adm-biz-cards">
        @foreach($businesses as $biz)
            <div class="adm-biz-card">
                <div class="adm-biz-card__top">
                    @if($biz->logo)
                        <img src="{{ asset('storage/' . $biz->logo) }}" class="adm-biz-card__thumb" alt="">
                    @else
                        <div class="adm-biz-card__thumb-placeholder">
                            <i class="bi bi-shop" style="font-size:1rem;color:var(--sa-text-muted);"></i>
                        </div>
                    @endif
                    <div class="adm-biz-card__info">
                        <div class="adm-biz-card__name">{{ $biz->name }}</div>
                        <div class="adm-biz-card__badges">
                            @if($biz->is_featured) <span class="sa-badge sa-badge-red" style="font-size:0.5625rem;">Featured</span> @endif
                            @if($biz->is_verified) <span class="sa-badge sa-badge-info" style="font-size:0.5625rem;">Verified</span> @endif
                        </div>
                    </div>
                    <span class="sa-badge {{ $biz->status_badge }}">{{ ucfirst($biz->status) }}</span>
                </div>
                <div class="adm-biz-card__meta">
                    <span><i class="bi bi-person"></i> {{ $biz->user->name ?? '—' }}</span>
                    <span><i class="bi bi-tag"></i> {{ $biz->category->name ?? '—' }}</span>
                    <span><i class="bi bi-eye"></i> {{ number_format($biz->views_count) }} views</span>
                </div>
                <div class="adm-biz-card__actions">
                    @if($biz->status !== 'active')
                        <form action="{{ route('admin.businesses.status', $biz) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="active">
                            <button class="sa-btn sa-btn-success sa-btn-xs">Approve</button>
                        </form>
                    @endif
                    @if($biz->status !== 'rejected')
                        <form action="{{ route('admin.businesses.status', $biz) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button class="sa-btn sa-btn-outline sa-btn-xs">Reject</button>
                        </form>
                    @endif
                    <form action="{{ route('admin.businesses.toggle-featured', $biz) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="sa-btn sa-btn-ghost sa-btn-xs">
                            <i class="bi bi-star{{ $biz->is_featured ? '-fill' : '' }}" style="color:#F5A623;"></i>
                            {{ $biz->is_featured ? 'Unfeature' : 'Feature' }}
                        </button>
                    </form>
                    <form action="{{ route('admin.businesses.toggle-verified', $biz) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="sa-btn sa-btn-ghost sa-btn-xs">
                            <i class="bi bi-patch-check{{ $biz->is_verified ? '-fill' : '' }}" style="color:#1DA1F2;"></i>
                            {{ $biz->is_verified ? 'Unverify' : 'Verify' }}
                        </button>
                    </form>
                    <a href="{{ route('admin.community-ads.from-business', $biz) }}" class="sa-btn sa-btn-outline sa-btn-xs" style="color:var(--sa-red);border-color:var(--sa-red);">
                        <i class="bi bi-badge-ad"></i> Create Ad
                    </a>
                    <a href="{{ route('admin.businesses.edit', $biz) }}" class="sa-btn sa-btn-outline sa-btn-xs">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('admin.businesses.destroy', $biz) }}" method="POST" onsubmit="return confirm('Delete?');">
                        @csrf @method('DELETE')
                        <button class="sa-btn sa-btn-ghost sa-btn-xs" style="color:var(--sa-danger);">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-3 sa-pagination">{{ $businesses->links('vendor.pagination.bootstrap-5') }}</div>
@else
    <div class="sa-empty">
        <i class="bi bi-shop-window"></i>
        <h3>No businesses</h3>
    </div>
@endif
@endsection

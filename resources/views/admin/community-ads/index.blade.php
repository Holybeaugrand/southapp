@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="mb-1">Community Ads</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">Manage advertising campaigns for local businesses</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.businesses.index') }}" class="sa-btn sa-btn-outline sa-btn-sm">
            <i class="bi bi-shop"></i> From Business
        </a>
        <a href="{{ route('admin.community-ads.create') }}" class="sa-btn sa-btn-red">
            <i class="bi bi-plus-circle"></i> Create Ad
        </a>
    </div>
</div>

{{-- Filters --}}
<div class="sa-card sa-card-body mb-4">
    <form method="GET" class="row g-3">
        <div class="col-md-3">
            <input type="text" name="search" class="sa-input" placeholder="Search ads..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="status" class="sa-input">
                <option value="">All Statuses</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="paused" {{ request('status') === 'paused' ? 'selected' : '' }}>Paused</option>
                <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="advertiser_id" class="sa-input">
                <option value="">All Advertisers</option>
                @foreach($advertisers as $advertiser)
                    <option value="{{ $advertiser->id }}" {{ request('advertiser_id') == $advertiser->id ? 'selected' : '' }}>
                        {{ $advertiser->business_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="type" class="sa-input">
                <option value="">All Types</option>
                <option value="banner" {{ request('type') === 'banner' ? 'selected' : '' }}>Banner</option>
                <option value="card" {{ request('type') === 'card' ? 'selected' : '' }}>Card</option>
                <option value="sponsored_listing" {{ request('type') === 'sponsored_listing' ? 'selected' : '' }}>Sponsored Listing</option>
                <option value="featured_business" {{ request('type') === 'featured_business' ? 'selected' : '' }}>Featured Business</option>
                <option value="promotional" {{ request('type') === 'promotional' ? 'selected' : '' }}>Promotional</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="sa-btn sa-btn-muted">
                <i class="bi bi-funnel"></i> Filter
            </button>
            <a href="{{ route('admin.community-ads.index') }}" class="sa-btn sa-btn-muted">
                <i class="bi bi-x-circle"></i> Clear
            </a>
        </div>
    </form>
</div>

{{-- Stats Overview --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="sa-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#E8F5E9;color:#2E7D32;display:flex;align-items:center;justify-content:center;font-size:1.25rem;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <div style="font-size:1.75rem;font-weight:700;color:var(--sa-text);">{{ $ads->where('status', 'active')->count() }}</div>
                    <div style="font-size:0.8125rem;color:var(--sa-text-muted);">Active Ads</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="sa-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#FFF3E0;color:#E65100;display:flex;align-items:center;justify-content:center;font-size:1.25rem;">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div>
                    <div style="font-size:1.75rem;font-weight:700;color:var(--sa-text);">{{ $ads->where('status', 'scheduled')->count() }}</div>
                    <div style="font-size:0.8125rem;color:var(--sa-text-muted);">Scheduled</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="sa-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#E3F2FD;color:#1565C0;display:flex;align-items:center;justify-content:center;font-size:1.25rem;">
                    <i class="bi bi-pause-circle-fill"></i>
                </div>
                <div>
                    <div style="font-size:1.75rem;font-weight:700;color:var(--sa-text);">{{ $ads->where('status', 'paused')->count() }}</div>
                    <div style="font-size:0.8125rem;color:var(--sa-text-muted);">Paused</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="sa-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#FFEBEE;color:#C62828;display:flex;align-items:center;justify-content:center;font-size:1.25rem;">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <div>
                    <div style="font-size:1.75rem;font-weight:700;color:var(--sa-text);">{{ $ads->where('status', 'expired')->count() }}</div>
                    <div style="font-size:0.8125rem;color:var(--sa-text-muted);">Expired</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Ads Table --}}
<div class="sa-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background:var(--sa-bg);border-bottom:2px solid var(--sa-border);">
                <tr>
                    <th style="font-size:0.75rem;text-transform:uppercase;font-weight:700;padding:1rem;">Preview</th>
                    <th style="font-size:0.75rem;text-transform:uppercase;font-weight:700;padding:1rem;">Ad Details</th>
                    <th style="font-size:0.75rem;text-transform:uppercase;font-weight:700;padding:1rem;">Advertiser</th>
                    <th style="font-size:0.75rem;text-transform:uppercase;font-weight:700;padding:1rem;">Status</th>
                    <th style="font-size:0.75rem;text-transform:uppercase;font-weight:700;padding:1rem;">Schedule</th>
                    <th style="font-size:0.75rem;text-transform:uppercase;font-weight:700;padding:1rem;">Performance</th>
                    <th style="font-size:0.75rem;text-transform:uppercase;font-weight:700;padding:1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ads as $ad)
                    <tr>
                        <td style="padding:1rem;">
                            @if($ad->getPrimaryAsset())
                                <img src="{{ asset('storage/' . $ad->getPrimaryAsset()->image_path) }}" 
                                     alt="{{ $ad->title }}" 
                                     style="width:80px;height:50px;object-fit:cover;border-radius:8px;">
                            @else
                                <div style="width:80px;height:50px;background:var(--sa-bg);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--sa-text-muted);">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </td>
                        <td style="padding:1rem;">
                            <div style="font-weight:600;font-size:0.875rem;margin-bottom:0.25rem;">{{ $ad->title }}</div>
                            @if($ad->campaign_name)
                                <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $ad->campaign_name }}</div>
                            @endif
                            <div class="mt-1">
                                <span class="sa-badge sa-badge-muted" style="font-size:0.6875rem;">{{ ucfirst($ad->type) }}</span>
                                @if($ad->priority > 0)
                                    <span class="sa-badge sa-badge-red" style="font-size:0.6875rem;">Priority {{ $ad->priority }}</span>
                                @endif
                            </div>
                        </td>
                        <td style="padding:1rem;">
                            <div style="font-size:0.8125rem;font-weight:600;">{{ $ad->advertiser->business_name }}</div>
                            @if($ad->advertiser->contact_name)
                                <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $ad->advertiser->contact_name }}</div>
                            @endif
                        </td>
                        <td style="padding:1rem;">
                            @php
                                $statusColors = [
                                    'draft' => 'secondary',
                                    'active' => 'success',
                                    'paused' => 'warning',
                                    'scheduled' => 'info',
                                    'expired' => 'danger',
                                    'archived' => 'dark',
                                ];
                                $statusColor = $statusColors[$ad->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusColor }}" style="font-size:0.75rem;">{{ ucfirst($ad->status) }}</span>
                        </td>
                        <td style="padding:1rem;font-size:0.75rem;">
                            @if($ad->starts_at)
                                <div><i class="bi bi-calendar-check"></i> {{ $ad->starts_at->format('M d, Y') }}</div>
                            @endif
                            @if($ad->ends_at)
                                <div><i class="bi bi-calendar-x"></i> {{ $ad->ends_at->format('M d, Y') }}</div>
                            @endif
                        </td>
                        <td style="padding:1rem;font-size:0.75rem;">
                            <div><i class="bi bi-eye"></i> {{ number_format($ad->impressions) }}</div>
                            <div><i class="bi bi-cursor"></i> {{ number_format($ad->clicks) }}</div>
                            @if($ad->impressions > 0)
                                <div class="text-success"><i class="bi bi-graph-up"></i> {{ $ad->ctr }}%</div>
                            @endif
                        </td>
                        <td style="padding:1rem;">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.community-ads.edit', $ad) }}" class="btn btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('admin.community-ads.preview', $ad) }}" class="btn btn-outline-secondary" title="Preview" target="_blank">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.community-ads.destroy', $ad) }}" class="d-inline" onsubmit="return confirm('Delete this ad?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size:3rem;color:var(--sa-text-muted);"></i>
                            <p class="text-secondary mt-2">No ads found</p>
                            <a href="{{ route('admin.community-ads.create') }}" class="sa-btn sa-btn-red">Create Your First Ad</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($ads->hasPages())
        <div class="p-3 border-top">
            {{ $ads->links() }}
        </div>
    @endif
</div>
@endsection

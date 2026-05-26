@extends('layouts.admin')
@section('title', 'Groups')

@push('styles')
<style>
    .adm-grp-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    .adm-grp-header h1 { margin: 0; font-size: clamp(1.25rem, 2vw, 1.75rem); }
    .adm-grp-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
    .adm-grp-tabs {
        display: flex;
        gap: 0.5rem;
        overflow-x: auto;
        padding-bottom: 0.25rem;
        margin-bottom: 1rem;
        scrollbar-width: none;
    }
    .adm-grp-tabs::-webkit-scrollbar { display: none; }
    .adm-grp-search {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    .adm-grp-search .sa-input { flex: 1; min-width: 0; min-height: 40px; }

    /* Desktop: table view */
    .adm-grp-table { display: block; }
    .adm-grp-cards { display: none; }

    /* Mobile: card view */
    @media (max-width: 767px) {
        .adm-grp-table { display: none; }
        .adm-grp-cards { display: grid; gap: 0.75rem; }
        .adm-grp-card {
            background: var(--sa-card);
            border: 1px solid var(--sa-border-light);
            border-radius: var(--sa-radius-lg);
            padding: 0.875rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .adm-grp-card__top {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .adm-grp-card__thumb {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .adm-grp-card__thumb-placeholder {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: var(--sa-border-light);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .adm-grp-card__info { flex: 1; min-width: 0; }
        .adm-grp-card__name {
            font-weight: 700;
            font-size: 0.875rem;
            line-height: 1.3;
            margin-bottom: 0.125rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .adm-grp-card__location {
            font-size: 0.6875rem;
            color: var(--sa-text-muted);
        }
        .adm-grp-card__stats {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1rem;
            font-size: 0.75rem;
            color: var(--sa-text-secondary);
        }
        .adm-grp-card__stats span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        .adm-grp-card__actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            border-top: 1px solid var(--sa-border-light);
            padding-top: 0.75rem;
        }
        .adm-grp-card__actions .sa-btn { flex: 1; min-width: 0; justify-content: center; min-height: 36px; font-size: 0.75rem; }
    }

    /* Table tweaks for desktop */
    @media (min-width: 768px) {
        .adm-grp-search .sa-input { max-width: 320px; flex: none; }
    }
</style>
@endpush

@section('content')
<div class="adm-grp-header">
    <h1>Community Groups</h1>
    <div class="adm-grp-actions">
        <a href="{{ route('admin.groups.categories') }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-tag"></i> Categories</a>
        <a href="{{ route('admin.groups.create') }}" class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-plus-lg"></i> Add Group</a>
    </div>
</div>

{{-- Status tabs --}}
<div class="adm-grp-tabs">
    @foreach(['all' => 'All', 'active' => 'Active', 'inactive' => 'Inactive'] as $key => $label)
        <a href="{{ route('admin.groups.index', ['status' => $key]) }}" class="sa-chip {{ ($status ?? 'all') === $key ? 'active' : '' }}">
            {{ $label }} ({{ $counts[$key] ?? 0 }})
        </a>
    @endforeach
</div>

{{-- Search --}}
<form action="{{ route('admin.groups.index') }}" method="GET" class="adm-grp-search">
    <input type="hidden" name="status" value="{{ $status ?? 'all' }}">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search groups..." class="sa-input">
    <button class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-search"></i></button>
</form>

@if($groups->count())
    {{-- Desktop Table --}}
    <div class="adm-grp-table">
        <div class="sa-table-wrap">
            <table class="sa-table">
                <thead>
                    <tr>
                        <th>Group</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Members</th>
                        <th>Views</th>
                        <th style="min-width:120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($groups as $group)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($group->cover_image)
                                        <img src="{{ asset('storage/' . $group->cover_image) }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                                    @else
                                        <div style="width:40px;height:40px;border-radius:8px;background:var(--sa-border-light);display:flex;align-items:center;justify-content:center;">
                                            <i class="bi bi-people" style="font-size:0.875rem;color:var(--sa-text-muted);"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div style="font-weight:600;font-size:0.8125rem;">{{ Str::limit($group->title, 30) }}</div>
                                        @if($group->location)
                                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);"><i class="bi bi-geo-alt"></i> {{ Str::limit($group->location, 25) }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:0.8125rem;">{{ $group->category->name ?? '—' }}</td>
                            <td><span class="sa-badge {{ $group->status_badge }}">{{ ucfirst($group->status) }}</span></td>
                            <td style="font-size:0.8125rem;">{{ number_format($group->members_count) }}</td>
                            <td style="font-size:0.8125rem;">{{ number_format($group->views_count) }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('admin.groups.toggle-status', $group) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="sa-btn sa-btn-ghost sa-btn-xs" title="{{ $group->status === 'active' ? 'Deactivate' : 'Activate' }}" style="padding:0.25rem 0.5rem;">
                                            <i class="bi bi-power" style="color:{{ $group->status === 'active' ? '#28a745' : '#dc3545' }};"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.groups.edit', $group) }}" class="sa-btn sa-btn-ghost sa-btn-xs" style="padding:0.25rem 0.5rem;"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.groups.destroy', $group) }}" method="POST" onsubmit="return confirm('Delete this group?');">
                                        @csrf @method('DELETE')
                                        <button class="sa-btn sa-btn-ghost sa-btn-xs" style="color:var(--sa-danger);padding:0.25rem 0.5rem;"><i class="bi bi-trash"></i></button>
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
    <div class="adm-grp-cards">
        @foreach($groups as $group)
            <div class="adm-grp-card">
                <div class="adm-grp-card__top">
                    @if($group->cover_image)
                        <img src="{{ asset('storage/' . $group->cover_image) }}" class="adm-grp-card__thumb" alt="">
                    @else
                        <div class="adm-grp-card__thumb-placeholder">
                            <i class="bi bi-people" style="font-size:1rem;color:var(--sa-text-muted);"></i>
                        </div>
                    @endif
                    <div class="adm-grp-card__info">
                        <div class="adm-grp-card__name">{{ $group->title }}</div>
                        @if($group->location)
                            <div class="adm-grp-card__location"><i class="bi bi-geo-alt"></i> {{ Str::limit($group->location, 30) }}</div>
                        @endif
                    </div>
                    <span class="sa-badge {{ $group->status_badge }}">{{ ucfirst($group->status) }}</span>
                </div>
                <div class="adm-grp-card__stats">
                    <span><i class="bi bi-tag"></i> {{ $group->category->name ?? '—' }}</span>
                    <span><i class="bi bi-people"></i> {{ number_format($group->members_count) }} members</span>
                    <span><i class="bi bi-eye"></i> {{ number_format($group->views_count) }} views</span>
                </div>
                <div class="adm-grp-card__actions">
                    <form action="{{ route('admin.groups.toggle-status', $group) }}" method="POST" style="flex:1;">
                        @csrf @method('PATCH')
                        <button class="sa-btn sa-btn-ghost sa-btn-xs" style="width:100%;min-height:36px;">
                            <i class="bi bi-power" style="color:{{ $group->status === 'active' ? '#28a745' : '#dc3545' }};"></i>
                            {{ $group->status === 'active' ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>
                    <a href="{{ route('admin.groups.edit', $group) }}" class="sa-btn sa-btn-outline sa-btn-xs" style="flex:1;min-height:36px;justify-content:center;">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('admin.groups.destroy', $group) }}" method="POST" onsubmit="return confirm('Delete this group?');" style="flex:1;">
                        @csrf @method('DELETE')
                        <button class="sa-btn sa-btn-ghost sa-btn-xs" style="width:100%;min-height:36px;color:var(--sa-danger);">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-3 sa-pagination">{{ $groups->links('vendor.pagination.bootstrap-5') }}</div>
@else
    <div class="sa-empty">
        <i class="bi bi-people"></i>
        <h3>No groups yet</h3>
        <p>Create your first community group to get started.</p>
        <a href="{{ route('admin.groups.create') }}" class="sa-btn sa-btn-primary mt-2"><i class="bi bi-plus-lg"></i> Add Group</a>
    </div>
@endif
@endsection

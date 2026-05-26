@extends('layouts.admin')
@section('title', 'Community Announcements')

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h1 class="mb-2">Community Announcements</h1>
                <p class="text-secondary mb-0" style="font-size:0.875rem;">
                    Manage community news, updates, alerts, and announcements for your users.
                </p>
            </div>
            <a href="{{ route('admin.announcements.create') }}" class="sa-btn sa-btn-red sa-btn-sm">
                <i class="bi bi-plus-lg"></i> New Announcement
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="sa-card sa-card-body text-center">
                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--sa-text-muted);">Total</div>
                <div class="sa-kpi-value mb-0">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-card sa-card-body text-center">
                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--sa-text-muted);">Active</div>
                <div class="sa-kpi-value mb-0 text-success">{{ $stats['active'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-card sa-card-body text-center">
                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--sa-text-muted);">Pinned</div>
                <div class="sa-kpi-value mb-0 text-warning">{{ $stats['pinned'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-card sa-card-body text-center">
                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--sa-text-muted);">Scheduled</div>
                <div class="sa-kpi-value mb-0 text-info">{{ $stats['scheduled'] }}</div>
            </div>
        </div>
    </div>

    {{-- Announcements List --}}
    <div class="sa-card">
        <div class="table-responsive">
            <table class="sa-table">
                <thead>
                    <tr>
                        <th style="width:50px;"></th>
                        <th>Announcement</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Published</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $announcement)
                        <tr class="{{ !$announcement->is_active ? 'text-muted' : '' }}">
                            <td>
                                @if($announcement->is_pinned)
                                    <i class="bi bi-pin-angle-fill text-warning" title="Pinned"></i>
                                @else
                                    <i class="bi bi-{{ $announcement->typeIcon() }} text-{{ $announcement->colorClass() }}"></i>
                                @endif
                            </td>
                            <td>
                                <strong style="font-size:0.875rem;">{{ Str::limit($announcement->title, 50) }}</strong>
                                <br><small class="text-muted">By {{ $announcement->user->name }}</small>
                                @if($announcement->action_url)
                                    <br><small><i class="bi bi-link-45deg"></i> {{ Str::limit($announcement->action_url, 30) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="sa-badge sa-badge-{{ $announcement->colorClass() }}">
                                    {{ $announcement->typeLabel() }}
                                </span>
                            </td>
                            <td>
                                @if($announcement->is_active)
                                    @if($announcement->isVisible())
                                        <span class="sa-badge sa-badge-success">Visible</span>
                                    @elseif($announcement->published_at && $announcement->published_at->isFuture())
                                        <span class="sa-badge sa-badge-info">Scheduled</span>
                                    @else
                                        <span class="sa-badge sa-badge-muted">Hidden</span>
                                    @endif
                                @else
                                    <span class="sa-badge sa-badge-muted">Inactive</span>
                                @endif
                            </td>
                            <td style="font-size:0.8125rem;">
                                {{ $announcement->published_at?->format('M d, Y') ?? 'Immediately' }}
                                @if($announcement->expires_at)
                                    <br><small class="text-muted">Expires: {{ $announcement->expires_at->format('M d, Y') }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('admin.announcements.toggle-pinned', $announcement) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;color:{{ $announcement->is_pinned ? 'var(--sa-warning)' : 'var(--sa-text-muted)' }};" title="{{ $announcement->is_pinned ? 'Unpin' : 'Pin' }}">
                                            <i class="bi {{ $announcement->is_pinned ? 'bi-pin-angle-fill' : 'bi-pin-angle' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.announcements.toggle-active', $announcement) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;color:{{ $announcement->is_active ? 'var(--sa-success)' : 'var(--sa-text-muted)' }};" title="{{ $announcement->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="bi {{ $announcement->is_active ? 'bi-eye' : 'bi-eye-slash' }}"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.announcements.edit', $announcement) }}" class="sa-btn sa-btn-primary sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Delete this announcement?')">
                                        @csrf @method('DELETE')
                                        <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.6875rem;padding:0.25rem 0.5rem;min-height:auto;color:var(--sa-danger);" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-megaphone text-muted" style="font-size:2rem;"></i>
                                <p class="text-muted mb-0 mt-2">No announcements yet</p>
                                <a href="{{ route('admin.announcements.create') }}" class="sa-btn sa-btn-red sa-btn-sm mt-2">Create First Announcement</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 d-flex justify-content-center sa-pagination">
            {{ $announcements->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>

</div>
@endsection

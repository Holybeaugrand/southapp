@extends('layouts.admin')
@section('title', 'Badge Requests')

@push('styles')
<style>
    .adm-req-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    .adm-req-header h1 { margin: 0; font-size: clamp(1.25rem, 2vw, 1.75rem); }
    .adm-req-count {
        background: var(--sa-danger);
        color: #fff;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.125rem 0.5rem;
        border-radius: 20px;
        vertical-align: middle;
    }
    .adm-req-card {
        background: var(--sa-card);
        border: 1px solid var(--sa-border-light);
        border-radius: var(--sa-radius-lg);
        padding: 1rem;
        margin-bottom: 0.75rem;
    }
    .adm-req-top {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .adm-req-user {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex: 1;
        min-width: 200px;
    }
    .adm-req-user img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    .adm-req-user-info strong { font-size: 0.875rem; display: block; }
    .adm-req-user-info small { font-size: 0.75rem; color: var(--sa-text-muted); }
    .adm-req-badge {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex: 1;
        min-width: 180px;
    }
    .adm-req-badge-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .adm-req-badge-info strong { font-size: 0.8125rem; display: block; }
    .adm-req-badge-info small { font-size: 0.6875rem; color: var(--sa-text-muted); }
    .adm-req-note {
        font-size: 0.8125rem;
        color: var(--sa-text-secondary);
        background: var(--sa-bg);
        border-radius: var(--sa-radius);
        padding: 0.625rem 0.75rem;
        margin-top: 0.75rem;
        border-left: 3px solid var(--sa-border);
    }
    .adm-req-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid var(--sa-border-light);
    }
    .adm-req-actions .sa-input { font-size: 0.75rem; }
    @media (max-width: 767px) {
        .adm-req-actions { flex-direction: column; }
        .adm-req-actions .sa-btn { width: 100%; justify-content: center; }
    }
</style>
@endpush

@section('content')
<div class="adm-req-header">
    <div>
        <h1>
            <i class="bi bi-hourglass-split" style="color:var(--sa-red);"></i> Badge Requests
            @if($pendingCount > 0)
                <span class="adm-req-count">{{ $pendingCount }}</span>
            @endif
        </h1>
        <p class="mb-0" style="font-size:0.8125rem;color:var(--sa-text-muted);">Review and approve user badge requests</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.badges.users') }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-people"></i> Assign Badges</a>
        <a href="{{ route('admin.badges.index') }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-award"></i> Badge Types</a>
    </div>
</div>

{{-- Search --}}
<form action="{{ route('admin.badges.requests') }}" method="GET" class="d-flex gap-2 mb-3">
    <input type="text" name="q" class="sa-input" placeholder="Search users..." value="{{ request('q') }}" style="max-width:320px;">
    <button class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-search"></i></button>
</form>

@if($users->count())
    @foreach($users as $user)
        @foreach($user->badges as $badge)
            <div class="adm-req-card">
                <div class="adm-req-top">
                    {{-- User --}}
                    <div class="adm-req-user">
                        <img src="{{ $user->avatar_url }}" alt="">
                        <div class="adm-req-user-info">
                            <strong>{{ $user->name }}</strong>
                            <small>{{ $user->email }}</small>
                        </div>
                    </div>

                    {{-- Badge --}}
                    <div class="adm-req-badge">
                        <div class="adm-req-badge-icon" style="background:{{ $badge->bg_color }};color:{{ $badge->color }};">
                            <i class="bi {{ $badge->icon }}"></i>
                        </div>
                        <div class="adm-req-badge-info">
                            <strong>{{ $badge->name }}</strong>
                            <small>Requested {{ $badge->pivot->requested_at ? \Carbon\Carbon::parse($badge->pivot->requested_at)->diffForHumans() : 'recently' }}</small>
                        </div>
                    </div>
                </div>

                {{-- User's note --}}
                @if($badge->pivot->request_note)
                    <div class="adm-req-note">
                        <i class="bi bi-chat-left-quote"></i> {{ $badge->pivot->request_note }}
                    </div>
                @endif

                {{-- Actions --}}
                <div class="adm-req-actions">
                    <form action="{{ route('admin.badges.approve-request', [$user, $badge]) }}" method="POST" class="d-flex gap-2 flex-grow-1">
                        @csrf @method('PATCH')
                        <input type="text" name="admin_note" class="sa-input flex-grow-1" placeholder="Admin note (optional)">
                        <button class="sa-btn sa-btn-success sa-btn-sm" style="white-space:nowrap;">
                            <i class="bi bi-check-lg"></i> Approve
                        </button>
                    </form>
                    <form action="{{ route('admin.badges.reject-request', [$user, $badge]) }}" method="POST" class="d-flex gap-2 flex-grow-1" onsubmit="return confirm('Reject this badge request?');">
                        @csrf @method('PATCH')
                        <input type="text" name="revoke_reason" class="sa-input flex-grow-1" placeholder="Rejection reason (optional)">
                        <button class="sa-btn sa-btn-outline sa-btn-sm" style="white-space:nowrap;color:var(--sa-danger);border-color:var(--sa-danger);">
                            <i class="bi bi-x-lg"></i> Reject
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    @endforeach

    <div class="d-flex justify-content-center sa-pagination">
        {{ $users->links('vendor.pagination.bootstrap-5') }}
    </div>
@else
    <div class="sa-empty">
        <i class="bi bi-check-circle" style="font-size:2.5rem;color:var(--sa-text-muted);"></i>
        <h3>No pending requests</h3>
        <p style="color:var(--sa-text-muted);">All badge requests have been processed.</p>
    </div>
@endif
@endsection

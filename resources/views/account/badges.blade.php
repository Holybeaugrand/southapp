@extends('layouts.app')
@section('title', 'My Badges')

@push('styles')
<style>
    .bdg-page { max-width: 640px; margin: 0 auto; }
    .bdg-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }
    .bdg-header h1 { margin: 0; font-size: clamp(1.25rem, 2.5vw, 1.5rem); }
    .bdg-section { margin-bottom: 1.5rem; }
    .bdg-section-title {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--sa-text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 0.75rem;
    }
    .bdg-card {
        background: var(--sa-card);
        border: 1px solid var(--sa-border-light);
        border-radius: var(--sa-radius-lg);
        padding: 1rem;
        margin-bottom: 0.75rem;
    }
    .bdg-card-top {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .bdg-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
        flex-shrink: 0;
    }
    .bdg-info { flex: 1; min-width: 0; }
    .bdg-info strong { font-size: 0.875rem; display: block; line-height: 1.3; }
    .bdg-info small { font-size: 0.75rem; color: var(--sa-text-muted); }
    .bdg-status { flex-shrink: 0; }
    .bdg-note {
        font-size: 0.75rem;
        color: var(--sa-text-secondary);
        margin-top: 0.5rem;
        padding-top: 0.5rem;
        border-top: 1px solid var(--sa-border-light);
    }
    .bdg-request-form {
        background: var(--sa-card);
        border: 1px solid var(--sa-border-light);
        border-radius: var(--sa-radius-lg);
        padding: 1rem;
    }
    .bdg-request-form select,
    .bdg-request-form textarea { width: 100%; margin-bottom: 0.75rem; }
    .bdg-available {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 0;
        border-bottom: 1px solid var(--sa-border-light);
    }
    .bdg-available:last-child { border-bottom: none; }
    .bdg-available-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        flex-shrink: 0;
    }
    .bdg-available-info { flex: 1; min-width: 0; }
    .bdg-available-info strong { font-size: 0.8125rem; }
    .bdg-available-info small { display: block; font-size: 0.6875rem; color: var(--sa-text-muted); }
    .bdg-empty {
        text-align: center;
        padding: 2rem 1rem;
        color: var(--sa-text-muted);
    }
    .bdg-empty i { font-size: 2rem; display: block; margin-bottom: 0.5rem; }
</style>
@endpush

@section('content')
<div class="sa-page py-3 bdg-page">
    <div class="bdg-header">
        <a href="{{ route('account.dashboard') }}" class="sa-btn sa-btn-ghost sa-btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h1><i class="bi bi-award" style="color:var(--sa-red);"></i> My Badges</h1>
    </div>

    {{-- Active Badges --}}
    @php
        $activeBadges = $user->badges->where('pivot.status', 'active');
        $pendingBadges = $user->badges->where('pivot.status', 'pending');
        $revokedBadges = $user->badges->where('pivot.status', 'revoked');
        $userBadgeIds = $user->badges->pluck('id')->toArray();
    @endphp

    @if($activeBadges->count())
        <div class="bdg-section">
            <div class="bdg-section-title"><i class="bi bi-check-circle"></i> Active Badges</div>
            @foreach($activeBadges as $badge)
                <div class="bdg-card">
                    <div class="bdg-card-top">
                        <div class="bdg-icon" style="background:{{ $badge->bg_color }};color:{{ $badge->color }};">
                            <i class="bi {{ $badge->icon }}"></i>
                        </div>
                        <div class="bdg-info">
                            <strong>{{ $badge->name }}</strong>
                            <small>
                                Granted {{ $badge->pivot->granted_at ? \Carbon\Carbon::parse($badge->pivot->granted_at)->diffForHumans() : '' }}
                                @if($badge->pivot->expires_at)
                                    · Expires {{ \Carbon\Carbon::parse($badge->pivot->expires_at)->format('M d, Y') }}
                                @endif
                            </small>
                        </div>
                        <div class="bdg-status">
                            <span class="sa-badge sa-badge-success">Active</span>
                        </div>
                    </div>
                    @if($badge->pivot->admin_note)
                        <div class="bdg-note"><i class="bi bi-chat-left-text"></i> {{ $badge->pivot->admin_note }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- Pending Requests --}}
    @if($pendingBadges->count())
        <div class="bdg-section">
            <div class="bdg-section-title"><i class="bi bi-hourglass-split"></i> Pending Requests</div>
            @foreach($pendingBadges as $badge)
                <div class="bdg-card" style="border-left:3px solid #F5A623;">
                    <div class="bdg-card-top">
                        <div class="bdg-icon" style="background:{{ $badge->bg_color }};color:{{ $badge->color }};">
                            <i class="bi {{ $badge->icon }}"></i>
                        </div>
                        <div class="bdg-info">
                            <strong>{{ $badge->name }}</strong>
                            <small>Requested {{ $badge->pivot->requested_at ? \Carbon\Carbon::parse($badge->pivot->requested_at)->diffForHumans() : '' }}</small>
                        </div>
                        <div class="bdg-status">
                            <span class="sa-badge sa-badge-warning">Pending</span>
                        </div>
                    </div>
                    @if($badge->pivot->request_note)
                        <div class="bdg-note"><i class="bi bi-chat-left-text"></i> {{ $badge->pivot->request_note }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- Request a Badge --}}
    @php
        $availableBadges = $badgeTypes->filter(fn ($bt) => !in_array($bt->id, $userBadgeIds) || $revokedBadges->contains('id', $bt->id));
        $requestableBadges = $badgeTypes->filter(fn ($bt) => !$activeBadges->contains('id', $bt->id) && !$pendingBadges->contains('id', $bt->id));
    @endphp

    <div class="bdg-section">
        <div class="bdg-section-title"><i class="bi bi-plus-circle"></i> Request a Badge</div>

        @if($requestableBadges->count())
            <div class="bdg-request-form">
                <form action="{{ route('account.badges.request') }}" method="POST">
                    @csrf
                    <label style="font-size:0.75rem;font-weight:600;color:var(--sa-text-secondary);margin-bottom:0.25rem;display:block;">Select Badge</label>
                    <select name="badge_type_id" class="sa-input" required>
                        <option value="">Choose a badge to request...</option>
                        @foreach($requestableBadges as $bt)
                            <option value="{{ $bt->id }}">{{ $bt->name }} — {{ $bt->description ?? $bt->label }}</option>
                        @endforeach
                    </select>

                    <label style="font-size:0.75rem;font-weight:600;color:var(--sa-text-secondary);margin-bottom:0.25rem;display:block;">Why do you deserve this badge? (optional)</label>
                    <textarea name="request_note" class="sa-input" rows="3" maxlength="1000" placeholder="Tell us why you should receive this badge..."></textarea>

                    <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">
                        <i class="bi bi-send"></i> Submit Request
                    </button>
                </form>
            </div>

            {{-- Available badges list --}}
            <div class="bdg-card" style="margin-top:0.75rem;">
                <div style="font-size:0.8125rem;font-weight:700;margin-bottom:0.5rem;">Available Badges</div>
                @foreach($badgeTypes as $bt)
                    @php
                        $isActive = $activeBadges->contains('id', $bt->id);
                        $isPending = $pendingBadges->contains('id', $bt->id);
                    @endphp
                    <div class="bdg-available" style="{{ $isActive || $isPending ? 'opacity:0.5;' : '' }}">
                        <div class="bdg-available-icon" style="background:{{ $bt->bg_color }};color:{{ $bt->color }};">
                            <i class="bi {{ $bt->icon }}"></i>
                        </div>
                        <div class="bdg-available-info">
                            <strong>{{ $bt->name }}</strong>
                            <small>{{ $bt->description ?? $bt->label }}</small>
                        </div>
                        @if($isActive)
                            <span class="sa-badge sa-badge-success" style="font-size:0.625rem;">Owned</span>
                        @elseif($isPending)
                            <span class="sa-badge sa-badge-warning" style="font-size:0.625rem;">Pending</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="bdg-empty">
                <i class="bi bi-check-circle"></i>
                <p style="font-size:0.875rem;">You've requested or own all available badges!</p>
            </div>
        @endif
    </div>

    {{-- Previously Denied --}}
    @if($revokedBadges->count())
        <div class="bdg-section">
            <div class="bdg-section-title" style="color:var(--sa-danger);"><i class="bi bi-x-circle"></i> Denied / Revoked</div>
            @foreach($revokedBadges as $badge)
                <div class="bdg-card" style="opacity:0.6;">
                    <div class="bdg-card-top">
                        <div class="bdg-icon" style="background:var(--sa-border-light);color:var(--sa-text-muted);">
                            <i class="bi {{ $badge->icon }}"></i>
                        </div>
                        <div class="bdg-info">
                            <strong>{{ $badge->name }}</strong>
                            <small>
                                @if($badge->pivot->revoke_reason)
                                    Reason: {{ $badge->pivot->revoke_reason }}
                                @else
                                    Revoked {{ $badge->pivot->revoked_at ? \Carbon\Carbon::parse($badge->pivot->revoked_at)->diffForHumans() : '' }}
                                @endif
                            </small>
                        </div>
                        <div class="bdg-status">
                            <span class="sa-badge sa-badge-danger" style="font-size:0.625rem;">Denied</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

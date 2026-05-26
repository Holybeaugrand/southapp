@extends('layouts.admin')
@section('title', 'Edit User — ' . $user->name)

@push('styles')
<style>
    .adm-usr-layout {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    @media (min-width: 768px) {
        .adm-usr-layout { grid-template-columns: 1fr 1fr; }
    }
    .adm-usr-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }
    .adm-usr-header h1 {
        margin: 0;
        font-size: clamp(1.25rem, 2vw, 1.75rem);
        flex: 1;
    }
    .adm-usr-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
    }
    .adm-usr-card {
        background: var(--sa-card);
        border: 1px solid var(--sa-border-light);
        border-radius: var(--sa-radius-lg);
        padding: 1.25rem;
    }
    .adm-usr-card h2 {
        font-size: 1rem;
        font-weight: 700;
        margin: 0 0 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .adm-usr-field {
        margin-bottom: 1rem;
    }
    .adm-usr-field label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--sa-text-secondary);
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .adm-usr-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    @media (max-width: 480px) {
        .adm-usr-row { grid-template-columns: 1fr; }
    }
    .adm-usr-toggle {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .adm-badge-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .adm-badge-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.625rem 0.75rem;
        background: var(--sa-bg);
        border-radius: var(--sa-radius);
        border: 1px solid var(--sa-border-light);
    }
    .adm-badge-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .adm-badge-info { flex: 1; min-width: 0; }
    .adm-badge-info strong { font-size: 0.8125rem; }
    .adm-badge-info small { display: block; font-size: 0.6875rem; color: var(--sa-text-muted); }
    .adm-badge-actions { flex-shrink: 0; }
    .adm-grant-form {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid var(--sa-border-light);
        margin-top: 0.5rem;
    }
    .adm-grant-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.5rem;
    }
    @media (min-width: 480px) {
        .adm-grant-row { grid-template-columns: 1fr 1fr; }
    }
    .adm-usr-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem 1rem;
        font-size: 0.75rem;
        color: var(--sa-text-secondary);
        padding-top: 0.75rem;
        border-top: 1px solid var(--sa-border-light);
        margin-top: 0.5rem;
    }
    .adm-usr-meta dt { font-weight: 600; color: var(--sa-text-secondary); }
    .adm-usr-meta dd { margin: 0; color: var(--sa-text); }
</style>
@endpush

@section('content')
<div class="adm-usr-header">
    <a href="{{ route('admin.users.index') }}" class="sa-btn sa-btn-ghost sa-btn-sm"><i class="bi bi-arrow-left"></i></a>
    <img src="{{ $user->avatar_url }}" class="adm-usr-avatar" alt="">
    <h1>{{ $user->name }}</h1>
    <span class="sa-badge {{ $user->is_active ? 'sa-badge-success' : 'sa-badge-danger' }}">{{ $user->is_active ? 'Active' : 'Disabled' }}</span>
    <span class="sa-badge {{ $user->role === 'admin' ? 'sa-badge-red' : 'sa-badge-muted' }}">{{ ucfirst($user->role) }}</span>
</div>

<div class="adm-usr-layout">
    {{-- Left column: User Details --}}
    <div>
        <div class="adm-usr-card">
            <h2><i class="bi bi-person" style="color:var(--sa-red);"></i> User Details</h2>

            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf @method('PUT')

                <div class="adm-usr-field">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="sa-input" required>
                    @error('name') <div class="text-danger" style="font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</div> @enderror
                </div>

                <div class="adm-usr-row">
                    <div class="adm-usr-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="sa-input" required>
                        @error('email') <div class="text-danger" style="font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</div> @enderror
                    </div>
                    <div class="adm-usr-field">
                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="sa-input" placeholder="Optional">
                        @error('phone') <div class="text-danger" style="font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="adm-usr-row">
                    <div class="adm-usr-field">
                        <label for="role">Role</label>
                        <select id="role" name="role" class="sa-input">
                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                    <div class="adm-usr-field">
                        <label>&nbsp;</label>
                        <div class="adm-usr-toggle" style="min-height:40px;align-items:center;">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" id="is_active" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--sa-red);">
                            <label for="is_active" style="font-size:0.8125rem;font-weight:500;text-transform:none;letter-spacing:0;color:var(--sa-text);margin:0;">Account Active</label>
                        </div>
                    </div>
                </div>

                <div class="adm-usr-row">
                    <div class="adm-usr-field">
                        <label for="password">New Password</label>
                        <input type="password" id="password" name="password" class="sa-input" placeholder="Leave blank to keep current">
                        @error('password') <div class="text-danger" style="font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</div> @enderror
                    </div>
                    <div class="adm-usr-field">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="sa-input" placeholder="Confirm new password">
                    </div>
                </div>

                <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm" style="margin-top:0.5rem;">
                    <i class="bi bi-check-lg"></i> Save Changes
                </button>
            </form>

            <dl class="adm-usr-meta">
                <dt>Joined</dt>
                <dd>{{ $user->created_at->format('M d, Y') }}</dd>
                <dt>Email Verified</dt>
                <dd>{{ $user->email_verified_at ? $user->email_verified_at->format('M d, Y') : 'Not verified' }}</dd>
                <dt>Listings</dt>
                <dd>{{ $user->listings()->count() }}</dd>
                <dt>Businesses</dt>
                <dd>{{ $user->businesses()->count() }}</dd>
            </dl>
        </div>
    </div>

    {{-- Right column: Badges --}}
    <div>
        <div class="adm-usr-card">
            <h2><i class="bi bi-award" style="color:var(--sa-red);"></i> Verification Badges</h2>

            {{-- Active Badges --}}
            @php
                $activeBadges = $user->badges->where('pivot.status', 'active');
            @endphp

            @if($activeBadges->count())
                <div class="adm-badge-list">
                    @foreach($activeBadges as $badge)
                        <div class="adm-badge-item">
                            <div class="adm-badge-icon" style="background:{{ $badge->bg_color }};color:{{ $badge->color }};">
                                <i class="bi {{ $badge->icon }}"></i>
                            </div>
                            <div class="adm-badge-info">
                                <strong>{{ $badge->name }}</strong>
                                <small>
                                    Granted {{ $badge->pivot->granted_at ? \Carbon\Carbon::parse($badge->pivot->granted_at)->diffForHumans() : '—' }}
                                    @if($badge->pivot->expires_at)
                                        · Expires {{ \Carbon\Carbon::parse($badge->pivot->expires_at)->format('M d, Y') }}
                                    @endif
                                </small>
                                @if($badge->pivot->admin_note)
                                    <small style="color:var(--sa-text-secondary);"><i class="bi bi-chat-left-text"></i> {{ $badge->pivot->admin_note }}</small>
                                @endif
                            </div>
                            <div class="adm-badge-actions">
                                <form action="{{ route('admin.users.revoke-badge', [$user, $badge]) }}" method="POST" onsubmit="return confirm('Revoke this badge?');">
                                    @csrf @method('DELETE')
                                    <button class="sa-btn sa-btn-ghost sa-btn-xs" style="color:var(--sa-danger);" title="Revoke">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="font-size:0.8125rem;color:var(--sa-text-muted);margin-bottom:0.75rem;">No active badges assigned.</p>
            @endif

            {{-- Grant New Badge --}}
            @if($badgeTypes->count())
                <div class="adm-grant-form">
                    <h3 style="font-size:0.8125rem;font-weight:700;margin:0;">Grant a Badge</h3>
                    <form action="{{ route('admin.users.grant-badge', $user) }}" method="POST">
                        @csrf
                        <div class="adm-grant-row" style="margin-bottom:0.5rem;">
                            <div>
                                <select name="badge_type_id" class="sa-input" required style="font-size:0.8125rem;">
                                    <option value="">Select badge...</option>
                                    @foreach($badgeTypes as $bt)
                                        <option value="{{ $bt->id }}">{{ $bt->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <input type="date" name="expires_at" class="sa-input" placeholder="Expiry (optional)" style="font-size:0.8125rem;" title="Expiry date (optional)">
                            </div>
                        </div>
                        <div style="margin-bottom:0.5rem;">
                            <input type="text" name="admin_note" class="sa-input" placeholder="Admin note (optional)" style="font-size:0.8125rem;" maxlength="500">
                        </div>
                        <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">
                            <i class="bi bi-plus-lg"></i> Grant Badge
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Revoked Badges --}}
        @php
            $revokedBadges = $user->badges->where('pivot.status', 'revoked');
        @endphp
        @if($revokedBadges->count())
            <div class="adm-usr-card" style="margin-top:1rem;opacity:0.7;">
                <h2 style="font-size:0.875rem;"><i class="bi bi-x-circle" style="color:var(--sa-danger);"></i> Revoked Badges</h2>
                <div class="adm-badge-list">
                    @foreach($revokedBadges as $badge)
                        <div class="adm-badge-item" style="opacity:0.6;">
                            <div class="adm-badge-icon" style="background:var(--sa-border-light);color:var(--sa-text-muted);">
                                <i class="bi {{ $badge->icon }}"></i>
                            </div>
                            <div class="adm-badge-info">
                                <strong>{{ $badge->name }}</strong>
                                <small>
                                    Revoked {{ $badge->pivot->revoked_at ? \Carbon\Carbon::parse($badge->pivot->revoked_at)->diffForHumans() : '—' }}
                                    @if($badge->pivot->revoke_reason)
                                        · {{ $badge->pivot->revoke_reason }}
                                    @endif
                                </small>
                            </div>
                            <form action="{{ route('admin.users.grant-badge', $user) }}" method="POST">
                                @csrf
                                <input type="hidden" name="badge_type_id" value="{{ $badge->id }}">
                                <button class="sa-btn sa-btn-ghost sa-btn-xs" style="color:#28a745;" title="Re-grant">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Assign Badges')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h1 class="mb-0">Assign Badges</h1>
        <p class="text-secondary mb-0" style="font-size:0.8125rem;">Grant or revoke verification badges for users</p>
    </div>
    <a href="{{ route('admin.badges.index') }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-award"></i> Manage Badge Types</a>
</div>

<div class="sa-card sa-card-body mb-3">
    <form action="{{ route('admin.badges.users') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" class="sa-input" placeholder="Search users by name or email..." value="{{ request('q') }}" style="max-width:350px;">
        <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Search</button>
    </form>
</div>

@foreach($users as $user)
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex align-items-start gap-3 flex-wrap">
            {{-- User info --}}
            <div class="d-flex align-items-center gap-3 flex-grow-1" style="min-width:200px;">
                <img src="{{ $user->avatar_url }}" alt="" class="sa-seller-avatar" style="width:44px;height:44px;">
                <div class="min-w-0">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <strong style="font-size:0.9375rem;">{{ $user->name }}</strong>
                        <span class="sa-badge {{ $user->role === 'admin' ? 'sa-badge-red' : 'sa-badge-muted' }}" style="font-size:0.625rem;">{{ ucfirst($user->role) }}</span>
                    </div>
                    <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $user->email }} &middot; {{ $user->listings_count }} listings</div>
                </div>
            </div>

            {{-- Current badges --}}
            <div class="flex-grow-1" style="min-width:200px;">
                @if($user->activeBadges->isNotEmpty())
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        @foreach($user->activeBadges as $badge)
                            <span class="sa-user-badge" style="--badge-color:{{ $badge->color }};--badge-bg:{{ $badge->bg_color }};">
                                <i class="bi {{ $badge->icon }}"></i> {{ $badge->label }}
                            </span>
                        @endforeach
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($user->activeBadges as $badge)
                            <form action="{{ route('admin.badges.revoke', [$user, $badge]) }}" method="POST" class="d-inline" onsubmit="return confirm('Revoke {{ $badge->label }} from {{ $user->name }}?');">
                                @csrf @method('DELETE')
                                <button class="sa-btn sa-btn-ghost" style="font-size:0.6875rem;padding:0.2rem 0.5rem;color:var(--sa-danger);">
                                    <i class="bi bi-x-circle"></i> Revoke {{ $badge->label }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @else
                    <span style="font-size:0.8125rem;color:var(--sa-text-muted);">No badges</span>
                @endif
            </div>

            {{-- Grant badge --}}
            <div style="min-width:240px;">
                <form action="{{ route('admin.badges.grant', $user) }}" method="POST" class="d-flex flex-column gap-2">
                    @csrf
                    <select name="badge_type_id" class="sa-input" required style="font-size:0.8125rem;">
                        <option value="">Grant a badge...</option>
                        @foreach($badgeTypes as $bt)
                            @php $already = $user->activeBadges->contains('id', $bt->id); @endphp
                            <option value="{{ $bt->id }}" {{ $already ? 'disabled' : '' }}>
                                {{ $bt->name }} {{ $already ? '(active)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="d-flex gap-2">
                        <input type="text" name="admin_note" class="sa-input flex-grow-1" placeholder="Note (optional)" style="font-size:0.75rem;">
                        <button class="sa-btn sa-btn-primary sa-btn-sm" style="white-space:nowrap;"><i class="bi bi-award"></i> Grant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<div class="d-flex justify-content-center sa-pagination">
    {{ $users->links('vendor.pagination.bootstrap-5') }}
</div>
@endsection

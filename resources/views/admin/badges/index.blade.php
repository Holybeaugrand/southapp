@extends('layouts.admin')
@section('title', 'Badge Types')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <h1 class="mb-0">Badge Types</h1>
    <div class="d-flex gap-2">
        <form action="{{ route('admin.badges.seed') }}" method="POST">
            @csrf
            <button class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-magic"></i> Seed Defaults</button>
        </form>
        <a href="{{ route('admin.badges.create') }}" class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-plus-lg"></i> New Badge Type</a>
    </div>
</div>

@if($badgeTypes->isEmpty())
    <div class="sa-empty">
        <i class="bi bi-award"></i>
        <h3>No badge types yet</h3>
        <p>Create badge types or seed the defaults to get started.</p>
    </div>
@else
    <div class="row g-3">
        @foreach($badgeTypes as $bt)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="sa-card sa-card-body h-100">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="sa-badge-type-icon" style="background:{{ $bt->bg_color }};color:{{ $bt->color }};">
                            <i class="bi {{ $bt->icon }}"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h3 class="mb-0" style="font-size:1rem;">{{ $bt->name }}</h3>
                            <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                                <span class="sa-user-badge" style="--badge-color:{{ $bt->color }};--badge-bg:{{ $bt->bg_color }};">
                                    <i class="bi {{ $bt->icon }}"></i> {{ $bt->label }}
                                </span>
                                @unless($bt->is_active)
                                    <span class="sa-badge sa-badge-muted">Disabled</span>
                                @endunless
                            </div>
                        </div>
                    </div>

                    @if($bt->description)
                        <p class="text-secondary mb-3" style="font-size:0.8125rem;">{{ $bt->description }}</p>
                    @endif

                    <div class="d-flex gap-3 mb-3" style="font-size:0.75rem;color:var(--sa-text-secondary);">
                        <span><strong>{{ $bt->total_users }}</strong> active</span>
                        <span><strong>{{ $bt->pending_users }}</strong> pending</span>
                        <span>Priority: <strong>{{ $bt->priority }}</strong></span>
                    </div>

                    <div class="d-flex flex-wrap gap-1 mb-3" style="font-size:0.6875rem;">
                        <span class="sa-badge {{ $bt->show_on_profile ? 'sa-badge-success' : 'sa-badge-muted' }}">Profile</span>
                        <span class="sa-badge {{ $bt->show_on_listings ? 'sa-badge-success' : 'sa-badge-muted' }}">Listings</span>
                        <span class="sa-badge {{ $bt->show_on_card ? 'sa-badge-success' : 'sa-badge-muted' }}">Cards</span>
                        <span class="sa-badge {{ $bt->is_public ? 'sa-badge-success' : 'sa-badge-muted' }}">Public</span>
                        <span class="sa-badge {{ $bt->requires_approval ? 'sa-badge-warning' : 'sa-badge-muted' }}">Approval</span>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.badges.edit', $bt) }}" class="sa-btn sa-btn-outline sa-btn-sm flex-fill"><i class="bi bi-pencil"></i> Edit</a>
                        <form action="{{ route('admin.badges.toggle-active', $bt) }}" method="POST" class="flex-fill">
                            @csrf @method('PATCH')
                            <button class="sa-btn sa-btn-ghost sa-btn-sm sa-btn-block">{{ $bt->is_active ? 'Disable' : 'Enable' }}</button>
                        </form>
                        <form action="{{ route('admin.badges.destroy', $bt) }}" method="POST" onsubmit="return confirm('Delete this badge type?');">
                            @csrf @method('DELETE')
                            <button class="sa-btn sa-btn-ghost sa-btn-sm" style="color:var(--sa-danger);"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

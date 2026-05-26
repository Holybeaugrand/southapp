@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
<div class="sa-page py-3" data-notification-page="inbox">
    <div class="sa-card sa-card-body sa-notification-hero mb-3">
        <div class="d-flex align-items-start justify-content-between gap-3">
            <div>
                <span class="sa-badge sa-badge-red mb-2">Live inbox</span>
                <h1 class="mb-1">Notifications</h1>
                <p class="mb-0 text-secondary">
                    Stay on top of inquiries, listing updates, and system alerts with a native-style notification center.
                </p>
            </div>
            <a href="{{ route('account.notifications.preferences') }}" class="sa-btn sa-btn-outline sa-btn-sm">
                <i class="bi bi-sliders"></i> Preferences
            </a>
        </div>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="sa-kpi text-start">
                <div class="sa-kpi-value" data-notification-stat="unread">{{ $stats['unread_count'] }}</div>
                <div class="sa-kpi-label">Unread</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-kpi text-start">
                <div class="sa-kpi-value" data-notification-stat="archived">{{ $stats['archived_count'] }}</div>
                <div class="sa-kpi-label">Archived</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-kpi text-start">
                <div class="sa-kpi-value" data-notification-stat="today">{{ $stats['today_count'] }}</div>
                <div class="sa-kpi-label">Today</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-kpi text-start">
                <div class="sa-kpi-value" data-notification-stat="devices">{{ $stats['active_subscription_count'] }}</div>
                <div class="sa-kpi-label">Devices</div>
            </div>
        </div>
    </div>

    <div class="sa-card sa-card-body mb-3 sa-notification-permission-card">
        <div class="d-flex align-items-start justify-content-between gap-3 flex-column flex-md-row">
            <div>
                <h3 class="mb-1">Device alerts</h3>
                <p class="mb-0 text-secondary">
                    Enable push alerts, badge sync, and notification sounds on this browser.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="sa-btn sa-btn-primary sa-btn-sm" data-notification-request-permission>
                    <i class="bi bi-bell-fill"></i> Allow on this device
                </button>
                <button type="button" class="sa-btn sa-btn-outline sa-btn-sm" data-notification-test-sound>
                    <i class="bi bi-volume-up"></i> Test sound
                </button>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <span class="sa-badge sa-badge-muted" data-notification-permission-state>Checking browser support...</span>
            <span class="sa-badge sa-badge-muted" data-notification-subscription-state>
                {{ $stats['active_subscription_count'] }} active device(s)
            </span>
            <span class="sa-badge {{ $preferences->badge_enabled ? 'sa-badge-success' : 'sa-badge-muted' }}" data-notification-badge-state>
                {{ $preferences->badge_enabled ? 'Badge sync on' : 'Badge sync off' }}
            </span>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <form action="{{ route('account.notifications.read-all') }}" method="POST" class="d-inline" data-notification-action="bulk-read">
            @csrf
            @method('PATCH')
            <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">
                <i class="bi bi-check2-all"></i> Mark all read
            </button>
        </form>
        <form action="{{ route('account.notifications.clear') }}" method="POST" class="d-inline" data-notification-action="bulk-clear">
            @csrf
            @method('PATCH')
            <button type="submit" class="sa-btn sa-btn-ghost sa-btn-sm">
                <i class="bi bi-trash3"></i> Clear inbox
            </button>
        </form>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('account.notifications', ['state' => 'all']) }}" class="sa-chip {{ $state === 'all' ? 'active' : '' }}">
            All <span class="sa-chip-count">{{ $stats['total_count'] }}</span>
        </a>
        <a href="{{ route('account.notifications', ['state' => 'unread']) }}" class="sa-chip {{ $state === 'unread' ? 'active' : '' }}">
            Unread <span class="sa-chip-count">{{ $stats['unread_count'] }}</span>
        </a>
        <a href="{{ route('account.notifications', ['state' => 'archived']) }}" class="sa-chip {{ $state === 'archived' ? 'active' : '' }}">
            Archived <span class="sa-chip-count">{{ $stats['archived_count'] }}</span>
        </a>
    </div>

    @forelse($notifications as $notification)
        <article
            class="sa-notification-item sa-card mb-2 {{ $notification->is_read ? '' : 'is-unread' }} {{ $notification->is_archived ? 'is-archived' : '' }}"
            data-notification-card
            data-notification-id="{{ $notification->id }}"
            data-notification-state="{{ $notification->state_label }}"
        >
            <div class="sa-notification-item-body">
                <div class="sa-notification-item-icon sa-notification-tone-{{ $notification->tone }}">
                    <i class="bi {{ $notification->icon }}"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <h3 class="sa-notification-title mb-0">{{ $notification->title }}</h3>
                                <span class="sa-badge {{ $notification->is_archived ? 'sa-badge-muted' : ($notification->is_read ? 'sa-badge-success' : 'sa-badge-red') }}" data-notification-state-badge>
                                    {{ $notification->state_label }}
                                </span>
                            </div>
                            @if($notification->body)
                                <p class="sa-notification-body mb-0">{{ $notification->body }}</p>
                            @endif
                        </div>
                        <time class="sa-notification-time" datetime="{{ $notification->created_at?->toIso8601String() }}">
                            {{ $notification->created_at?->diffForHumans(short: true) }}
                        </time>
                    </div>

                    <div class="sa-notification-actions mt-3">
                        @if($notification->action_url)
                            <a
                                href="{{ $notification->action_url }}"
                                class="stretched-link sa-notification-open-link"
                                data-notification-open
                                data-read-url="{{ route('account.notifications.read', $notification) }}"
                                aria-label="Open notification"
                            ></a>
                        @endif

                        @if(! $notification->is_read)
                            <form action="{{ route('account.notifications.read', $notification) }}" method="POST" class="d-inline" data-notification-action="read">
                                @csrf
                                <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">
                                    <i class="bi bi-check2"></i> Mark read
                                </button>
                            </form>
                        @endif

                        @if($notification->is_archived)
                            <form action="{{ route('account.notifications.restore', $notification) }}" method="POST" class="d-inline" data-notification-action="restore">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">
                                    <i class="bi bi-arrow-counterclockwise"></i> Restore
                                </button>
                            </form>
                        @else
                            <form action="{{ route('account.notifications.archive', $notification) }}" method="POST" class="d-inline" data-notification-action="archive">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="sa-btn sa-btn-ghost sa-btn-sm">
                                    <i class="bi bi-archive"></i> Archive
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="sa-empty sa-card">
            <i class="bi bi-bell"></i>
            <h3>No notifications</h3>
            <p>When something needs your attention, it will appear here instantly.</p>
            <a href="{{ route('account.notifications.preferences') }}" class="sa-btn sa-btn-primary sa-btn-sm">
                Set up alerts
            </a>
        </div>
    @endforelse

    <div class="d-flex justify-content-center mt-3 sa-pagination">
        {{ $notifications->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>
@endsection

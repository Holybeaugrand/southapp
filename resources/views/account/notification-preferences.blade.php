@extends('layouts.app')
@section('title', 'Notification Preferences')

@section('content')
<div class="sa-page py-3" data-notification-page="preferences">
    <div class="sa-card sa-card-body sa-notification-hero mb-3">
        <div class="d-flex align-items-start justify-content-between gap-3 flex-column flex-md-row">
            <div>
                <span class="sa-badge sa-badge-red mb-2">Device control</span>
                <h1 class="mb-1">Notification Preferences</h1>
                <p class="mb-0 text-secondary">
                    Tune push alerts, sound, badge sync, quiet hours, and the device subscriptions tied to this account.
                </p>
            </div>
            <a href="{{ route('account.notifications') }}" class="sa-btn sa-btn-outline sa-btn-sm">
                <i class="bi bi-arrow-left"></i> Back to inbox
            </a>
        </div>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="sa-kpi text-start">
                <div class="sa-kpi-value">{{ $stats['active_subscription_count'] }}</div>
                <div class="sa-kpi-label">Active devices</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-kpi text-start">
                <div class="sa-kpi-value">{{ $stats['unread_count'] }}</div>
                <div class="sa-kpi-label">Unread alerts</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-kpi text-start">
                <div class="sa-kpi-value">{{ $stats['archived_count'] }}</div>
                <div class="sa-kpi-label">Archived</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-kpi text-start">
                <div class="sa-kpi-value">{{ $stats['today_count'] }}</div>
                <div class="sa-kpi-label">Today</div>
            </div>
        </div>
    </div>

    <form action="{{ route('account.notifications.preferences.update') }}" method="POST" class="mb-3">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="sa-card sa-card-body h-100">
                    <h3 class="mb-1">Delivery</h3>
                    <p class="text-secondary mb-3">Control how alerts reach this browser.</p>

                    <div class="sa-preference-row">
                        <div>
                            <strong>Push alerts</strong>
                            <p>Wake the browser or PWA when a new alert arrives.</p>
                        </div>
                        <label class="form-check form-switch sa-switch">
                            <input type="hidden" name="push_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="push_enabled" value="1" {{ $preferences->push_enabled ? 'checked' : '' }}>
                        </label>
                    </div>

                    <div class="sa-preference-row">
                        <div>
                            <strong>Notification sounds</strong>
                            <p>Play a short chime when the app is open and sound is allowed.</p>
                        </div>
                        <label class="form-check form-switch sa-switch">
                            <input type="hidden" name="sound_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="sound_enabled" value="1" {{ $preferences->sound_enabled ? 'checked' : '' }}>
                        </label>
                    </div>

                    <div class="sa-preference-row">
                        <div>
                            <strong>App badge sync</strong>
                            <p>Keep the unread count synced on supported app icons.</p>
                        </div>
                        <label class="form-check form-switch sa-switch">
                            <input type="hidden" name="badge_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="badge_enabled" value="1" {{ $preferences->badge_enabled ? 'checked' : '' }}>
                        </label>
                    </div>

                    <div class="sa-preference-row">
                        <div>
                            <strong>Preview text</strong>
                            <p>Show full notification content in push alerts.</p>
                        </div>
                        <label class="form-check form-switch sa-switch">
                            <input type="hidden" name="preview_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="preview_enabled" value="1" {{ $preferences->preview_enabled ? 'checked' : '' }}>
                        </label>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="button" class="sa-btn sa-btn-primary sa-btn-sm" data-notification-request-permission>
                            <i class="bi bi-bell-fill"></i> Allow on this device
                        </button>
                        <button type="button" class="sa-btn sa-btn-outline sa-btn-sm" data-notification-test-sound>
                            <i class="bi bi-volume-up"></i> Test sound
                        </button>
                        <button type="submit" class="sa-btn sa-btn-ghost sa-btn-sm">
                            <i class="bi bi-save"></i> Save preferences
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="sa-card sa-card-body h-100">
                    <h3 class="mb-1">Topics</h3>
                    <p class="text-secondary mb-3">Choose the kinds of alerts that can reach this device.</p>

                    <div class="sa-preference-row">
                        <div>
                            <strong>Inquiry alerts</strong>
                            <p>Messages from buyers and sellers.</p>
                        </div>
                        <label class="form-check form-switch sa-switch">
                            <input type="hidden" name="inquiry_alerts_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="inquiry_alerts_enabled" value="1" {{ $preferences->inquiry_alerts_enabled ? 'checked' : '' }}>
                        </label>
                    </div>

                    <div class="sa-preference-row">
                        <div>
                            <strong>Listing alerts</strong>
                            <p>Status changes, approvals, and promotion updates.</p>
                        </div>
                        <label class="form-check form-switch sa-switch">
                            <input type="hidden" name="listing_alerts_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="listing_alerts_enabled" value="1" {{ $preferences->listing_alerts_enabled ? 'checked' : '' }}>
                        </label>
                    </div>

                    <div class="sa-preference-row">
                        <div>
                            <strong>System alerts</strong>
                            <p>Important service, safety, and account notices.</p>
                        </div>
                        <label class="form-check form-switch sa-switch">
                            <input type="hidden" name="system_alerts_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="system_alerts_enabled" value="1" {{ $preferences->system_alerts_enabled ? 'checked' : '' }}>
                        </label>
                    </div>

                    <div class="sa-preference-row">
                        <div>
                            <strong>Marketing alerts</strong>
                            <p>Optional promotions and feature spotlights.</p>
                        </div>
                        <label class="form-check form-switch sa-switch">
                            <input type="hidden" name="marketing_alerts_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="marketing_alerts_enabled" value="1" {{ $preferences->marketing_alerts_enabled ? 'checked' : '' }}>
                        </label>
                    </div>

                    <div class="sa-divider"></div>

                    <div class="sa-preference-row align-items-start">
                        <div>
                            <strong>Quiet hours</strong>
                            <p>Pause push alerts on this device between selected times.</p>
                        </div>
                        <label class="form-check form-switch sa-switch">
                            <input type="hidden" name="quiet_hours_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="quiet_hours_enabled" value="1" {{ $preferences->quiet_hours_enabled ? 'checked' : '' }}>
                        </label>
                    </div>

                    <div class="row g-2 mt-1">
                        <div class="col-6">
                            <label class="sa-label">Starts at</label>
                            <input type="time" name="quiet_hours_start" class="sa-input" value="{{ $preferences->quiet_hours_start }}">
                        </div>
                        <div class="col-6">
                            <label class="sa-label">Ends at</label>
                            <input type="time" name="quiet_hours_end" class="sa-input" value="{{ $preferences->quiet_hours_end }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="sa-card sa-card-body mb-4">
        <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
            <div>
                <h3 class="mb-1">Active devices</h3>
                <p class="mb-0 text-secondary">Manage the browsers and PWAs that can receive push alerts.</p>
            </div>
            <span class="sa-badge {{ $stats['active_subscription_count'] > 0 ? 'sa-badge-success' : 'sa-badge-muted' }}">
                {{ $stats['active_subscription_count'] }} active
            </span>
        </div>

        @forelse($subscriptions as $subscription)
            <div class="sa-device-row {{ $subscription->is_active ? '' : 'is-muted' }}">
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <strong>{{ $subscription->deviceLabel() ?: 'Unknown device' }}</strong>
                        <span class="sa-badge {{ $subscription->is_active ? 'sa-badge-success' : 'sa-badge-muted' }}">
                            {{ $subscription->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <p class="mb-0 text-secondary">
                        {{ $subscription->endpoint }}
                    </p>
                    <small class="text-muted d-block mt-1">
                        Last synced: {{ $subscription->last_seen_at?->diffForHumans(short: true) ?? 'Never' }}
                        @if($subscription->last_error)
                            · Last error: {{ Str::limit($subscription->last_error, 60) }}
                        @endif
                    </small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <form action="{{ route('account.notifications.unsubscribe') }}" method="POST" class="d-inline" data-notification-action="unsubscribe">
                        @csrf
                        <input type="hidden" name="endpoint" value="{{ $subscription->endpoint }}">
                        <button type="submit" class="sa-btn sa-btn-ghost sa-btn-sm">
                            <i class="bi bi-x-circle"></i> Remove
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="sa-empty">
                <i class="bi bi-phone"></i>
                <h3>No devices connected</h3>
                <p>Allow notifications on a browser or install the PWA to connect a device.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

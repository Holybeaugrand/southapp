@extends('layouts.admin')
@section('title', 'Push Notifications')

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="sa-badge {{ $vapidConfigured ? 'sa-badge-success' : 'sa-badge-danger' }} mb-2">
                    {{ $vapidConfigured ? 'VAPID Configured' : 'VAPID Keys Missing' }}
                </div>
                <h1 class="mb-2">Push Notification Manager</h1>
                <p class="text-secondary mb-0" style="font-size:0.875rem;max-width:720px;">
                    Manage web push subscriptions, send broadcast notifications, monitor delivery status, and configure VAPID keys for secure push delivery.
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <form action="{{ route('admin.push.cleanup') }}" method="POST">
                    @csrf
                    <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm" onclick="return confirm('Delete expired and inactive subscriptions?')">
                        <i class="bi bi-trash"></i> Cleanup
                    </button>
                </form>
            </div>
        </div>

        @if(!$vapidConfigured)
            <div class="alert alert-warning mt-3 mb-0 d-flex align-items-start gap-3">
                <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                <div>
                    <strong>VAPID Keys Required</strong>
                    <p class="mb-2">VAPID (Voluntary Application Server Identification) keys are required for web push notifications. They authenticate your server with push services like Chrome, Firefox, and Safari.</p>
                    <a href="#vapid-section" class="sa-btn sa-btn-sm sa-btn-red">
                        <i class="bi bi-magic"></i> Generate Keys Below
                    </a>
                </div>
            </div>
        @endif
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="sa-card sa-card-body text-center">
                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--sa-text-muted);">Total Subscriptions</div>
                <div class="sa-kpi-value mb-0">{{ number_format($stats['total_subscriptions']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-card sa-card-body text-center">
                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--sa-text-muted);">Active</div>
                <div class="sa-kpi-value mb-0 text-success">{{ number_format($stats['active_subscriptions']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-card sa-card-body text-center">
                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--sa-text-muted);">Unique Users</div>
                <div class="sa-kpi-value mb-0">{{ number_format($stats['unique_users']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="sa-card sa-card-body text-center">
                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--sa-text-muted);">Today Active</div>
                <div class="sa-kpi-value mb-0">{{ number_format($stats['today_active']) }}</div>
            </div>
        </div>
    </div>

    {{-- Platform & Browser Breakdown --}}
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="sa-card sa-card-body">
                <h4 style="font-size:0.9375rem;margin-bottom:1rem;"><i class="bi bi-phone"></i> Platforms</h4>
                @forelse($platforms as $platform => $count)
                    <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--sa-border-light);">
                        <span style="font-size:0.875rem;">
                            <i class="bi {{ $platform === 'iOS' ? 'bi-apple' : ($platform === 'Android' ? 'bi-android2' : 'bi-laptop') }}"></i>
                            {{ $platform }}
                        </span>
                        <span class="badge bg-secondary">{{ $count }}</span>
                    </div>
                @empty
                    <p class="text-secondary mb-0" style="font-size:0.875rem;">No platform data available</p>
                @endforelse
            </div>
        </div>
        <div class="col-md-6">
            <div class="sa-card sa-card-body">
                <h4 style="font-size:0.9375rem;margin-bottom:1rem;"><i class="bi bi-browser-chrome"></i> Browsers</h4>
                @forelse($browsers as $browser => $count)
                    <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--sa-border-light);">
                        <span style="font-size:0.875rem;">
                            <i class="bi bi-globe"></i> {{ $browser }}
                        </span>
                        <span class="badge bg-secondary">{{ $count }}</span>
                    </div>
                @empty
                    <p class="text-secondary mb-0" style="font-size:0.875rem;">No browser data available</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Broadcast Form --}}
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex align-items-center gap-2 mb-3">
            <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--sa-red),#8F2323);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                <i class="bi bi-megaphone"></i>
            </div>
            <div>
                <h3 class="mb-0" style="font-size:1.0625rem;">Send Broadcast Notification</h3>
                <p class="mb-0 text-secondary" style="font-size:0.75rem;">Send push notifications to all active subscribers</p>
            </div>
        </div>

        <form action="{{ route('admin.push.broadcast') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="sa-label">Notification Title</label>
                    <input type="text" name="title" class="sa-input" placeholder="e.g., New Featured Listings" required maxlength="100">
                </div>
                <div class="col-md-6">
                    <label class="sa-label">Action URL</label>
                    <input type="url" name="action_url" class="sa-input" placeholder="https://...">
                </div>
                <div class="col-12">
                    <label class="sa-label">Message Body</label>
                    <textarea name="body" class="sa-input" rows="2" placeholder="Enter your notification message..." required maxlength="300"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="sa-label">Target Audience</label>
                    <select name="target" class="sa-input">
                        <option value="test">Test (Admin Only)</option>
                        <option value="active">Active Subscriptions Only</option>
                        <option value="all">All Subscriptions (Including Inactive)</option>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="sa-btn sa-btn-red w-100">
                        <i class="bi bi-send"></i> Send Broadcast
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Subscriptions List --}}
    <div class="sa-card sa-card-body">
        <h4 style="font-size:0.9375rem;margin-bottom:1rem;">
            <i class="bi bi-devices"></i> Active Subscriptions
            <span class="badge bg-secondary ms-2">{{ $subscriptions->total() }}</span>
        </h4>

        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:0.8125rem;">
                <thead style="background:var(--sa-bg);border-bottom:2px solid var(--sa-border);">
                    <tr>
                        <th style="padding:0.75rem;">User</th>
                        <th style="padding:0.75rem;">Device</th>
                        <th style="padding:0.75rem;">Platform / Browser</th>
                        <th style="padding:0.75rem;">Status</th>
                        <th style="padding:0.75rem;">Last Active</th>
                        <th style="padding:0.75rem;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $sub)
                        <tr>
                            <td style="padding:0.75rem;">
                                @if($sub->user)
                                    <strong>{{ $sub->user->name }}</strong>
                                    <br><small class="text-muted">{{ $sub->user->email }}</small>
                                @else
                                    <span class="text-muted">Unknown User</span>
                                @endif
                            </td>
                            <td style="padding:0.75rem;">
                                <div style="font-weight:500;">{{ $sub->deviceLabel() }}</div>
                                <small class="text-muted text-truncate d-block" style="max-width:200px;" title="{{ $sub->endpoint }}">
                                    {{ parse_url($sub->endpoint, PHP_URL_HOST) }}
                                </small>
                            </td>
                            <td style="padding:0.75rem;">
                                <span class="sa-badge sa-badge-muted">
                                    {{ $sub->platform ?? 'Unknown' }}
                                </span>
                                <br><small class="text-muted">{{ $sub->browser ?? 'Unknown' }}</small>
                            </td>
                            <td style="padding:0.75rem;">
                                @if($sub->is_active)
                                    <span class="sa-badge sa-badge-success">Active</span>
                                @else
                                    <span class="sa-badge sa-badge-muted">Inactive</span>
                                @endif
                                @if($sub->last_error)
                                    <br><small class="text-danger" title="{{ $sub->last_error }}">Error: {{ Str::limit($sub->last_error, 30) }}</small>
                                @endif
                            </td>
                            <td style="padding:0.75rem;">
                                <div>{{ $sub->last_seen_at?->diffForHumans() ?? 'Never' }}</div>
                                <small class="text-muted">Sent: {{ $sub->last_sent_at?->diffForHumans() ?? 'Never' }}</small>
                            </td>
                            <td style="padding:0.75rem;">
                                <div class="d-flex gap-1">
                                    <form action="{{ route('admin.push.test') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="subscription_id" value="{{ $sub->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Send Test">
                                            <i class="bi bi-bell"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.push.delete', $sub) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this subscription?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-bell-slash text-muted" style="font-size:2rem;"></i>
                                <p class="text-muted mb-0 mt-2">No push subscriptions found</p>
                                <small class="text-muted">Users will appear here after enabling push notifications on their devices</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $subscriptions->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>

    {{-- VAPID Configuration --}}
    <div id="vapid-section" class="sa-card sa-card-body mt-3">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h4 class="mb-0" style="font-size:0.9375rem;"><i class="bi bi-shield-lock"></i> VAPID Configuration</h4>
            <form action="{{ route('admin.push.regenerate-keys') }}" method="POST">
                @csrf
                <button type="submit" class="sa-btn sa-btn-sm sa-btn-outline" onclick="return confirm('This will generate new VAPID keys and deactivate all existing push subscriptions. Users will need to re-subscribe. Continue?')">
                    <i class="bi bi-key"></i> Generate New Keys
                </button>
            </form>
        </div>

        @php
            $vapidPublic = \App\Models\PwaSetting::get('push_vapid_public');
            $vapidPrivate = \App\Models\PwaSetting::get('push_vapid_private');
        @endphp

        @if($vapidPublic)
            <div class="mb-3">
                <label class="sa-label">Public Key <small class="text-muted">(Share this with the browser)</small></label>
                <div class="p-3 rounded" style="background:var(--sa-bg);font-family:monospace;font-size:0.75rem;word-break:break-all;border:1px solid var(--sa-border);">
                    {{ $vapidPublic }}
                </div>
            </div>
        @endif

        @if(!$vapidPublic || !$vapidPrivate)
            <div class="alert alert-warning d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                <div>
                    <strong>VAPID keys are not configured.</strong><br>
                    Push notifications require VAPID keys for secure delivery.
                    <form action="{{ route('admin.push.regenerate-keys') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="sa-btn sa-btn-sm sa-btn-red" onclick="return confirm('Generate VAPID keys now?')">
                            <i class="bi bi-magic"></i> Generate VAPID Keys Now
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-success d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                <div>
                    <strong>VAPID keys are configured.</strong> Web push notifications are ready to use.
                </div>
            </div>
        @endif
    </div>

</div>
@endsection

@extends('layouts.app')
@section('title', 'Settings')

@section('content')
<div class="sa-page py-3">
    @php
        $legalPages ??= collect();
        $donationSettings ??= \App\Models\DonationSetting::publicConfig();
    @endphp
    <h1 class="mb-3">Settings</h1>

    <div class="sa-card sa-card-body mb-3">
        <h3 class="mb-3">Verification & Security</h3>
        <div class="d-flex flex-column gap-3">
            <div class="d-flex align-items-center justify-content-between gap-3 p-3" style="border:1px solid var(--sa-border-light);border-radius:var(--sa-radius);background:var(--sa-bg);">
                <div>
                    <strong style="font-size:0.9375rem;">Email address</strong>
                    <div class="text-secondary" style="font-size:0.8125rem;">{{ auth()->user()->email }}</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="sa-badge {{ auth()->user()->email_verified_at ? 'sa-badge-success' : 'sa-badge-warning' }}">
                        {{ auth()->user()->email_verified_at ? 'Verified' : 'Unverified' }}
                    </span>
                    @if(! auth()->user()->email_verified_at)
                        <form action="{{ route('account.verification.email') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Send Code</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between gap-3 p-3" style="border:1px solid var(--sa-border-light);border-radius:var(--sa-radius);background:var(--sa-bg);">
                <div>
                    <strong style="font-size:0.9375rem;">Phone number</strong>
                    <div class="text-secondary" style="font-size:0.8125rem;">
                        {{ auth()->user()->phone ?: 'No phone number added' }}
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="sa-badge {{ auth()->user()->phone_verified_at ? 'sa-badge-success' : 'sa-badge-warning' }}">
                        {{ auth()->user()->phone_verified_at ? 'Verified' : 'Unverified' }}
                    </span>
                    @if(auth()->user()->phone)
                        <form action="{{ route('account.verification.phone') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">Send Code</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        <p class="mt-3 mb-0 text-secondary" style="font-size:0.8125rem;">
            OTP verification keeps high-risk actions safer, including password changes and contact updates.
        </p>
    </div>

    {{-- App Security (PIN + Biometric) --}}
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="mb-1">App Security</h3>
                <p class="text-secondary mb-0" style="font-size:0.8125rem;">
                    PIN and biometric lock — currently
                    <strong>{{ auth()->user()->hasPinEnabled() ? 'enabled' : 'disabled' }}</strong>
                </p>
            </div>
            <a href="{{ route('account.security') }}" class="sa-btn sa-btn-outline sa-btn-sm">
                <i class="bi bi-shield-lock"></i> Manage
            </a>
        </div>
    </div>

    <div class="sa-card sa-card-body mb-3">
        <h3 class="mb-3">Change Password</h3>
        <form action="{{ route('account.password.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="sa-form-group">
                <label class="sa-label">Current Password</label>
                <input type="password" name="current_password" class="sa-input" required>
                @error('current_password')<div class="sa-error">{{ $message }}</div>@enderror
            </div>
            <div class="sa-form-group">
                <label class="sa-label">New Password</label>
                <input type="password" name="password" class="sa-input" required>
                @error('password')<div class="sa-error">{{ $message }}</div>@enderror
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="sa-input" required>
            </div>
            <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Continue</button>
        </form>
    </div>

    <div class="sa-card sa-card-body mb-3">
        <h3 class="mb-2">Notifications</h3>
        <p style="font-size:0.8125rem;color:var(--sa-text-secondary);">
            Control push alerts, sound, badge sync, and device subscriptions.
        </p>
        <div class="d-flex flex-column gap-2 mt-3">
            <a href="{{ route('account.notifications') }}" class="sa-btn sa-btn-outline sa-btn-sm">
                <i class="bi bi-bell"></i> Open Notification Inbox
            </a>
            <a href="{{ route('account.notifications.preferences') }}" class="sa-btn sa-btn-primary sa-btn-sm">
                <i class="bi bi-sliders"></i> Notification Preferences
            </a>
        </div>
    </div>

    <div class="sa-card sa-card-body mb-4">
        <h3 class="mb-2">About SouthApp</h3>
        <p style="font-size:0.8125rem;color:var(--sa-text-secondary);">
            SouthApp is the trusted marketplace for the Congolese community in South Africa.
            Buy, sell, and connect with your community.
        </p>
        <div class="d-flex flex-column gap-2 mt-3">
            <a href="{{ route('help') }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-question-circle"></i> Help & Safety</a>
            <a href="{{ route('about') }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-info-circle"></i> About Us</a>
            <a href="{{ route('contact') }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-envelope"></i> Contact Us</a>
        </div>
    </div>

    {{-- Legal & Privacy Pages --}}
    @php
        $legalIcons = [
            'privacy' => 'bi-shield-lock-fill',
            'terms'   => 'bi-file-text-fill',
            'help'    => 'bi-question-circle-fill',
            'faq'     => 'bi-chat-left-text-fill',
        ];
    @endphp

    @if($legalPages->isNotEmpty())
    <div class="sa-card sa-card-body mb-4">
        <h3 class="mb-2"><i class="bi bi-shield-check" style="color:var(--sa-red);"></i> Legal & Privacy</h3>
        <p style="font-size:0.8125rem;color:var(--sa-text-secondary);">
            Read our policies and legal agreements that govern your use of SouthApp.
        </p>
        <div class="d-flex flex-column gap-2 mt-3">
            @foreach($legalPages as $lp)
                <a href="{{ route('page.show', $lp->slug) }}"
                   class="d-flex align-items-center gap-2 p-2"
                   style="border-radius:var(--sa-radius);border:1px solid var(--sa-border-light);text-decoration:none;color:var(--sa-text);transition:var(--sa-transition);"
                   onmouseover="this.style.background='var(--sa-red-light)';this.style.borderColor='var(--sa-red-border)';"
                   onmouseout="this.style.background='transparent';this.style.borderColor='var(--sa-border-light)';">
                    <i class="bi {{ $legalIcons[$lp->page_type] ?? 'bi-file-earmark' }}"
                       style="color:var(--sa-red);font-size:1rem;flex-shrink:0;"></i>
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:600;font-size:0.875rem;">{{ $lp->title }}</div>
                        @if($lp->excerpt)
                            <div style="font-size:0.75rem;color:var(--sa-text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $lp->excerpt }}
                            </div>
                        @endif
                    </div>
                    <i class="bi bi-chevron-right" style="color:var(--sa-text-muted);flex-shrink:0;font-size:0.75rem;"></i>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    @if($donationSettings['available'] ?? false)
        <div class="sa-card sa-card-body mb-4 sa-support-settings-card">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <span class="sa-badge sa-badge-red mb-2">Support Development</span>
                    <h3 class="mb-2">{{ $donationSettings['headline'] }}</h3>
                    <p class="mb-0" style="font-size:0.8125rem;color:var(--sa-text-secondary);max-width:620px;">
                        {{ $donationSettings['intro_text'] }}
                    </p>
                </div>
                <a href="{{ route('donations.show') }}" class="sa-btn sa-btn-primary sa-btn-sm">
                    <i class="bi bi-heart-fill"></i> {{ $donationSettings['button_label'] }}
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

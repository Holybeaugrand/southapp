@extends('layouts.admin')
@section('title', 'OTP / Verification')

@section('content')
<div class="container-fluid px-0">
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="sa-badge {{ $summary['enabled'] ? 'sa-badge-success' : 'sa-badge-muted' }} mb-2">
                    {{ $summary['enabled'] ? 'OTP enabled' : 'OTP disabled' }}
                </div>
                <h1 class="mb-2">OTP / Verification Settings</h1>
                <p class="text-secondary mb-0" style="font-size:0.875rem;max-width:720px;">
                    Tune the security experience for registration, login, password reset, and protected account actions.
                    These settings control code length, expiry, resend cooldowns, lockouts, and delivery channels.
                </p>
            </div>
            <form action="{{ route('admin.otp.reset') }}" method="POST" onsubmit="return confirm('Reset OTP settings to defaults?');">
                @csrf
                <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Defaults
                </button>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="sa-card sa-card-body">
                <div class="text-secondary" style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;">Today</div>
                <div class="sa-kpi-value mb-0">{{ $summary['total_today'] }}</div>
                <div class="text-secondary" style="font-size:0.8125rem;">Challenges issued</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="sa-card sa-card-body">
                <div class="text-secondary" style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;">Open</div>
                <div class="sa-kpi-value mb-0">{{ $summary['pending_open'] }}</div>
                <div class="text-secondary" style="font-size:0.8125rem;">Awaiting verification</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="sa-card sa-card-body">
                <div class="text-secondary" style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;">Verified</div>
                <div class="sa-kpi-value mb-0">{{ $summary['verified_today'] }}</div>
                <div class="text-secondary" style="font-size:0.8125rem;">Completed today</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="sa-card sa-card-body">
                <div class="text-secondary" style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;">Locked</div>
                <div class="sa-kpi-value mb-0">{{ $summary['locked_open'] }}</div>
                <div class="text-secondary" style="font-size:0.8125rem;">In cooldown / locked</div>
            </div>
        </div>
    </div>

    <div class="sa-card sa-card-body mb-3">
        <form action="{{ route('admin.otp.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="sa-label">OTP Enabled</label>
                    <select name="enabled" class="sa-input">
                        <option value="1" {{ old('enabled', $settings['enabled']) == '1' ? 'selected' : '' }}>Enabled</option>
                        <option value="0" {{ old('enabled', $settings['enabled']) == '0' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Code Length</label>
                    <input type="number" name="code_length" class="sa-input" min="4" max="8" value="{{ old('code_length', $settings['code_length']) }}">
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Expiry (minutes)</label>
                    <input type="number" name="expires_minutes" class="sa-input" min="1" max="120" value="{{ old('expires_minutes', $settings['expires_minutes']) }}">
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Resend Cooldown (seconds)</label>
                    <input type="number" name="resend_cooldown_seconds" class="sa-input" min="10" max="3600" value="{{ old('resend_cooldown_seconds', $settings['resend_cooldown_seconds']) }}">
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Max Attempts</label>
                    <input type="number" name="max_attempts" class="sa-input" min="1" max="20" value="{{ old('max_attempts', $settings['max_attempts']) }}">
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Max Resends</label>
                    <input type="number" name="max_resends" class="sa-input" min="0" max="20" value="{{ old('max_resends', $settings['max_resends']) }}">
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Lockout Duration (minutes)</label>
                    <input type="number" name="lockout_minutes" class="sa-input" min="1" max="240" value="{{ old('lockout_minutes', $settings['lockout_minutes']) }}">
                </div>
            </div>

            <div class="sa-divider"></div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="sa-label">Registration Channel</label>
                    <select name="registration_channel" class="sa-input">
                        @foreach(['auto' => 'Auto', 'email' => 'Email'] as $value => $label)
                            <option value="{{ $value }}" {{ old('registration_channel', $settings['registration_channel']) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Login Channel</label>
                    <select name="login_channel" class="sa-input">
                        @foreach(['auto' => 'Auto', 'email' => 'Email'] as $value => $label)
                            <option value="{{ $value }}" {{ old('login_channel', $settings['login_channel']) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Password Reset Channel</label>
                    <select name="password_reset_channel" class="sa-input">
                        @foreach(['auto' => 'Auto', 'email' => 'Email'] as $value => $label)
                            <option value="{{ $value }}" {{ old('password_reset_channel', $settings['password_reset_channel']) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Email Verification Channel</label>
                    <select name="email_verification_channel" class="sa-input">
                        @foreach(['auto' => 'Auto', 'email' => 'Email'] as $value => $label)
                            <option value="{{ $value }}" {{ old('email_verification_channel', $settings['email_verification_channel']) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Phone Verification Channel</label>
                    <select name="phone_verification_channel" class="sa-input">
                        @foreach(['auto' => 'Auto', 'email' => 'Email'] as $value => $label)
                            <option value="{{ $value }}" {{ old('phone_verification_channel', $settings['phone_verification_channel']) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="sa-label">Sensitive Action Channel</label>
                    <select name="sensitive_action_channel" class="sa-input">
                        @foreach(['auto' => 'Auto', 'email' => 'Email'] as $value => $label)
                            <option value="{{ $value }}" {{ old('sensitive_action_channel', $settings['sensitive_action_channel']) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="sa-divider"></div>

            {{-- Email delivery (only) --}}
            <div class="d-flex align-items-center gap-2 mb-2" style="font-size:0.875rem;font-weight:700;color:var(--sa-text);">
                <i class="bi bi-envelope-paper" style="color:var(--sa-red);"></i>
                Email Delivery
                <span class="sa-badge sa-badge-success" style="font-size:0.65rem;margin-left:0.25rem;">Active</span>
            </div>
            <p class="text-secondary mb-3" style="font-size:0.8125rem;">
                Verification codes are delivered by email only. SMS providers are disabled platform-wide.
            </p>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="sa-label">Email Sender Name</label>
                    <input type="text" name="email_sender_name" class="sa-input"
                           value="{{ old('email_sender_name', $settings['email_sender_name']) }}"
                           placeholder="SouthApp">
                </div>
                <div class="col-md-6">
                    <label class="sa-label">Email Subject Prefix</label>
                    <input type="text" name="email_subject_prefix" class="sa-input"
                           value="{{ old('email_subject_prefix', $settings['email_subject_prefix']) }}"
                           placeholder="Verification code">
                </div>
            </div>

            @if(config('mail.default') === 'log' && app()->environment('local','testing'))
            <div class="mt-3 p-3" style="border:1px solid #FCD34D;background:#FFFBEB;border-radius:var(--sa-radius);">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-info-circle-fill" style="color:#D97706;margin-top:2px;"></i>
                    <div style="font-size:0.8125rem;color:#7C2D12;">
                        <strong>Development mode:</strong> MAIL_MAILER is set to <code>log</code>, so OTP emails are written to
                        <code>storage/logs/laravel.log</code> instead of being sent. To see verification codes during testing,
                        tail that log file. For production, configure a real mailer (SMTP, Mailgun, Postmark, etc.) in <code>.env</code>.
                    </div>
                </div>
            </div>
            @endif

            <div class="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center mt-4">
                <p class="text-secondary mb-0" style="font-size:0.8125rem;">
                    Set channel to <code>Auto</code> to let the system pick. Email is the only active delivery method.
                </p>
                <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">
                    <i class="bi bi-save2"></i> Save OTP Settings
                </button>
            </div>
        </form>
    </div>

    <div class="sa-card sa-card-body">
        <h3 class="mb-3">Operational Notes</h3>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3" style="border:1px solid var(--sa-border-light);border-radius:var(--sa-radius);background:var(--sa-bg);">
                    <strong style="font-size:0.9375rem;">Brute-force protection</strong>
                    <p class="text-secondary mb-0 mt-2" style="font-size:0.8125rem;">Attempts are tracked per challenge and automatic lockouts kick in after the configured limit.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3" style="border:1px solid var(--sa-border-light);border-radius:var(--sa-radius);background:var(--sa-bg);">
                    <strong style="font-size:0.9375rem;">Resend cooldown</strong>
                    <p class="text-secondary mb-0 mt-2" style="font-size:0.8125rem;">The app enforces a cooldown on both the UI and backend before a new code can be issued.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3" style="border:1px solid var(--sa-border-light);border-radius:var(--sa-radius);background:var(--sa-bg);">
                    <strong style="font-size:0.9375rem;">Email delivery</strong>
                    <p class="text-secondary mb-0 mt-2" style="font-size:0.8125rem;">All verification codes are delivered by email via the configured Laravel mailer. SMS is intentionally disabled.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

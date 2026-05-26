@extends('layouts.app')
@section('body-class', 'no-bottom-pad')
@section('title', 'Reset Password')

@section('content')
<div class="sa-otp-page px-app">
    <div class="sa-otp-shell">
        <div class="sa-otp-card">
            <div class="sa-otp-inner">
                <div class="sa-otp-header">
                    <div class="sa-otp-kicker">
                        <i class="bi bi-key-fill"></i>
                        Secure step
                    </div>
                    <h1 class="sa-otp-title mb-0">Choose a new password</h1>
                    <p class="sa-otp-description">
                        Create a strong password for {{ $email ?? 'your account' }}.
                    </p>
                </div>

                @if($otpVerified ?? false)
                    <div class="sa-otp-status is-success mb-4">
                        <i class="bi bi-check-circle-fill"></i>
                        <div class="sa-otp-status-body">
                            <div class="sa-otp-status-title">Code verified</div>
                            <p class="sa-otp-status-text mb-0">You can now set a new password without leaving the app.</p>
                        </div>
                    </div>
                @elseif($token)
                    <div class="sa-otp-status is-warning mb-4">
                        <i class="bi bi-shield-lock-fill"></i>
                        <div class="sa-otp-status-body">
                            <div class="sa-otp-status-title">Legacy reset link</div>
                            <p class="sa-otp-status-text mb-0">This reset link will still work, but the OTP flow is the preferred secure path.</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    @if($token)
                        <input type="hidden" name="token" value="{{ $token }}">
                    @endif

                    @if($email)
                        <input type="hidden" name="email" value="{{ $email }}">
                    @else
                        <div class="sa-form-group">
                            <label class="sa-label">Email</label>
                            <input type="email" name="email" class="sa-input" value="{{ old('email') }}" placeholder="your@email.com">
                        </div>
                    @endif

                    <div class="sa-form-group">
                        <label class="sa-label">New Password</label>
                        <input type="password" name="password" class="sa-input" placeholder="Minimum 8 characters" required autofocus>
                    </div>

                    <div class="sa-form-group">
                        <label class="sa-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="sa-input" placeholder="Repeat password" required>
                    </div>

                    <button type="submit" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block">
                        Reset Password
                    </button>
                </form>

                <a href="{{ route('login') }}" class="sa-otp-fallback">
                    <i class="bi bi-arrow-left"></i> Back to login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

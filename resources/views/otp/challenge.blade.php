@extends('layouts.app')
@section('body-class', 'no-bottom-pad')
@section('title', 'Verify Code')

@section('content')
<div
    class="sa-otp-page px-app"
    data-otp-page
    data-otp-state="{{ $state }}"
    data-otp-resend-seconds="{{ $resendInSeconds }}"
    data-otp-success-seconds="3"
    data-otp-next-url="{{ $nextUrl ?? '' }}"
    data-otp-fallback-url="{{ $fallbackUrl }}"
>
    <div class="sa-otp-shell">
        <div class="sa-otp-card">
            <div class="sa-otp-inner">
                <div class="sa-otp-header">
                    <div class="sa-otp-logo">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    
                    <div class="sa-otp-kicker">
                        <i class="bi bi-check-circle-fill"></i>
                        Secure verification
                    </div>

                    @if($state === 'success')
                        <h1 class="sa-otp-title mb-0">Verification complete</h1>
                        <p class="sa-otp-description">{{ $message }}</p>
                    @else
                        <h1 class="sa-otp-title mb-0">{{ $flowLabel }}</h1>
                        <p class="sa-otp-description">
                            Enter the {{ $challenge?->code_length ?? 6 }}-digit code we sent via {{ $channelLabel }} to <strong>{{ $destinationMasked ?: 'your account' }}</strong>.
                        </p>
                    @endif
                </div>

                @if($state === 'success')
                    <div class="sa-otp-success">
                        <div class="sa-otp-success-icon">
                            <i class="bi bi-check2"></i>
                        </div>
                        <h2 class="mb-2">You’re verified</h2>
                        <p class="mb-4">{{ $message }}</p>
                        <a href="{{ $nextUrl }}" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block" data-otp-success-button>
                            Continue
                        </a>
                        <div class="sa-otp-fallback mt-3">
                            Redirecting in <span class="sa-otp-countdown" data-otp-success-countdown>3</span> seconds.
                        </div>
                    </div>
                @else
                    @php
                        $isDanger  = in_array($state, ['expired', 'locked', 'missing', 'verify_error']);
                        $isWarning = !$isDanger && $challenge && $challenge->delivery_status === 'failed';
                        $feedbackClass = $isDanger ? 'is-danger' : ($isWarning ? 'is-warning' : 'is-success');
                        $feedbackVisible = $message || $state !== 'form' || $isWarning;
                    @endphp
                    <div
                        class="sa-otp-status {{ $feedbackClass }}"
                        data-otp-feedback
                        {{ $feedbackVisible ? '' : 'hidden' }}
                    >
                        <i class="bi {{ $isDanger ? 'bi-exclamation-circle-fill' : ($isWarning ? 'bi-exclamation-triangle-fill' : 'bi-info-circle-fill') }}" data-otp-feedback-icon></i>
                        <div class="sa-otp-status-body">
                            <div class="sa-otp-status-title" data-otp-feedback-title>
                                @if($state === 'expired')
                                    Code expired
                                @elseif($state === 'locked')
                                    Too many attempts
                                @elseif($state === 'missing')
                                    Session expired
                                @elseif($state === 'verify_error')
                                    Verification failed
                                @elseif($isWarning)
                                    Delivery issue
                                @else
                                    Ready to verify
                                @endif
                            </div>
                            <p class="sa-otp-status-text mb-0" data-otp-feedback-text>
                                @if($state === 'expired')
                                    The code has expired. Request a new one to continue.
                                @elseif($state === 'locked')
                                    Too many incorrect attempts were made. Please request a fresh code.
                                @elseif($state === 'missing')
                                    Your verification session expired. Start the flow again.
                                @elseif($message)
                                    {{ $message }}
                                @elseif($isWarning)
                                    We could not deliver the code right now. You can retry or request a new one.
                                @else
                                    The code is ready. Enter it below to continue.
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($challenge)
                        <div class="sa-otp-meta">
                            <span class="sa-chip">
                                <i class="bi bi-clock-fill"></i>
                                <span class="sa-otp-countdown" data-otp-expiry-countdown="{{ $expiresInSeconds }}">{{ gmdate('i:s', $expiresInSeconds) }}</span>
                            </span>
                            <span class="sa-chip">
                                <i class="bi bi-shield-check"></i>
                                {{ $remainingAttempts }} left
                            </span>
                            @if($remainingResends > 0)
                                <span class="sa-chip">
                                    <i class="bi bi-arrow-clockwise"></i>
                                    {{ $remainingResends }} resends
                                </span>
                            @endif
                        </div>
                    @endif

                    @if(app()->environment('local', 'testing') && (session('demo_otp_admin') || session('demo_otp_user')))
                        <div class="sa-otp-status is-success">
                            <i class="bi bi-info-circle-fill"></i>
                            <div class="sa-otp-status-body">
                                <div class="sa-otp-status-title">Dev Mode</div>
                                <p class="sa-otp-status-text mb-0">
                                    Use demo codes: Admin <strong>111111</strong> / User <strong>222222</strong>
                                </p>
                            </div>
                        </div>
                    @endif

                    @if($challenge)
                        <form method="POST" action="{{ route('otp.verify') }}" data-otp-form>
                            @csrf
                            <input type="hidden" name="code" value="" data-otp-code-value>

                            <div class="sa-otp-code-grid" data-otp-code-grid>
                                @for($index = 0; $index < ($challenge->code_length ?? 6); $index++)
                                    <input
                                        type="text"
                                        class="sa-otp-digit"
                                        maxlength="1"
                                        inputmode="numeric"
                                        pattern="[0-9]*"
                                        autocomplete="one-time-code"
                                        aria-label="Verification digit {{ $index + 1 }}"
                                        data-otp-digit
                                    >
                                @endfor
                            </div>

                            <p class="sa-otp-note">
                                💡 Tip: Paste the full code into any box and we'll fill the rest automatically.
                            </p>

                            <div class="sa-otp-actions">
                                <button type="submit" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block">
                                    <i class="bi bi-shield-check"></i>
                                    Verify & Continue
                                </button>
                                <a href="{{ $fallbackUrl }}" class="sa-btn sa-btn-outline sa-btn-block">
                                    <i class="bi bi-arrow-left"></i>
                                    {{ $fallbackLabel }}
                                </a>
                            </div>
                        </form>

                        <div class="sa-otp-secondary" data-otp-resend-container>
                            <div class="sa-otp-resend-status">
                                <i class="bi bi-clock"></i>
                                <span data-otp-resend-timer>
                                    @if($resendInSeconds > 0)
                                        Resend available in {{ gmdate('i:s', $resendInSeconds) }}
                                    @else
                                        Ready to resend
                                    @endif
                                </span>
                            </div>

                            <form method="POST" action="{{ route('otp.resend') }}" class="d-inline" data-otp-resend-form>
                                @csrf
                                <button type="submit" class="sa-btn sa-btn-ghost sa-btn-sm" data-otp-resend-button {{ $canResend ? '' : 'disabled' }}>
                                    <i class="bi bi-arrow-clockwise"></i>
                                    Send new code
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="sa-otp-actions">
                            <a href="{{ $fallbackUrl }}" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block">
                                {{ $fallbackLabel }}
                            </a>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="/js/otp.js" defer></script>
@endpush

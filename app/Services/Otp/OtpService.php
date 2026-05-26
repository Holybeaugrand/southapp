<?php

namespace App\Services\Otp;

use App\Models\OtpChallenge;
use App\Models\OtpSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class OtpService
{
    public function __construct(
        private readonly OtpChannelResolver $resolver,
        private readonly OtpDeliveryManager $delivery,
    ) {
    }

    public function issue(User $user, string $purpose, array $context = []): array
    {
        $settings = OtpSetting::effective();
        $current = $this->currentChallenge(request());

        if ($current && ! $current->isConsumed()) {
            $current->markConsumed();
        }

        $channel     = $context['channel']     ?? $this->resolver->channelFor($purpose, $user, $context);
        $destination = $context['destination'] ?? $this->resolver->destinationFor($purpose, $user, $channel, $context);
        $codeLength  = max(4, min(8, (int) $settings['code_length']));

        // Generate the real code FIRST so we never persist a placeholder hash.
        $code      = $this->generateCode($codeLength);
        $challenge = $user->otpChallenges()->create([
            'purpose'             => $purpose,
            'channel'             => $channel,
            'destination'         => $destination,
            'code_hash'           => Hash::make($code),
            'code_length'         => $codeLength,
            'attempts'            => 0,
            'max_attempts'        => (int) $settings['max_attempts'],
            'resend_count'        => 0,
            'max_resends'         => (int) $settings['max_resends'],
            'expires_at'          => now()->addMinutes((int) $settings['expires_minutes']),
            'resend_available_at' => now()->addSeconds((int) $settings['resend_cooldown_seconds']),
            'delivery_status'     => 'pending',
            'metadata'            => $context['metadata'] ?? [],
            'ip_address'          => request()->ip(),
            'user_agent'          => request()->userAgent(),
        ]);

        $delivery = $this->delivery->send($challenge->fresh(), $code);

        $challenge->forceFill([
            'delivery_status' => $delivery['sent'] ? 'sent' : 'failed',
            'last_delivery_error' => $delivery['message'],
            'last_sent_at' => now(),
        ])->save();

        $this->rememberContext($challenge->fresh(), $context);

        return [
            'challenge' => $challenge->fresh(),
            'delivered' => (bool) $delivery['sent'],
            'delivery_message' => $delivery['message'],
        ];
    }

    public function currentChallenge(Request $request): ?OtpChallenge
    {
        $challengeId = $request->session()->get('otp.challenge_id');

        if (! $challengeId) {
            return null;
        }

        return OtpChallenge::query()->with('user')->find($challengeId);
    }

    public function pagePayload(Request $request): array
    {
        $challenge = $this->currentChallenge($request);
        $state = $request->session()->get('otp.state', 'form');
        $message = $request->session()->get('otp.message');
        $nextUrl = $request->session()->get('otp.next_url');
        $fallbackUrl = $request->session()->get('otp.fallback_url', route('login'));

        if (! $challenge && $state !== 'success') {
            $state = 'missing';
        }

        if ($challenge) {
            if ($challenge->isLocked()) {
                $state = 'locked';
            } elseif ($challenge->isExpired()) {
                $state = 'expired';
            }
        }

        $passwordResetReady = (bool) $request->session()->get('otp.password_reset_verified', false)
            && filled($request->session()->get('otp.password_reset_user_id'));

        return [
            'challenge' => $challenge,
            'state' => $state,
            'message' => $message,
            'nextUrl' => $nextUrl,
            'fallbackUrl' => $fallbackUrl,
            'passwordResetReady' => $passwordResetReady,
            'flowLabel' => $challenge?->purposeLabel() ?? Str::headline((string) $request->session()->get('otp.flow', 'Verification')),
            'channelLabel' => $challenge?->channelLabel() ?? Str::headline((string) $request->session()->get('otp.channel', 'Email')),
            'destinationMasked' => $challenge?->destinationMasked() ?? (string) $request->session()->get('otp.destination_masked', ''),
            'expiresInSeconds' => $challenge?->expiresInSeconds() ?? 0,
            'resendInSeconds' => $challenge?->resendInSeconds() ?? 0,
            'remainingAttempts' => $challenge?->remainingAttempts() ?? 0,
            'maxAttempts' => $challenge?->max_attempts ?? 0,
            'remainingResends' => $challenge?->remainingResends() ?? 0,
            'canResend' => $challenge ? $challenge->remainingResends() > 0 : false,
            'fallbackLabel' => $request->session()->get('otp.fallback_label', 'Go back'),
            'successState' => $state === 'success',
        ];
    }

    public function resendCurrent(Request $request): array
    {
        $challenge = $this->currentChallenge($request);

        if (! $challenge) {
            throw ValidationException::withMessages([
                'code' => 'Your verification session has expired. Please start again.',
            ]);
        }

        if ($challenge->isExpired()) {
            throw ValidationException::withMessages([
                'code' => 'This verification code has expired. Please request a new one.',
            ]);
        }

        if ($challenge->resendInSeconds() > 0) {
            throw ValidationException::withMessages([
                'code' => 'Please wait ' . $challenge->resendInSeconds() . ' seconds before requesting another code.',
            ]);
        }

        if ($challenge->remainingResends() <= 0) {
            throw ValidationException::withMessages([
                'code' => 'You have reached the resend limit for this code.',
            ]);
        }

        $settings = OtpSetting::effective();
        $codeLength = max(4, min(8, (int) $settings['code_length']));
        $code = $this->generateCode($codeLength);

        $challenge->forceFill([
            'code_hash' => Hash::make($code),
            'code_length' => $codeLength,
            'attempts' => 0,
            'resend_count' => (int) $challenge->resend_count + 1,
            'expires_at' => now()->addMinutes((int) $settings['expires_minutes']),
            'resend_available_at' => now()->addSeconds((int) $settings['resend_cooldown_seconds']),
            'locked_until' => null,
            'verified_at' => null,
            'consumed_at' => null,
            'delivery_status' => 'pending',
            'last_delivery_error' => null,
            'last_sent_at' => now(),
        ])->save();

        $delivery = $this->delivery->send($challenge->fresh(), $code);

        $challenge->forceFill([
            'delivery_status' => $delivery['sent'] ? 'sent' : 'failed',
            'last_delivery_error' => $delivery['message'],
        ])->save();

        $this->rememberContext($challenge->fresh());

        return [
            'challenge' => $challenge->fresh(),
            'delivered' => (bool) $delivery['sent'],
            'delivery_message' => $delivery['message'],
        ];
    }

    public function verifyCurrent(Request $request, string $code): OtpChallenge
    {
        $challenge = $this->currentChallenge($request);

        if (! $challenge) {
            throw ValidationException::withMessages([
                'code' => 'Your verification session has expired. Please start again.',
            ]);
        }

        if ($challenge->isConsumed()) {
            throw ValidationException::withMessages([
                'code' => 'This verification has already been completed.',
            ]);
        }

        if ($challenge->isExpired()) {
            throw ValidationException::withMessages([
                'code' => 'This verification code has expired. Please request a new one.',
            ]);
        }

        if ($challenge->isLocked()) {
            throw ValidationException::withMessages([
                'code' => 'Too many incorrect attempts. Please wait before trying again.',
            ]);
        }

        if (! $challenge->verifyCode($code)) {
            $challenge->noteAttempt();

            if ($challenge->remainingAttempts() <= 0) {
                $settings = OtpSetting::effective();
                $challenge->lockForMinutes((int) $settings['lockout_minutes']);
            }

            throw ValidationException::withMessages([
                'code' => 'That code is incorrect. Please try again.',
            ]);
        }

        $challenge->markVerified($request->ip(), $request->userAgent());

        return $challenge->fresh(['user']);
    }

    public function finalize(Request $request, OtpChallenge $challenge): array
    {
        $user = $challenge->user;
        $nextUrl = $request->session()->get('otp.next_url', route('home'));
        $message = 'Verification complete.';

        switch ($challenge->purpose) {
            case 'registration':
                $this->finalizeRegistration($request, $user, $challenge);
                break;
            case 'login':
                $this->finalizeLogin($request, $user, $challenge);
                break;
            case 'email_verification':
                $this->finalizeEmailVerification($request, $user, $challenge);
                break;
            case 'phone_verification':
                $this->finalizePhoneVerification($request, $user, $challenge);
                break;
            case 'phone_update':
                $this->finalizePhoneUpdate($request, $user, $challenge);
                break;
            case 'password_update':
                $this->finalizePasswordUpdate($request, $user, $challenge);
                break;
            case 'password_reset':
                $this->finalizePasswordResetVerification($request, $user, $challenge);
                break;
            default:
                $challenge->markConsumed();
        }

        if ($challenge->purpose === 'password_reset') {
            $nextUrl = route('password.reset');
            $message = 'Code verified. You can now choose a new password.';
            $request->session()->put('otp.password_reset_verified', true);
            $request->session()->put('otp.password_reset_user_id', $user->id);
        } elseif (in_array($challenge->purpose, ['registration', 'login'], true)) {
            $nextUrl = $request->session()->get('otp.next_url', $user->isAdmin() ? route('admin.dashboard') : route('home'));
            $message = $challenge->purpose === 'registration'
                ? 'Your account has been verified.'
                : 'You are now signed in.';
        } elseif ($challenge->purpose === 'email_verification') {
            $nextUrl = $request->session()->get('otp.next_url', route('account.settings'));
            $message = 'Email verified successfully.';
        } elseif (in_array($challenge->purpose, ['phone_verification', 'phone_update'], true)) {
            $nextUrl = $request->session()->get('otp.next_url', route('account.profile'));
            $message = 'Phone verification completed.';
        } elseif ($challenge->purpose === 'password_update') {
            $nextUrl = $request->session()->get('otp.next_url', route('account.settings'));
            $message = 'Password updated successfully.';
        }

        if ($challenge->purpose !== 'password_reset') {
            $this->clearChallengeSession($request);
        } else {
            $request->session()->forget([
                'otp.challenge_id',
                'otp.flow',
                'otp.channel',
                'otp.destination_masked',
                'otp.fallback_url',
                'otp.fallback_label',
                'otp.pending_password_hash',
                'otp.pending_phone',
            ]);
        }

        $request->session()->put([
            'otp.state' => 'success',
            'otp.next_url' => $nextUrl,
            'otp.message' => $message,
        ]);

        return [
            'next_url' => $nextUrl,
            'message' => $message,
        ];
    }

    public function clearChallengeSession(Request $request): void
    {
        $request->session()->forget([
            'otp.challenge_id',
            'otp.flow',
            'otp.channel',
            'otp.destination_masked',
            'otp.fallback_url',
            'otp.fallback_label',
            'otp.pending_password_hash',
            'otp.pending_phone',
            'otp.password_reset_verified',
            'otp.password_reset_user_id',
            'otp.login_remember',
            'otp.state',
        ]);
    }

    private function rememberContext(OtpChallenge $challenge, array $context = []): void
    {
        session()->put([
            'otp.challenge_id' => $challenge->id,
            'otp.flow' => $challenge->purpose,
            'otp.channel' => $challenge->channelLabel(),
            'otp.destination_masked' => $challenge->destinationMasked(),
            'otp.fallback_url' => $context['fallback_url'] ?? session('otp.fallback_url', route('login')),
            'otp.fallback_label' => $context['fallback_label'] ?? session('otp.fallback_label', 'Go back'),
            'otp.next_url' => $context['next_url'] ?? session('otp.next_url', route('home')),
            'otp.message' => $context['message'] ?? null,
            'otp.state' => 'form',
        ]);

        if (isset($context['email'])) {
            session()->put('otp.password_reset_email', $context['email']);
        }

        if (isset($context['phone'])) {
            session()->put('otp.pending_phone', $context['phone']);
        }

        if (array_key_exists('remember', $context)) {
            session()->put('otp.login_remember', (bool) $context['remember']);
        }
    }

    private function generateCode(int $length): string
    {
        $max = (10 ** $length) - 1;

        return str_pad((string) random_int(0, $max), $length, '0', STR_PAD_LEFT);
    }

    private function finalizeRegistration(Request $request, User $user, OtpChallenge $challenge): void
    {
        $user->forceFill([
            'email_verified_at' => now(),
        ])->save();

        Auth::login($user, (bool) $request->session()->pull('otp.login_remember', false));
        $request->session()->regenerate();
        $request->session()->regenerateToken();
        $challenge->markConsumed();
    }

    private function finalizeLogin(Request $request, User $user, OtpChallenge $challenge): void
    {
        Auth::login($user, (bool) $request->session()->pull('otp.login_remember', false));
        $request->session()->regenerate();
        $request->session()->regenerateToken();
        $challenge->markConsumed();
    }

    private function finalizeEmailVerification(Request $request, User $user, OtpChallenge $challenge): void
    {
        $user->forceFill([
            'email_verified_at' => now(),
        ])->save();

        $request->session()->put('otp.pending_verification_notice', 'email');
        $challenge->markConsumed();
    }

    private function finalizePhoneVerification(Request $request, User $user, OtpChallenge $challenge): void
    {
        $user->forceFill([
            'phone_verified_at' => now(),
        ])->save();

        $request->session()->put('otp.pending_verification_notice', 'phone');
        $challenge->markConsumed();
    }

    private function finalizePhoneUpdate(Request $request, User $user, OtpChallenge $challenge): void
    {
        $user->forceFill([
            'phone' => (string) $challenge->destination,
            'phone_verified_at' => now(),
        ])->save();

        $request->session()->put('otp.pending_verification_notice', 'phone');
        $challenge->markConsumed();
    }

    private function finalizePasswordUpdate(Request $request, User $user, OtpChallenge $challenge): void
    {
        $pendingPassword = $request->session()->pull('otp.pending_password_hash');

        if (! $pendingPassword) {
            throw new RuntimeException('Missing pending password update.');
        }

        $user->forceFill([
            'password' => $pendingPassword,
        ])->save();

        $request->session()->regenerateToken();
        $challenge->markConsumed();
    }

    private function finalizePasswordResetVerification(Request $request, User $user, OtpChallenge $challenge): void
    {
        $request->session()->put('otp.password_reset_verified', true);
        $request->session()->put('otp.password_reset_user_id', $user->id);
        $challenge->markVerified();
    }
}

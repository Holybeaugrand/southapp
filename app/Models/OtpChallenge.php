<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OtpChallenge extends Model
{
    protected $fillable = [
        'user_id',
        'purpose',
        'channel',
        'destination',
        'code_hash',
        'code_length',
        'attempts',
        'max_attempts',
        'resend_count',
        'max_resends',
        'expires_at',
        'resend_available_at',
        'locked_until',
        'verified_at',
        'consumed_at',
        'last_sent_at',
        'delivery_status',
        'last_delivery_error',
        'metadata',
        'ip_address',
        'user_agent',
        'verified_ip_address',
        'verified_user_agent',
    ];

    protected $hidden = [
        'code_hash',
    ];

    protected function casts(): array
    {
        return [
            'destination' => 'encrypted',
            'metadata' => 'array',
            'expires_at' => 'datetime',
            'resend_available_at' => 'datetime',
            'locked_until' => 'datetime',
            'verified_at' => 'datetime',
            'consumed_at' => 'datetime',
            'last_sent_at' => 'datetime',
            'attempts' => 'integer',
            'max_attempts' => 'integer',
            'resend_count' => 'integer',
            'max_resends' => 'integer',
            'code_length' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query
            ->whereNull('consumed_at')
            ->where(fn (Builder $builder) => $builder->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    public function isExpired(): bool
    {
        return (bool) ($this->expires_at?->isPast());
    }

    public function isLocked(): bool
    {
        return (bool) ($this->locked_until?->isFuture());
    }

    public function isVerified(): bool
    {
        return filled($this->verified_at);
    }

    public function isConsumed(): bool
    {
        return filled($this->consumed_at);
    }

    public function remainingAttempts(): int
    {
        return max(0, (int) $this->max_attempts - (int) $this->attempts);
    }

    public function remainingResends(): int
    {
        return max(0, (int) $this->max_resends - (int) $this->resend_count);
    }

    public function resendInSeconds(): int
    {
        if (! $this->resend_available_at) {
            return 0;
        }

        return max(0, now()->diffInSeconds($this->resend_available_at, false));
    }

    public function expiresInSeconds(): int
    {
        if (! $this->expires_at) {
            return 0;
        }

        return max(0, now()->diffInSeconds($this->expires_at, false));
    }

    public function destinationMasked(): string
    {
        $destination = (string) $this->destination;

        if ($destination === '') {
            return '';
        }

        if (str_contains($destination, '@')) {
            [$local, $domain] = explode('@', $destination, 2);
            $visible = max(1, min(3, strlen($local)));

            return Str::mask($local, '*', $visible) . '@' . $domain;
        }

        $digits = preg_replace('/\D+/', '', $destination) ?: $destination;

        if (strlen($digits) <= 4) {
            return $digits;
        }

        return substr($digits, 0, 3) . str_repeat('*', max(0, strlen($digits) - 6)) . substr($digits, -3);
    }

    public function purposeLabel(): string
    {
        return match ($this->purpose) {
            'registration' => 'Registration',
            'login' => 'Login',
            'password_reset' => 'Password reset',
            'email_verification' => 'Email verification',
            'phone_verification' => 'Phone verification',
            'phone_update' => 'Phone update',
            'password_update' => 'Password update',
            'critical_action' => 'Security check',
            default => Str::of($this->purpose)->replace('_', ' ')->title()->toString(),
        };
    }

    public function channelLabel(): string
    {
        return match ($this->channel) {
            'email' => 'Email',
            'sms' => 'SMS',
            default => Str::of($this->channel)->headline()->toString(),
        };
    }

    public function stateLabel(): string
    {
        if ($this->isConsumed()) {
            return 'Completed';
        }

        if ($this->isVerified()) {
            return 'Verified';
        }

        if ($this->isLocked()) {
            return 'Locked';
        }

        if ($this->isExpired()) {
            return 'Expired';
        }

        if ($this->delivery_status === 'failed') {
            return 'Delivery failed';
        }

        return 'Pending';
    }

    public function verifyCode(string $code): bool
    {
        return Hash::check($code, $this->code_hash);
    }

    public function markVerified(?string $ip = null, ?string $userAgent = null): void
    {
        $this->forceFill([
            'verified_at' => now(),
            'verified_ip_address' => $ip,
            'verified_user_agent' => $userAgent,
        ])->save();
    }

    public function markConsumed(): void
    {
        $this->forceFill([
            'consumed_at' => now(),
        ])->save();
    }

    public function registerCode(string $code, int $expiresMinutes, int $resendCooldownSeconds, int $maxAttempts, int $maxResends): void
    {
        $this->forceFill([
            'code_hash' => Hash::make($code),
            'code_length' => strlen($code),
            'attempts' => 0,
            'max_attempts' => $maxAttempts,
            'resend_count' => 0,
            'max_resends' => $maxResends,
            'expires_at' => now()->addMinutes($expiresMinutes),
            'resend_available_at' => now()->addSeconds($resendCooldownSeconds),
            'locked_until' => null,
            'verified_at' => null,
            'consumed_at' => null,
            'delivery_status' => 'pending',
            'last_delivery_error' => null,
            'last_sent_at' => null,
        ])->save();
    }

    public function refreshCode(string $code, int $expiresMinutes, int $resendCooldownSeconds): void
    {
        $this->forceFill([
            'code_hash' => Hash::make($code),
            'code_length' => strlen($code),
            'attempts' => 0,
            'resend_count' => (int) $this->resend_count + 1,
            'expires_at' => now()->addMinutes($expiresMinutes),
            'resend_available_at' => now()->addSeconds($resendCooldownSeconds),
            'locked_until' => null,
            'verified_at' => null,
            'consumed_at' => null,
            'delivery_status' => 'pending',
            'last_delivery_error' => null,
            'last_sent_at' => now(),
        ])->save();
    }

    public function recordFailure(string $message): void
    {
        $this->forceFill([
            'delivery_status' => 'failed',
            'last_delivery_error' => $message,
        ])->save();
    }

    public function recordDeliverySuccess(): void
    {
        $this->forceFill([
            'delivery_status' => 'sent',
            'last_delivery_error' => null,
            'last_sent_at' => now(),
        ])->save();
    }

    public function noteAttempt(): void
    {
        $this->forceFill([
            'attempts' => (int) $this->attempts + 1,
        ])->save();
    }

    public function lockForMinutes(int $minutes): void
    {
        $this->forceFill([
            'locked_until' => now()->addMinutes($minutes),
        ])->save();
    }
}

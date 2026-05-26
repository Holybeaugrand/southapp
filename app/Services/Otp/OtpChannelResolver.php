<?php

namespace App\Services\Otp;

use App\Models\OtpSetting;
use App\Models\User;

class OtpChannelResolver
{
    public function channelFor(string $purpose, User $user, array $context = []): string
    {
        $channel = OtpSetting::channelFor($purpose);

        // 'auto' means let the resolver decide; anything else is an admin-configured choice.
        // We never return 'sms' automatically — email is the only supported delivery channel.
        if ($channel !== 'auto') {
            return ($channel === 'sms') ? 'email' : $channel;
        }

        // All auto-resolved purposes fall back to email
        return 'email';
    }

    public function destinationFor(string $purpose, User $user, string $channel, array $context = []): string
    {
        return match ($channel) {
            'sms' => $this->smsDestination($purpose, $user, $context),
            default => $this->emailDestination($purpose, $user, $context),
        };
    }

    private function loginChannelFor(User $user): string
    {
        return filled($user->phone) && filled($user->phone_verified_at) ? 'sms' : 'email';
    }

    private function sensitiveChannelFor(User $user): string
    {
        return filled($user->phone) && filled($user->phone_verified_at) ? 'sms' : 'email';
    }

    private function emailDestination(string $purpose, User $user, array $context = []): string
    {
        return trim((string) ($context['email'] ?? $user->email));
    }

    private function smsDestination(string $purpose, User $user, array $context = []): string
    {
        $phone = trim((string) ($context['phone'] ?? $user->phone ?? ''));

        if ($phone === '') {
            throw new \RuntimeException('A mobile number is required for SMS verification.');
        }

        return preg_replace('/\s+/', '', $phone) ?: $phone;
    }
}

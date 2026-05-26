<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SignupSetting extends Model
{
    protected $table = 'signup_settings';
    protected $fillable = ['key', 'value'];

    const CACHE_KEY = 'signup_settings_all';
    const CACHE_TTL = 600; // 10 minutes

    const COUNTRY_CODES = [
        'CG' => ['name' => 'République du Congo', 'dial' => '242', 'flag' => '🇨🇬', 'pattern' => '/^\+?242[0-9]{7,9}$/'],
        'ZA' => ['name' => 'South Africa',         'dial' => '27',  'flag' => '🇿🇦', 'pattern' => '/^\+?27[1-9][0-9]{8}$/'],
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::all_settings()[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        static::flushCache();
    }

    public static function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }
        static::flushCache();
    }

    public static function all_settings(): array
    {
        return Cache::remember(static::CACHE_KEY, static::CACHE_TTL, function () {
            return static::pluck('value', 'key')->all();
        });
    }

    public static function flushCache(): void
    {
        Cache::forget(static::CACHE_KEY);
    }

    // ── Eligibility helpers ──────────────────────────────────────────────────

    public static function isEligibilityEnabled(): bool
    {
        return static::get('eligibility_enabled', '1') === '1';
    }

    public static function eligibilityQuestion(): string
    {
        return static::get('eligibility_question', 'Ngue ke Congolais 242 ?');
    }

    public static function eligibilityYesLabel(): string
    {
        return static::get('eligibility_yes_label', 'Oui');
    }

    public static function eligibilityNoLabel(): string
    {
        return static::get('eligibility_no_label', 'Non');
    }

    public static function eligibilityRejectMessage(): string
    {
        return static::get('eligibility_reject_message', 'Thank you for your interest. SouthApp is currently designed for a specific community.');
    }

    // ── Onboarding helpers ───────────────────────────────────────────────────

    public static function isOnboardingEnabled(): bool
    {
        return static::get('onboarding_enabled', '1') === '1';
    }

    public static function onboardingQuestionsCount(): int
    {
        return (int) static::get('onboarding_questions_count', 3);
    }

    public static function onboardingPassingScore(): int
    {
        return (int) static::get('onboarding_passing_score', 2);
    }

    public static function onboardingMaxAttempts(): int
    {
        return (int) static::get('onboarding_max_attempts', 2);
    }

    public static function onboardingFailMessage(): string
    {
        return static::get('onboarding_fail_message', 'We were unable to complete your profile verification. Please contact support.');
    }

    // ── Phone validation helpers ─────────────────────────────────────────────

    public static function isPhoneRequired(): bool
    {
        return static::get('phone_required', '1') === '1';
    }

    public static function isWhatsappRequired(): bool
    {
        return static::get('whatsapp_required', '1') === '1';
    }

    public static function allowedCountryCodes(): array
    {
        $raw = static::get('allowed_countries', 'CG,ZA');
        return array_filter(array_map('trim', explode(',', $raw)));
    }

    public static function allowedCountries(): array
    {
        $allowed = static::allowedCountryCodes();
        return array_intersect_key(static::COUNTRY_CODES, array_flip($allowed));
    }

    public static function isValidPhoneForAllowedCountries(string $phone): bool
    {
        $phone = trim($phone);
        foreach (static::allowedCountries() as $cfg) {
            if (preg_match($cfg['pattern'], $phone)) {
                return true;
            }
        }
        return false;
    }

    public static function normalizePhone(string $phone): string
    {
        // Strip formatting characters: spaces, hyphens, parentheses, dots
        $phone = preg_replace('/[\s\-\(\)\.]/', '', trim($phone));

        // Remove + prefix temporarily to allow uniform digit processing
        $digits = ltrim($phone, '+');

        // ── South Africa specific rules ──────────────────────────────────────
        // +270XXXXXXXXX or 270XXXXXXXXX → +27XXXXXXXXX
        // Some users type +270xxxxxxxx (adding national trunk 0 after country code)
        if (preg_match('/^270([1-9]\d{8})$/', $digits, $m)) {
            return '+27' . $m[1];
        }

        // 0XXXXXXXXX (10-digit SA local format with national trunk prefix)
        // e.g. 0821234567 → +27821234567
        if (preg_match('/^0([1-9]\d{8})$/', $digits, $m)) {
            return '+27' . $m[1];
        }

        // ── Default: ensure + prefix ─────────────────────────────────────────
        return '+' . $digits;
    }
}

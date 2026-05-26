<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

class OtpSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static ?array $storedCache = null;

    public const FLOW_CHANNEL_KEYS = [
        'registration' => 'registration_channel',
        'login' => 'login_channel',
        'password_reset' => 'password_reset_channel',
        'email_verification' => 'email_verification_channel',
        'phone_verification' => 'phone_verification_channel',
        'phone_update' => 'phone_verification_channel',
        'password_update' => 'sensitive_action_channel',
        'critical_action' => 'sensitive_action_channel',
    ];

    public static function defaults(): array
    {
        return [
            'enabled' => '1',
            'code_length' => '6',
            'expires_minutes' => '10',
            'resend_cooldown_seconds' => '60',
            'max_attempts' => '5',
            'max_resends' => '5',
            'lockout_minutes' => '15',
            'registration_channel' => 'email',
            'login_channel' => 'email',
            'password_reset_channel' => 'email',
            'email_verification_channel' => 'email',
            'phone_verification_channel' => 'email',
            'sensitive_action_channel' => 'email',
            'sms_driver' => 'log',
            'sms_endpoint' => '',
            'sms_method' => 'POST',
            'sms_api_key' => '',
            'sms_sender' => config('app.name', 'SouthApp'),
            'sms_body_template' => '{app} code: {code}. Expires in {minutes} minutes.',
            'email_sender_name' => config('app.name', 'SouthApp'),
            'email_subject_prefix' => 'Verification code',
        ];
    }

    protected static function stored(): array
    {
        if (static::$storedCache !== null) {
            return static::$storedCache;
        }

        try {
            $rows = static::query()->get(['key', 'value']);
        } catch (Throwable) {
            return static::$storedCache = [];
        }

        $settings = [];

        foreach ($rows as $row) {
            $settings[$row->key] = static::restoreValue($row->value);
        }

        return static::$storedCache = $settings;
    }

    public static function effective(): array
    {
        return array_replace(static::defaults(), static::stored());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::effective();

        return $settings[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => static::prepareValue($value, $key)]
        );

        static::flushCache();
    }

    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => static::prepareValue($value, $key)]
            );
        }

        static::flushCache();
    }

    public static function clearAll(): void
    {
        try {
            static::query()->delete();
        } catch (Throwable) {
            // Ignore missing table errors during boot/tests.
        }

        static::flushCache();
    }

    public static function flushCache(): void
    {
        static::$storedCache = null;
    }

    public static function resetRuntimeState(): void
    {
        static::$storedCache = null;
    }

    /**
     * Boolean-typed setting keys. Their stored values are coerced to '1'/'0'
     * on write and interpreted leniently on read (accepts 1/0/true/false/yes/no/on/off).
     */
    public const BOOLEAN_KEYS = ['enabled'];

    public static function isEnabled(): bool
    {
        return static::boolean('enabled', true);
    }

    public static function boolean(string $key, bool $default = false): bool
    {
        $value = static::get($key, $default ? '1' : '0');
        if (is_bool($value)) return $value;
        if (is_int($value))  return $value === 1;

        $coerced = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        return $coerced ?? $default;
    }

    public static function channelFor(string $purpose): string
    {
        $settings = static::effective();
        $key = static::FLOW_CHANNEL_KEYS[$purpose] ?? 'sensitive_action_channel';
        $channel = $settings[$key] ?? 'auto';

        if ($channel !== 'auto') {
            return $channel;
        }

        return match ($purpose) {
            'phone_verification', 'phone_update' => 'sms',
            default => 'email',
        };
    }

    protected static function prepareValue(mixed $value, ?string $key = null): mixed
    {
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if ($value === null) {
            return null;
        }

        // Normalise boolean-typed keys regardless of how they arrived (1/0/true/false/'true'/'false')
        if ($key !== null && in_array($key, static::BOOLEAN_KEYS, true)) {
            $coerced = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($coerced !== null) {
                return $coerced ? '1' : '0';
            }
        }

        return (string) $value;
    }

    protected static function restoreValue(mixed $value): mixed
    {
        return $value;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

class DonationSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static ?array $storedCache = null;

    public static function defaults(): array
    {
        return [
            'enabled' => '0',
            'button_label' => 'Donate',
            'headline' => 'Support SouthApp',
            'intro_text' => 'Help us keep SouthApp secure, useful, and growing for the community. Every contribution helps fund improvements and support.',
            'provider_name' => 'E-wallet',
            'phone_number' => '',
            'reference' => 'SOUTHAPP',
            'instructions' => "Open your preferred e-wallet app.\nSend any amount using the phone number below.\nAdd the reference when your provider asks for one.\nReturn here and confirm once your transfer has started.",
            'thank_you_title' => 'Thank you for supporting SouthApp',
            'thank_you_message' => 'Your support has been noted. Every contribution helps us keep improving SouthApp for the community.',
            'privacy_note' => 'SouthApp never asks for your wallet PIN, password, or OTP. Only use the payment details shown on this screen.',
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
            $settings[$row->key] = $row->value;
        }

        return static::$storedCache = $settings;
    }

    public static function effective(): array
    {
        return array_replace(static::defaults(), static::stored());
    }

    public static function publicConfig(): array
    {
        $settings = static::effective();
        $settings['available'] = static::isAvailable();
        $settings['phone_href'] = static::phoneHref((string) ($settings['phone_number'] ?? ''));

        return $settings;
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
            ['value' => static::prepareValue($value)]
        );

        static::flushCache();
    }

    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => static::prepareValue($value)]
            );
        }

        static::flushCache();
    }

    public static function clearAll(): void
    {
        try {
            static::query()->delete();
        } catch (Throwable) {
            // Ignore missing-table errors during boot/tests.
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

    public static function isEnabled(): bool
    {
        return static::get('enabled', '0') === '1';
    }

    public static function isAvailable(): bool
    {
        return static::isEnabled() && trim((string) static::get('phone_number', '')) !== '';
    }

    protected static function prepareValue(mixed $value): mixed
    {
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    protected static function phoneHref(string $phoneNumber): ?string
    {
        $normalized = preg_replace('/[^0-9+]/', '', $phoneNumber);

        return $normalized !== '' ? 'tel:' . $normalized : null;
    }
}

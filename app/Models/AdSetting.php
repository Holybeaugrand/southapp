<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected const LEGACY_KEY_ALIASES = [
        'admob_app_id' => ['mobi_site_id'],
        'admob_enabled' => ['mobi_enabled'],
    ];

    public static function get(string $key, $default = null): ?string
    {
        $value = static::query()->where('key', $key)->value('value');

        if ($value !== null) {
            return $value;
        }

        foreach (static::LEGACY_KEY_ALIASES[$key] ?? [] as $legacyKey) {
            $legacyValue = static::query()->where('key', $legacyKey)->value('value');

            if ($legacyValue !== null) {
                return $legacyValue;
            }
        }

        return $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function forgetMany(array $keys): void
    {
        static::query()
            ->whereIn('key', $keys)
            ->delete();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

class ThemeSetting extends Model
{
    protected $table    = 'theme_settings';
    protected $fillable = ['key', 'value'];

    const CACHE_KEY = 'theme_settings_all';
    const CACHE_TTL = 600;

    // ── Defaults ─────────────────────────────────────────────────────────────
    public static function defaults(): array
    {
        return [
            'primary'      => '#A62C2C',
            'bg'           => '#FAF8F6',
            'card'         => '#FFFFFF',
            'text_primary' => '#1F1F1F',
            'border'       => '#E9E4E1',
            'success'      => '#2E7D57',
            'warning'      => '#C78A2C',
            'danger'       => '#C0392B',
            'radius'       => '14',
        ];
    }

    // ── Preset themes ─────────────────────────────────────────────────────────
    public static function presets(): array
    {
        return [
            'default' => ['name' => 'SouthApp Red',  'primary' => '#A62C2C', 'bg' => '#FAF8F6', 'card' => '#FFFFFF', 'text_primary' => '#1F1F1F', 'border' => '#E9E4E1'],
            'blue'    => ['name' => 'Ocean Blue',     'primary' => '#1565C0', 'bg' => '#F5F8FF', 'card' => '#FFFFFF', 'text_primary' => '#0D1B2A', 'border' => '#D0DFFF'],
            'green'   => ['name' => 'Forest Green',   'primary' => '#2E7D32', 'bg' => '#F5FAF5', 'card' => '#FFFFFF', 'text_primary' => '#1A2E1A', 'border' => '#C8E6C9'],
            'purple'  => ['name' => 'Royal Purple',   'primary' => '#6A1B9A', 'bg' => '#FAF5FF', 'card' => '#FFFFFF', 'text_primary' => '#1A0A2E', 'border' => '#E1CFFF'],
            'orange'  => ['name' => 'Warm Orange',    'primary' => '#E65100', 'bg' => '#FFF8F5', 'card' => '#FFFFFF', 'text_primary' => '#2E1400', 'border' => '#FFD0B0'],
            'teal'    => ['name' => 'Teal',           'primary' => '#00695C', 'bg' => '#F5FAFA', 'card' => '#FFFFFF', 'text_primary' => '#0D2420', 'border' => '#B2DFDB'],
            'rose'    => ['name' => 'Rose',           'primary' => '#C2185B', 'bg' => '#FFF5F8', 'card' => '#FFFFFF', 'text_primary' => '#2E0A1A', 'border' => '#FFD0E0'],
            'dark'    => ['name' => 'Dark Mode',      'primary' => '#BB86FC', 'bg' => '#121212', 'card' => '#1E1E1E', 'text_primary' => '#E1E1E1', 'border' => '#2A2A2A'],
        ];
    }

    // ── Storage ───────────────────────────────────────────────────────────────
    public static function stored(): array
    {
        return Cache::remember(static::CACHE_KEY, static::CACHE_TTL, function () {
            try {
                return static::pluck('value', 'key')->all();
            } catch (Throwable) {
                return [];
            }
        });
    }

    public static function effective(): array
    {
        return array_replace(static::defaults(), static::stored());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::effective()[$key] ?? $default;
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

    public static function clearAll(): void
    {
        try { static::query()->delete(); } catch (Throwable) {}
        static::flushCache();
    }

    public static function flushCache(): void
    {
        Cache::forget(static::CACHE_KEY);
    }

    public static function isCustomized(): bool
    {
        return !empty(static::stored());
    }

    // ── CSS variable generation ───────────────────────────────────────────────
    public static function cssVars(): array
    {
        $s = static::effective();
        $p = static::deriveFromPrimary($s['primary']);
        $r = max(0, min(30, (int) $s['radius']));

        return [
            '--sa-red'           => $p['primary'],
            '--sa-red-hover'     => $p['hover'],
            '--sa-red-light'     => $p['light'],
            '--sa-red-border'    => $p['border_tint'],
            '--sa-red-subtle'    => $p['subtle'],
            '--sa-bg'            => $s['bg'],
            '--sa-card'          => $s['card'],
            '--sa-text'          => $s['text_primary'],
            '--sa-border'        => $s['border'],
            '--sa-success'       => $s['success'],
            '--sa-success-light' => static::lightTint($s['success'], 0.12),
            '--sa-warning'       => $s['warning'],
            '--sa-warning-light' => static::lightTint($s['warning'], 0.10),
            '--sa-danger'        => $s['danger'],
            '--sa-radius-sm'     => max(0, $r - 4) . 'px',
            '--sa-radius'        => $r . 'px',
            '--sa-radius-lg'     => ($r + 6) . 'px',
            '--sa-radius-xl'     => ($r + 14) . 'px',
        ];
    }

    public static function cssVarsInline(): string
    {
        $parts = [];
        foreach (static::cssVars() as $var => $val) {
            $parts[] = $var . ':' . $val;
        }
        return ':root{' . implode(';', $parts) . '}';
    }

    // ── Color math ────────────────────────────────────────────────────────────
    private static function deriveFromPrimary(string $hex): array
    {
        [$r, $g, $b] = static::hexToRgb($hex);

        return [
            'primary'    => $hex,
            'hover'      => static::mixWith($r, $g, $b, 0,   0,   0,   0.82), // 18% darker
            'light'      => static::mixWith($r, $g, $b, 255, 255, 255, 0.08), // ~8% opacity tint
            'border_tint'=> static::mixWith($r, $g, $b, 255, 255, 255, 0.30), // ~30% opacity tint
            'subtle'     => static::mixWith($r, $g, $b, 255, 255, 255, 0.18), // ~18% opacity tint
        ];
    }

    private static function lightTint(string $hex, float $strength): string
    {
        [$r, $g, $b] = static::hexToRgb($hex);
        return static::mixWith($r, $g, $b, 255, 255, 255, $strength);
    }

    private static function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    private static function mixWith(int $r, int $g, int $b, int $tr, int $tg, int $tb, float $amount): string
    {
        return sprintf('#%02x%02x%02x',
            max(0, min(255, (int) round($r * $amount + $tr * (1 - $amount)))),
            max(0, min(255, (int) round($g * $amount + $tg * (1 - $amount)))),
            max(0, min(255, (int) round($b * $amount + $tb * (1 - $amount)))),
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MaintenanceSetting extends Model
{
    protected $fillable = [
        'is_enabled',
        'template',
        'title',
        'message',
        'expected_back_at',
        'contact_email',
        'show_countdown',
        'allowed_ips',
        'bg_image',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled'       => 'boolean',
            'show_countdown'   => 'boolean',
            'expected_back_at' => 'datetime',
        ];
    }

    public static function current(): static
    {
        $defaults = [
            'is_enabled'      => false,
            'template'        => 'countdown',
            'title'           => "We'll Be Back Soon",
            'message'         => "We're performing scheduled maintenance to improve your experience. We'll be back online shortly.",
            'show_countdown'  => true,
            'contact_email'   => '',
        ];

        $data = Cache::remember('maintenance_settings', 60, function () use ($defaults) {
            return static::firstOrCreate([], $defaults)->getAttributes();
        });

        // If the cache held a stale serialized object instead of an array, flush and re-fetch
        if (!is_array($data)) {
            Cache::forget('maintenance_settings');
            return static::firstOrCreate([], $defaults);
        }

        return (new static())->newFromBuilder($data);
    }

    public static function clearCache(): void
    {
        Cache::forget('maintenance_settings');
    }

    public function getAllowedIpsArray(): array
    {
        if (!$this->allowed_ips) return [];
        return array_filter(array_map('trim', explode("\n", $this->allowed_ips)));
    }

    public static function templates(): array
    {
        return [
            'countdown' => [
                'label' => 'Countdown',
                'desc'  => 'Dark theme with animated countdown timer',
                'icon'  => 'bi-hourglass-split',
            ],
            'minimal' => [
                'label' => 'Minimal',
                'desc'  => 'Clean white, logo-centered',
                'icon'  => 'bi-circle',
            ],
            'branded' => [
                'label' => 'Branded',
                'desc'  => 'Warm palette matching your app theme',
                'icon'  => 'bi-palette',
            ],
        ];
    }
}

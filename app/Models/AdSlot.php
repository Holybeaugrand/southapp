<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AdSlot extends Model
{
    protected $fillable = [
        'name',
        'code',
        'page',
        'position',
        'description',
        'type',
        'max_ads',
        'allow_rotation',
        'status',
        'display_settings',
    ];

    protected $casts = [
        'max_ads' => 'integer',
        'allow_rotation' => 'boolean',
        'status' => 'string',
        'type' => 'string',
        'display_settings' => 'array',
    ];

    public static array $defaultDisplaySettings = [
        'desktop' => [
            'visible'       => true,
            'max_width'     => '100%',
            'image_height'  => '',
            'max_height'    => '',
            'aspect_ratio'  => '',
            'margin_top'    => '1.5rem',
            'margin_bottom' => '1.5rem',
            'border_radius' => '20px',
        ],
        'tablet' => [
            'visible'       => true,
            'max_width'     => '100%',
            'image_height'  => '',
            'max_height'    => '',
            'aspect_ratio'  => '',
            'margin_top'    => '1.25rem',
            'margin_bottom' => '1.25rem',
            'border_radius' => '16px',
        ],
        'mobile' => [
            'visible'       => true,
            'max_width'     => '100%',
            'image_height'  => '',
            'max_height'    => '',
            'aspect_ratio'  => '',
            'margin_top'    => '1rem',
            'margin_bottom' => '1rem',
            'border_radius' => '14px',
        ],
    ];

    public function getDisplayConfig(string $device = 'desktop'): array
    {
        $saved    = $this->display_settings[$device] ?? [];
        $defaults = static::$defaultDisplaySettings[$device] ?? static::$defaultDisplaySettings['desktop'];
        return array_merge($defaults, $saved);
    }

    public function getFullDisplaySettings(): array
    {
        $result = [];
        foreach (['desktop', 'tablet', 'mobile'] as $device) {
            $result[$device] = $this->getDisplayConfig($device);
        }
        return $result;
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(AdSlotAssignment::class, 'slot_id');
    }

    public function ads(): BelongsToMany
    {
        return $this->belongsToMany(Ad::class, 'ad_slot_assignments', 'slot_id', 'ad_id')
            ->withPivot('sort_order', 'active')
            ->withTimestamps()
            ->orderBy('ad_slot_assignments.sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByCode($query, string $code)
    {
        return $query->where('code', $code);
    }

    public function scopeByPage($query, string $page)
    {
        return $query->where('page', $page);
    }
}

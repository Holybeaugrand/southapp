<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class AdPlacement extends Model
{
    protected $fillable = [
        'name', 'provider', 'slot_id', 'custom_code', 'format', 'position', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected function provider(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value === 'mobi' ? 'admob' : $value,
            set: fn (?string $value) => $value === 'mobi' ? 'admob' : $value,
        );
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePosition($query, string $position)
    {
        return $query->where('position', $position)->active()->orderBy('sort_order');
    }
}

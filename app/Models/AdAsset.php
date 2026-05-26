<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class AdAsset extends Model
{
    protected $fillable = [
        'ad_id',
        'device_type',
        'image_path',
        'alt_text',
        'width',
        'height',
        'file_size',
        'is_primary',
    ];

    protected $casts = [
        'width' => 'integer',
        'height' => 'integer',
        'file_size' => 'integer',
        'is_primary' => 'boolean',
        'device_type' => 'string',
    ];

    public function ad(): BelongsTo
    {
        return $this->belongsTo(Ad::class);
    }

    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        return Storage::url($this->image_path);
    }

    public function getPublicPathAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Advertiser extends Model
{
    protected $fillable = [
        'business_name',
        'contact_name',
        'phone',
        'email',
        'whatsapp',
        'address',
        'notes',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function ads(): HasMany
    {
        return $this->hasMany(Ad::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getActiveAdsCountAttribute(): int
    {
        return $this->ads()->where('status', 'active')->count();
    }
}

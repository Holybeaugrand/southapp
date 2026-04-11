<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SellerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'city_id',
        'slug',
        'display_name',
        'headline',
        'about',
        'avatar_path',
        'cover_path',
        'whatsapp_number',
        'phone_number',
        'preferred_contact_method',
        'is_verified',
        'is_trusted',
        'show_phone',
        'response_time_label',
        'social_links',
        'joined_community_at',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'is_trusted' => 'boolean',
            'show_phone' => 'boolean',
            'social_links' => 'array',
            'joined_community_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class, 'user_id', 'user_id');
    }
}

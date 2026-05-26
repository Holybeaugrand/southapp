<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BadgeType extends Model
{
    protected $fillable = [
        'name', 'slug', 'icon', 'color', 'bg_color', 'description', 'label',
        'priority', 'is_active', 'is_public', 'requires_approval',
        'show_on_listings', 'show_on_profile', 'show_on_card',
    ];

    protected function casts(): array
    {
        return [
            'is_active'         => 'boolean',
            'is_public'         => 'boolean',
            'requires_approval' => 'boolean',
            'show_on_listings'  => 'boolean',
            'show_on_profile'   => 'boolean',
            'show_on_card'      => 'boolean',
            'priority'          => 'integer',
        ];
    }

    /* ---- Relationships ---- */

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_badges')
            ->withPivot('status', 'admin_note', 'revoke_reason', 'granted_by', 'granted_at', 'revoked_at', 'expires_at')
            ->withTimestamps();
    }

    public function businesses(): BelongsToMany
    {
        return $this->belongsToMany(Business::class, 'business_badges')
            ->withPivot('status', 'admin_note', 'revoke_reason', 'granted_by', 'granted_at', 'revoked_at', 'expires_at')
            ->withTimestamps();
    }

    /* ---- Scopes ---- */

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopePublic($q)
    {
        return $q->where('is_public', true)->where('is_active', true);
    }

    public function scopeOrdered($q)
    {
        return $q->orderByDesc('priority')->orderBy('name');
    }

    /* ---- Helpers ---- */

    public static function defaultBadges(): array
    {
        return [
            [
                'name' => 'Verified Individual',
                'slug' => 'verified-individual',
                'icon' => 'bi-patch-check-fill',
                'color' => '#1D9BF0',
                'bg_color' => '#E8F5FD',
                'label' => 'Verified',
                'description' => 'Identity-verified individual account',
                'priority' => 10,
                'show_on_card' => true,
            ],
            [
                'name' => 'Verified Business',
                'slug' => 'verified-business',
                'icon' => 'bi-building-check',
                'color' => '#2E7D57',
                'bg_color' => '#E8F5EE',
                'label' => 'Business',
                'description' => 'Verified registered business',
                'priority' => 20,
                'show_on_card' => true,
            ],
            [
                'name' => 'Trusted Seller',
                'slug' => 'trusted-seller',
                'icon' => 'bi-shield-fill-check',
                'color' => '#8B5CF6',
                'bg_color' => '#F3EFFE',
                'label' => 'Trusted',
                'description' => 'Consistently high-rated seller with proven track record',
                'priority' => 15,
                'show_on_card' => true,
            ],
            [
                'name' => 'Premium User',
                'slug' => 'premium',
                'icon' => 'bi-gem',
                'color' => '#D97706',
                'bg_color' => '#FFF8ED',
                'label' => 'Premium',
                'description' => 'Premium subscription member',
                'priority' => 25,
                'show_on_card' => false,
            ],
            [
                'name' => 'Admin Approved',
                'slug' => 'admin-approved',
                'icon' => 'bi-star-fill',
                'color' => '#A62C2C',
                'bg_color' => '#FBEAEA',
                'label' => 'Approved',
                'description' => 'Personally approved by the SouthApp team',
                'priority' => 30,
                'show_on_card' => true,
            ],
        ];
    }
}

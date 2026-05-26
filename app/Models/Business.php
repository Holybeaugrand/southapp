<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Business extends Model
{
    protected $fillable = [
        'user_id', 'business_category_id', 'city_id',
        'name', 'slug', 'description', 'short_description',
        'logo', 'cover_image',
        'phone', 'whatsapp', 'email', 'website', 'address', 'operating_hours',
        'facebook', 'instagram', 'tiktok',
        'service_meta',
        'status', 'is_featured', 'is_verified', 'views_count',
    ];

    protected function casts(): array
    {
        return [
            'is_featured'  => 'boolean',
            'is_verified'  => 'boolean',
            'service_meta' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Business $b) {
            if (! $b->slug) {
                $b->slug = Str::slug($b->name) . '-' . Str::random(5);
            }
        });
    }

    /* ---- Relationships ---- */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BusinessCategory::class, 'business_category_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /* ---- Badge Relationships ---- */

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(BadgeType::class, 'business_badges')
            ->withPivot('status', 'admin_note', 'revoke_reason', 'granted_by', 'granted_at', 'revoked_at', 'expires_at')
            ->withTimestamps();
    }

    public function activeBadges(): BelongsToMany
    {
        return $this->badges()
            ->wherePivot('status', 'active')
            ->where('badge_types.is_active', true)
            ->where('badge_types.is_public', true)
            ->where(function ($q) {
                $q->whereNull('business_badges.expires_at')
                  ->orWhere('business_badges.expires_at', '>', now());
            })
            ->orderByDesc('badge_types.priority');
    }

    public function getVisibleBadgesAttribute()
    {
        if (! $this->relationLoaded('activeBadges')) {
            $this->load('activeBadges');
        }
        return $this->activeBadges;
    }

    public function hasBadge(string $slug): bool
    {
        return $this->activeBadges()->where('slug', $slug)->exists();
    }

    public function primaryBadge(): ?BadgeType
    {
        return $this->activeBadges()->first();
    }

    /* ---- Scopes ---- */

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('status', 'active');
    }

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('is_featured', true)->active();
    }

    public function scopeSearch(Builder $q, ?string $keyword): Builder
    {
        if ($keyword) {
            return $q->where(function ($q2) use ($keyword) {
                $q2->where('name', 'like', "%{$keyword}%")
                   ->orWhere('description', 'like', "%{$keyword}%")
                   ->orWhere('short_description', 'like', "%{$keyword}%");
            });
        }
        return $q;
    }

    /* ---- Accessors ---- */

    public function getLogoUrlAttribute(): string
    {
        return $this->logo ? asset('storage/' . $this->logo) : '';
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : '';
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        $number = $this->whatsapp;
        if (! $number) return null;
        $number = preg_replace('/[^0-9]/', '', $number);
        if (str_starts_with($number, '0')) {
            $number = '27' . substr($number, 1);
        }
        $msg = urlencode("Hi, I found your business \"{$this->name}\" on SouthApp.");
        return "https://wa.me/{$number}?text={$msg}";
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'active'    => 'sa-badge-success',
            'pending'   => 'sa-badge-warning',
            'rejected'  => 'sa-badge-danger',
            'suspended' => 'sa-badge-muted',
            default     => '',
        };
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }
}

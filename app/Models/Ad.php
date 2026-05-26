<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ad extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'advertiser_id',
        'created_by',
        'title',
        'slug',
        'campaign_name',
        'headline',
        'description',
        'cta_text',
        'cta_url',
        'whatsapp_number',
        'internal_link',
        'type',
        'priority',
        'status',
        'starts_at',
        'ends_at',
        'notes',
        'impressions',
        'clicks',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'priority' => 'integer',
        'impressions' => 'integer',
        'clicks' => 'integer',
        'status' => 'string',
        'type' => 'string',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ad) {
            if (empty($ad->slug)) {
                $ad->slug = Str::slug($ad->title) . '-' . Str::random(6);
            }
        });
    }

    public function advertiser(): BelongsTo
    {
        return $this->belongsTo(Advertiser::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(AdAsset::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(AdSlotAssignment::class);
    }

    public function slots(): BelongsToMany
    {
        return $this->belongsToMany(AdSlot::class, 'ad_slot_assignments', 'ad_id', 'slot_id')
            ->withPivot('sort_order', 'active')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeEligible($query)
    {
        $now = now();
        return $query->where('status', 'active')
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', $now);
            });
    }

    public function scopeBySlot($query, $slotId)
    {
        return $query->whereHas('assignments', function ($q) use ($slotId) {
            $q->where('slot_id', $slotId)
                ->where('active', true);
        });
    }

    public function scopeByPriority($query, $direction = 'desc')
    {
        return $query->orderBy('priority', $direction);
    }

    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = now();

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }

        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }

        return true;
    }

    public function isExpired(): bool
    {
        return $this->ends_at && $this->ends_at->isPast();
    }

    public function isScheduled(): bool
    {
        return $this->starts_at && $this->starts_at->isFuture();
    }

    public function getPrimaryAsset(?string $deviceType = null)
    {
        if ($deviceType) {
            $asset = $this->assets()
                ->where('device_type', $deviceType)
                ->orWhere('device_type', 'all')
                ->orderByRaw("CASE WHEN device_type = ? THEN 0 ELSE 1 END", [$deviceType])
                ->first();

            if ($asset) {
                return $asset;
            }
        }

        return $this->assets()->where('is_primary', true)->first()
            ?? $this->assets()->first();
    }

    public function incrementImpressions(): void
    {
        $this->increment('impressions');
    }

    public function incrementClicks(): void
    {
        $this->increment('clicks');
    }

    public function getCtrAttribute(): float
    {
        if ($this->impressions === 0) {
            return 0;
        }

        return round(($this->clicks / $this->impressions) * 100, 2);
    }
}

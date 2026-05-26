<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Listing extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'subcategory_id', 'city_id',
        'title', 'slug', 'description', 'price', 'condition', 'status',
        'is_featured', 'is_promoted', 'contact_whatsapp', 'contact_phone',
        'contact_email', 'location_detail', 'service_meta', 'views_count',
        'promoted_until', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price'          => 'decimal:2',
            'is_featured'    => 'boolean',
            'is_promoted'    => 'boolean',
            'service_meta'   => 'array',
            'promoted_until' => 'datetime',
            'published_at'   => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order');
    }

    public function coverImage()
    {
        return $this->hasOne(ListingImage::class)->where('is_cover', true);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true)->where('status', 'active');
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if ($keyword) {
            return $query->whereFullText(['title', 'description'], $keyword, ['mode' => 'boolean']);
        }
        return $query;
    }

    public function getCoverImageUrlAttribute(): string
    {
        $cover = $this->coverImage;
        if ($cover) {
            return asset('storage/' . $cover->path);
        }
        $first = $this->images->first();
        return $first ? asset('storage/' . $first->path) : asset('images/placeholder.jpg');
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'R ' . number_format($this->price, 0, '.', ' ');
    }

    public function getConditionLabelAttribute(): string
    {
        return match ($this->condition) {
            'new' => 'New',
            'like_new' => 'Like New',
            'good' => 'Good',
            'fair' => 'Fair',
            default => $this->condition,
        };
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        $number = $this->contact_whatsapp;
        if (!$number) return null;
        $number = preg_replace('/[^0-9]/', '', $number);
        if (str_starts_with($number, '0')) {
            $number = '27' . substr($number, 1);
        }
        $msg = urlencode("Hi, I'm interested in your listing: {$this->title} on SouthApp.");
        return "https://wa.me/{$number}?text={$msg}";
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function isServiceListing(): bool
    {
        return $this->category?->is_service ?? false;
    }

    public function getServiceMetaValueAttribute(): array
    {
        return $this->service_meta ?? [];
    }
}

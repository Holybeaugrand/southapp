<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'subcategory_id',
        'city_id',
        'title',
        'slug',
        'description',
        'price',
        'is_price_negotiable',
        'condition',
        'status',
        'allow_whatsapp',
        'allow_call',
        'allow_inquiry',
        'whatsapp_number',
        'phone_number',
        'preferred_contact_method',
        'cover_image_path',
        'views_count',
        'is_featured',
        'is_promoted',
        'published_at',
        'approved_at',
        'expires_at',
        'last_refreshed_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_price_negotiable' => 'boolean',
            'allow_whatsapp' => 'boolean',
            'allow_call' => 'boolean',
            'allow_inquiry' => 'boolean',
            'is_featured' => 'boolean',
            'is_promoted' => 'boolean',
            'published_at' => 'datetime',
            'approved_at' => 'datetime',
            'expires_at' => 'datetime',
            'last_refreshed_at' => 'datetime',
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
        return $this->hasMany(ListingImage::class)->orderByDesc('is_cover')->orderBy('sort_order');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class)->latest();
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class)->latest();
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        if ($search = trim((string) ($filters['q'] ?? ''))) {
            $query->where(function (Builder $builder) use ($search): void {
                $builder
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category = $filters['category'] ?? null) {
            $query->whereHas('category', fn (Builder $builder) => $builder->where('slug', $category));
        }

        if ($subcategory = $filters['subcategory'] ?? null) {
            $query->whereHas('subcategory', fn (Builder $builder) => $builder->where('slug', $subcategory));
        }

        if ($city = $filters['city'] ?? null) {
            $query->whereHas('city', fn (Builder $builder) => $builder->where('slug', $city));
        }

        if ($condition = $filters['condition'] ?? null) {
            $query->where('condition', $condition);
        }

        if ($minPrice = $filters['min_price'] ?? null) {
            $query->where('price', '>=', $minPrice);
        }

        if ($maxPrice = $filters['max_price'] ?? null) {
            $query->where('price', '<=', $maxPrice);
        }

        match ($filters['sort'] ?? 'latest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'popular' => $query->orderByDesc('views_count'),
            default => $query->latest('published_at')->latest(),
        };
    }

    public function coverImage(): ?ListingImage
    {
        if ($this->relationLoaded('images')) {
            return $this->images->firstWhere('is_cover', true) ?? $this->images->first();
        }

        return $this->images()->first();
    }

    public function isFavoritedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($this->relationLoaded('favoritedBy')) {
            return $this->favoritedBy->contains($user);
        }

        return $this->favorites()->where('user_id', $user->id)->exists();
    }

    public function presentPrice(): string
    {
        return $this->price
            ? 'R '.number_format((float) $this->price, 0, '.', ' ')
            : 'Make an offer';
    }
}

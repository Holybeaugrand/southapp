<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GroupCategory extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'description', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public static function defaultCategories(): array
    {
        return [
            ['name' => 'Community Support', 'slug' => 'community-support', 'icon' => 'bi-heart', 'sort_order' => 10],
            ['name' => 'Social & Events', 'slug' => 'social-events', 'icon' => 'bi-calendar-event', 'sort_order' => 20],
            ['name' => 'Professional Network', 'slug' => 'professional', 'icon' => 'bi-briefcase', 'sort_order' => 30],
            ['name' => 'Education & Learning', 'slug' => 'education', 'icon' => 'bi-book', 'sort_order' => 40],
            ['name' => 'Sports & Fitness', 'slug' => 'sports', 'icon' => 'bi-trophy', 'sort_order' => 50],
            ['name' => 'Arts & Culture', 'slug' => 'arts-culture', 'icon' => 'bi-palette', 'sort_order' => 60],
            ['name' => 'Youth & Students', 'slug' => 'youth', 'icon' => 'bi-mortarboard', 'sort_order' => 70],
            ['name' => 'Faith & Religion', 'slug' => 'faith', 'icon' => 'bi-building', 'sort_order' => 80],
            ['name' => 'Business & Entrepreneurship', 'slug' => 'business', 'icon' => 'bi-shop', 'sort_order' => 90],
        ];
    }
}

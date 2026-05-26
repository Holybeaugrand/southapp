<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessCategory extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'sort_order', 'is_active', 'is_service'];

    protected function casts(): array
    {
        return [
            'is_active'  => 'boolean',
            'is_service' => 'boolean',
        ];
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    public static function defaultCategories(): array
    {
        return [
            ['name' => 'Food & Restaurant',    'slug' => 'food-restaurant',    'icon' => 'bi-egg-fried',        'sort_order' => 1,  'is_service' => false],
            ['name' => 'Beauty & Hair',         'slug' => 'beauty-hair',         'icon' => 'bi-scissors',         'sort_order' => 2,  'is_service' => true],
            ['name' => 'Fashion & Clothing',    'slug' => 'fashion-clothing',    'icon' => 'bi-handbag',          'sort_order' => 3,  'is_service' => false],
            ['name' => 'Technology & Phones',   'slug' => 'technology-phones',   'icon' => 'bi-phone',            'sort_order' => 4,  'is_service' => false],
            ['name' => 'Transport & Logistics', 'slug' => 'transport-logistics', 'icon' => 'bi-truck',            'sort_order' => 5,  'is_service' => true],
            ['name' => 'Health & Wellness',     'slug' => 'health-wellness',     'icon' => 'bi-heart-pulse',      'sort_order' => 6,  'is_service' => true],
            ['name' => 'Education & Tutoring',  'slug' => 'education-tutoring',  'icon' => 'bi-book',             'sort_order' => 7,  'is_service' => true],
            ['name' => 'Home Services',         'slug' => 'home-services',       'icon' => 'bi-house-gear',       'sort_order' => 8,  'is_service' => true],
            ['name' => 'Events & Entertainment','slug' => 'events-entertainment','icon' => 'bi-music-note-beamed','sort_order' => 9,  'is_service' => true],
            ['name' => 'Finance & Insurance',   'slug' => 'finance-insurance',   'icon' => 'bi-bank',             'sort_order' => 10, 'is_service' => true],
            ['name' => 'Legal & Consulting',    'slug' => 'legal-consulting',    'icon' => 'bi-briefcase',        'sort_order' => 11, 'is_service' => true],
            ['name' => 'Other',                 'slug' => 'other',               'icon' => 'bi-grid',             'sort_order' => 99, 'is_service' => false],
        ];
    }
}

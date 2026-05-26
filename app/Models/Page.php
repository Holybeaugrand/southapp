<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    // page_type values: general | privacy | terms | help | faq
    public const TYPES = [
        'general' => 'General Page',
        'privacy' => 'Privacy Policy',
        'terms'   => 'Terms & Conditions',
        'help'    => 'Help Center',
        'faq'     => 'FAQ',
    ];

    protected $fillable = [
        'author_id', 'title', 'slug', 'content', 'excerpt',
        'meta_title', 'meta_description', 'featured_image',
        'status', 'page_type', 'show_in_nav', 'nav_order', 'published_at',
    ];

    protected $casts = [
        'show_in_nav'  => 'boolean',
        'nav_order'    => 'integer',
        'published_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getUrlAttribute(): string
    {
        return route('page.show', $this->slug);
    }

    public function getEffectiveMetaTitleAttribute(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        return $this->featured_image ? asset('storage/' . $this->featured_image) : null;
    }

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($page) {
            if (empty($page->slug)) {
                $page->slug = Str::slug($page->title);
            }
            if ($page->status === 'published' && ! $page->published_at) {
                $page->published_at = now();
            }
        });
    }
}

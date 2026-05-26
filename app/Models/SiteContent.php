<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class SiteContent extends Model
{
    protected $fillable = [
        'key', 'section', 'label', 'type', 'value', 'draft_value',
        'default_value', 'meta', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'meta'         => 'array',
            'is_published' => 'boolean',
            'sort_order'   => 'integer',
        ];
    }

    /* ---- Relationships ---- */

    public function versions(): HasMany
    {
        return $this->hasMany(SiteContentVersion::class)->latest('id');
    }

    /* ---- Scopes ---- */

    public function scopeSection($q, string $section)
    {
        return $q->where('section', $section);
    }

    public function scopeOrdered($q)
    {
        return $q->orderBy('section')->orderBy('sort_order')->orderBy('label');
    }

    /* ---- Static helpers ---- */

    public static function get(string $key, ?string $fallback = null): ?string
    {
        $all = static::allPublished();
        return $all[$key] ?? $fallback;
    }

    public static function allPublished(): array
    {
        return Cache::remember('site_contents', 300, function () {
            return static::where('is_published', true)
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    public static function sections(): array
    {
        return static::query()
            ->select('section')
            ->distinct()
            ->orderBy('section')
            ->pluck('section')
            ->toArray();
    }

    public static function clearCache(): void
    {
        Cache::forget('site_contents');
    }

    /* ---- Instance helpers ---- */

    public function hasDraft(): bool
    {
        return $this->draft_value !== null && $this->draft_value !== $this->value;
    }

    public function saveDraft(string $value): void
    {
        $this->update(['draft_value' => $value]);
    }

    public function publish(?int $userId = null, ?string $note = null): void
    {
        $newValue = $this->draft_value ?? $this->value;

        // Save version of old value
        if ($this->value !== null && $this->value !== $newValue) {
            $this->versions()->create([
                'value'      => $this->value,
                'changed_by' => $userId,
                'note'       => $note,
            ]);
        }

        $this->update([
            'value'        => $newValue,
            'draft_value'  => null,
            'is_published' => true,
        ]);

        static::clearCache();
    }

    public function rollback(int $versionId, ?int $userId = null): bool
    {
        $version = $this->versions()->find($versionId);
        if (! $version) return false;

        // Save current as version
        if ($this->value !== null) {
            $this->versions()->create([
                'value'      => $this->value,
                'changed_by' => $userId,
                'note'       => 'Before rollback to v' . $versionId,
            ]);
        }

        $this->update([
            'value'       => $version->value,
            'draft_value' => null,
        ]);

        static::clearCache();
        return true;
    }

    public function resetToDefault(?int $userId = null): void
    {
        if ($this->default_value === null) return;

        if ($this->value !== null) {
            $this->versions()->create([
                'value'      => $this->value,
                'changed_by' => $userId,
                'note'       => 'Before reset to default',
            ]);
        }

        $this->update([
            'value'       => $this->default_value,
            'draft_value' => null,
        ]);

        static::clearCache();
    }

    /* ---- Seed definitions ---- */

    public static function defaultContents(): array
    {
        return [
            // Branding
            ['key' => 'branding.site_name', 'section' => 'branding', 'label' => 'Site Name', 'type' => 'text', 'value' => 'SouthApp', 'sort_order' => 1],
            ['key' => 'branding.tagline', 'section' => 'branding', 'label' => 'Tagline', 'type' => 'text', 'value' => 'The Congolese Community Marketplace', 'sort_order' => 2],
            ['key' => 'branding.logo', 'section' => 'branding', 'label' => 'Main Logo', 'type' => 'image', 'value' => '', 'sort_order' => 3, 'meta' => ['help' => 'Upload PNG/SVG, recommended 200x60px']],
            ['key' => 'branding.favicon', 'section' => 'branding', 'label' => 'Favicon', 'type' => 'image', 'value' => '/favicon.ico', 'sort_order' => 4, 'meta' => ['help' => 'ICO or PNG, 32x32 or 64x64px']],
            ['key' => 'branding.footer_logo', 'section' => 'branding', 'label' => 'Footer Logo', 'type' => 'image', 'value' => '', 'sort_order' => 5],
            ['key' => 'branding.primary_color', 'section' => 'branding', 'label' => 'Primary Color', 'type' => 'color', 'value' => '#A62C2C', 'sort_order' => 6],
            ['key' => 'branding.footer_text', 'section' => 'branding', 'label' => 'Footer Copyright Text', 'type' => 'text', 'value' => '© 2025 SouthApp. All rights reserved.', 'sort_order' => 7],

            // Hero section
            ['key' => 'hero.title', 'section' => 'hero', 'label' => 'Hero Title', 'type' => 'text', 'value' => 'Buy & Sell in <span>Your Community</span>', 'sort_order' => 1],
            ['key' => 'hero.subtitle', 'section' => 'hero', 'label' => 'Hero Subtitle', 'type' => 'text', 'value' => 'The trusted marketplace for the Congolese community in South Africa', 'sort_order' => 2],
            ['key' => 'hero.search_placeholder', 'section' => 'hero', 'label' => 'Search Placeholder', 'type' => 'text', 'value' => 'Search phones, cars, fashion...', 'sort_order' => 3],
            ['key' => 'hero.bg_image', 'section' => 'hero', 'label' => 'Hero Background Image', 'type' => 'image', 'value' => '/images/hero-bg.jpg', 'sort_order' => 4, 'meta' => ['help' => 'Recommended 1600x800px']],
            ['key' => 'hero.cta_primary_text', 'section' => 'hero', 'label' => 'Primary CTA Text', 'type' => 'text', 'value' => 'Sell Now', 'sort_order' => 5],
            ['key' => 'hero.cta_primary_icon', 'section' => 'hero', 'label' => 'Primary CTA Icon', 'type' => 'text', 'value' => 'bi-plus-circle', 'sort_order' => 6, 'meta' => ['help' => 'Bootstrap icon class']],

            // CTA Banner
            ['key' => 'cta.title', 'section' => 'cta', 'label' => 'CTA Banner Title', 'type' => 'text', 'value' => 'Got something to sell?', 'sort_order' => 1],
            ['key' => 'cta.subtitle', 'section' => 'cta', 'label' => 'CTA Banner Subtitle', 'type' => 'text', 'value' => 'Post your listing in minutes and reach thousands of buyers', 'sort_order' => 2],
            ['key' => 'cta.button_text', 'section' => 'cta', 'label' => 'CTA Button Text', 'type' => 'text', 'value' => 'Post a Listing', 'sort_order' => 3],
            ['key' => 'cta.button_icon', 'section' => 'cta', 'label' => 'CTA Button Icon', 'type' => 'text', 'value' => 'bi-plus-circle', 'sort_order' => 4],

            // Trust section
            ['key' => 'trust.item1_icon', 'section' => 'trust', 'label' => 'Trust Item 1 Icon', 'type' => 'text', 'value' => 'bi-shield-check', 'sort_order' => 1],
            ['key' => 'trust.item1_title', 'section' => 'trust', 'label' => 'Trust Item 1 Title', 'type' => 'text', 'value' => 'Safe & Trusted', 'sort_order' => 2],
            ['key' => 'trust.item1_text', 'section' => 'trust', 'label' => 'Trust Item 1 Text', 'type' => 'text', 'value' => 'Community-verified sellers', 'sort_order' => 3],
            ['key' => 'trust.item2_icon', 'section' => 'trust', 'label' => 'Trust Item 2 Icon', 'type' => 'text', 'value' => 'bi-lightning-charge', 'sort_order' => 4],
            ['key' => 'trust.item2_title', 'section' => 'trust', 'label' => 'Trust Item 2 Title', 'type' => 'text', 'value' => 'Quick & Easy', 'sort_order' => 5],
            ['key' => 'trust.item2_text', 'section' => 'trust', 'label' => 'Trust Item 2 Text', 'type' => 'text', 'value' => 'Post in minutes', 'sort_order' => 6],
            ['key' => 'trust.item3_icon', 'section' => 'trust', 'label' => 'Trust Item 3 Icon', 'type' => 'text', 'value' => 'bi-people', 'sort_order' => 7],
            ['key' => 'trust.item3_title', 'section' => 'trust', 'label' => 'Trust Item 3 Title', 'type' => 'text', 'value' => 'Community First', 'sort_order' => 8],
            ['key' => 'trust.item3_text', 'section' => 'trust', 'label' => 'Trust Item 3 Text', 'type' => 'text', 'value' => 'Built for us, by us', 'sort_order' => 9],

            // About page
            ['key' => 'about.mission', 'section' => 'pages', 'label' => 'About - Mission Text', 'type' => 'textarea', 'value' => 'SouthApp is the trusted community marketplace built specifically for the Congolese community in South Africa. We believe in empowering our community through safe, simple, and accessible trade.', 'sort_order' => 1],
            ['key' => 'about.vision', 'section' => 'pages', 'label' => 'About - Vision Text', 'type' => 'textarea', 'value' => 'To be the leading digital bridge for Congolese entrepreneurship and community connection in Southern Africa.', 'sort_order' => 2],

            // Contact page
            ['key' => 'contact.email', 'section' => 'pages', 'label' => 'Contact Email', 'type' => 'text', 'value' => 'support@southapp.co.za', 'sort_order' => 10],
            ['key' => 'contact.phone', 'section' => 'pages', 'label' => 'Contact Phone', 'type' => 'text', 'value' => '', 'sort_order' => 11],
            ['key' => 'contact.whatsapp', 'section' => 'pages', 'label' => 'Contact WhatsApp', 'type' => 'text', 'value' => '', 'sort_order' => 12],
        ];
    }
}

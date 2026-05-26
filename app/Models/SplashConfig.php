<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SplashConfig extends Model
{
    protected $fillable = ['name', 'template', 'is_active', 'version', 'config'];

    protected $casts = [
        'config'    => 'array',
        'is_active' => 'boolean',
        'version'   => 'integer',
    ];

    public static function active(): ?self
    {
        return static::where('is_active', true)->latest()->first();
    }

    public function activate(): void
    {
        static::where('is_active', true)->update(['is_active' => false]);
        $this->update(['is_active' => true]);
    }

    // ── Built-in templates ───────────────────────────────────────────────────
    public static function templates(): array
    {
        return [
            'signature' => [
                'name'  => 'Signature',
                'label' => 'SouthApp Dark Gradient',
                'icon'  => 'bi-stars',
                'preview_from' => '#A62C2C',
                'preview_to'   => '#1F1F1F',
                'config' => static::templateSignature(),
            ],
            'ghost' => [
                'name'  => 'Ghost',
                'label' => 'Clean Minimal White',
                'icon'  => 'bi-square',
                'preview_from' => '#FAF8F6',
                'preview_to'   => '#E9E4E1',
                'config' => static::templateGhost(),
            ],
            'vivid' => [
                'name'  => 'Vivid',
                'label' => 'Bold Brand',
                'icon'  => 'bi-palette-fill',
                'preview_from' => '#A62C2C',
                'preview_to'   => '#E05252',
                'config' => static::templateVivid(),
            ],
            'flow' => [
                'name'  => 'Flow',
                'label' => '3-Screen Walkthrough',
                'icon'  => 'bi-arrow-right-square-fill',
                'preview_from' => '#A62C2C',
                'preview_to'   => '#1a1a2e',
                'config' => static::templateFlow(),
            ],
            'carbon' => [
                'name'  => 'Carbon',
                'label' => 'Enterprise Dark',
                'icon'  => 'bi-moon-stars-fill',
                'preview_from' => '#0A0A0F',
                'preview_to'   => '#1A0A0A',
                'config' => static::templateCarbon(),
            ],
            'fintech' => [
                'name'  => 'Fintech Pro',
                'label' => 'Navy Blue Finance',
                'icon'  => 'bi-bank2',
                'preview_from' => '#0A1628',
                'preview_to'   => '#162B4D',
                'config' => static::templateFintech(),
            ],
            'glass' => [
                'name'  => 'Glassmorphism',
                'label' => 'Frosted Premium',
                'icon'  => 'bi-droplet-half',
                'preview_from' => '#4F46E5',
                'preview_to'   => '#7C3AED',
                'config' => static::templateGlass(),
            ],
            'neon' => [
                'name'  => 'Neon Pulse',
                'label' => 'Dark + Vibrant Accent',
                'icon'  => 'bi-lightning-charge-fill',
                'preview_from' => '#0D0D1A',
                'preview_to'   => '#1A0D2E',
                'config' => static::templateNeon(),
            ],
            'luxury' => [
                'name'  => 'Luxury',
                'label' => 'Black & Gold',
                'icon'  => 'bi-gem',
                'preview_from' => '#0A0A0A',
                'preview_to'   => '#1A1200',
                'config' => static::templateLuxury(),
            ],
            'aurora' => [
                'name'  => 'Aurora',
                'label' => 'Green-Blue Gradient',
                'icon'  => 'bi-stars',
                'preview_from' => '#0F4C81',
                'preview_to'   => '#1A7A4A',
                'config' => static::templateAurora(),
            ],
        ];
    }

    private static function baseGlobal(bool $progressDots = false): array
    {
        return [
            'show_only_on_pwa'           => false,
            'show_only_once_per_session' => true,
            'progress_dots'              => $progressDots,
            'show_skip'                  => false,
            'safe_area'                  => true,
            'font'                       => 'Inter',
        ];
    }

    private static function baseScreen(array $overrides = []): array
    {
        return array_merge([
            'id'              => 's' . rand(1000, 9999),
            'duration'        => 2800,
            'transition_in'   => 'fade',
            'transition_out'  => 'fade',
            'bg_type'         => 'gradient',
            'bg_color'        => '#A62C2C',
            'bg_gradient_from'=> '#A62C2C',
            'bg_gradient_to'  => '#1F1F1F',
            'bg_gradient_angle' => 135,
            'bg_image'        => null,
            'logo'            => ['show' => true,  'src' => null, 'size' => 80, 'radius' => 20, 'animation' => 'zoomIn'],
            'headline'        => ['show' => true,  'text' => 'SouthApp', 'color' => '#ffffff', 'size' => 32, 'weight' => '800', 'animation' => 'fadeInUp'],
            'subheadline'     => ['show' => true,  'text' => 'Community Marketplace', 'color' => 'rgba(255,255,255,0.70)', 'size' => 16, 'weight' => '400', 'animation' => 'fadeInUp'],
            'badge'           => ['show' => false, 'text' => '', 'color' => '#fff', 'bg' => 'rgba(255,255,255,0.15)'],
            'cta'             => ['show' => false, 'text' => 'Get Started', 'style' => 'white', 'animation' => 'fadeInUp'],
        ], $overrides);
    }

    private static function templateSignature(): array
    {
        return [
            'global'  => static::baseGlobal(),
            'screens' => [static::baseScreen()],
        ];
    }

    private static function templateGhost(): array
    {
        return [
            'global'  => static::baseGlobal(),
            'screens' => [static::baseScreen([
                'bg_type'         => 'solid',
                'bg_color'        => '#FAF8F6',
                'logo'            => ['show' => true,  'src' => null, 'size' => 88, 'radius' => 22, 'animation' => 'zoomIn'],
                'headline'        => ['show' => true,  'text' => 'SouthApp', 'color' => '#1F1F1F', 'size' => 30, 'weight' => '800', 'animation' => 'fadeInUp'],
                'subheadline'     => ['show' => true,  'text' => 'Community Marketplace', 'color' => '#9A9A9A', 'size' => 15, 'weight' => '400', 'animation' => 'fadeInUp'],
            ])],
        ];
    }

    private static function templateVivid(): array
    {
        return [
            'global'  => static::baseGlobal(),
            'screens' => [static::baseScreen([
                'bg_type'         => 'gradient',
                'bg_gradient_from'=> '#A62C2C',
                'bg_gradient_to'  => '#E05252',
                'bg_gradient_angle' => 160,
                'headline'        => ['show' => true,  'text' => 'SouthApp', 'color' => '#ffffff', 'size' => 40, 'weight' => '900', 'animation' => 'zoomIn'],
                'subheadline'     => ['show' => true,  'text' => 'Your community. Your marketplace.', 'color' => 'rgba(255,255,255,0.85)', 'size' => 16, 'weight' => '500', 'animation' => 'fadeInUp'],
                'cta'             => ['show' => false,  'text' => 'Start Shopping', 'style' => 'white', 'animation' => 'fadeInUp'],
            ])],
        ];
    }

    private static function templateFlow(): array
    {
        return [
            'global'  => static::baseGlobal(true) + ['show_skip' => true],
            'screens' => [
                static::baseScreen([
                    'id'             => 's1',
                    'duration'       => 3000,
                    'bg_gradient_from' => '#A62C2C',
                    'bg_gradient_to'   => '#8B2323',
                    'headline'       => ['show' => true, 'text' => 'Welcome to SouthApp', 'color' => '#fff', 'size' => 28, 'weight' => '800', 'animation' => 'fadeInUp'],
                    'subheadline'    => ['show' => true, 'text' => 'The trusted marketplace for the Congolese community in South Africa.', 'color' => 'rgba(255,255,255,0.80)', 'size' => 15, 'weight' => '400', 'animation' => 'fadeInUp'],
                ]),
                static::baseScreen([
                    'id'             => 's2',
                    'duration'       => 3000,
                    'bg_type'        => 'solid',
                    'bg_color'       => '#FAF8F6',
                    'logo'           => ['show' => false, 'src' => null, 'size' => 80, 'radius' => 20, 'animation' => 'zoomIn'],
                    'headline'       => ['show' => true, 'text' => 'Buy & Sell Locally', 'color' => '#1F1F1F', 'size' => 28, 'weight' => '800', 'animation' => 'slideInLeft'],
                    'subheadline'    => ['show' => true, 'text' => 'Listings, businesses, groups — all in one place.', 'color' => '#6B6B6B', 'size' => 15, 'weight' => '400', 'animation' => 'fadeInUp'],
                    'badge'          => ['show' => true, 'text' => 'Community First', 'color' => '#A62C2C', 'bg' => '#FBEAEA'],
                ]),
                static::baseScreen([
                    'id'             => 's3',
                    'duration'       => 4000,
                    'bg_gradient_from' => '#1a1a2e',
                    'bg_gradient_to'   => '#A62C2C',
                    'bg_gradient_angle'=> 160,
                    'headline'       => ['show' => true, 'text' => 'Ready to Connect?', 'color' => '#fff', 'size' => 28, 'weight' => '800', 'animation' => 'fadeInUp'],
                    'subheadline'    => ['show' => true, 'text' => 'Join thousands of community members today.', 'color' => 'rgba(255,255,255,0.80)', 'size' => 15, 'weight' => '400', 'animation' => 'fadeInUp'],
                    'cta'            => ['show' => true, 'text' => "Let's Go", 'style' => 'white', 'animation' => 'fadeInUp'],
                ]),
            ],
        ];
    }

    private static function templateCarbon(): array
    {
        return [
            'global'  => static::baseGlobal(),
            'screens' => [static::baseScreen([
                'bg_type'         => 'gradient',
                'bg_gradient_from'=> '#0A0A0F',
                'bg_gradient_to'  => '#1A0A0A',
                'bg_gradient_angle' => 145,
                'logo'            => ['show' => true, 'src' => null, 'size' => 72, 'radius' => 18, 'animation' => 'fadeIn'],
                'headline'        => ['show' => true, 'text' => 'SouthApp', 'color' => '#FFFFFF', 'size' => 34, 'weight' => '700', 'animation' => 'fadeInUp'],
                'subheadline'     => ['show' => true, 'text' => 'Community Marketplace', 'color' => 'rgba(255,255,255,0.45)', 'size' => 14, 'weight' => '400', 'animation' => 'fadeInUp'],
                'badge'           => ['show' => true, 'text' => 'Est. 2024', 'color' => 'rgba(255,255,255,0.6)', 'bg' => 'rgba(255,255,255,0.07)'],
            ])],
        ];
    }

    private static function templateFintech(): array
    {
        return [
            'global'  => static::baseGlobal(),
            'screens' => [static::baseScreen([
                'bg_gradient_from'  => '#0A1628',
                'bg_gradient_to'    => '#162B4D',
                'bg_gradient_angle' => 155,
                'logo'              => ['show' => true, 'src' => null, 'size' => 76, 'radius' => 19, 'animation' => 'fadeIn'],
                'headline'          => ['show' => true, 'text' => 'SouthApp', 'color' => '#FFFFFF', 'size' => 34, 'weight' => '700', 'animation' => 'fadeInUp'],
                'subheadline'       => ['show' => true, 'text' => 'Secure. Simple. Community.', 'color' => 'rgba(180,210,255,0.75)', 'size' => 14, 'weight' => '400', 'animation' => 'fadeInUp'],
                'badge'             => ['show' => true, 'text' => 'Trusted Marketplace', 'color' => '#7EADFF', 'bg' => 'rgba(126,173,255,0.12)'],
            ])],
        ];
    }

    private static function templateGlass(): array
    {
        return [
            'global'  => static::baseGlobal(),
            'screens' => [static::baseScreen([
                'bg_gradient_from'  => '#4F46E5',
                'bg_gradient_to'    => '#7C3AED',
                'bg_gradient_angle' => 140,
                'logo'              => ['show' => true, 'src' => null, 'size' => 82, 'radius' => 24, 'animation' => 'zoomIn'],
                'headline'          => ['show' => true, 'text' => 'SouthApp', 'color' => '#FFFFFF', 'size' => 34, 'weight' => '800', 'animation' => 'fadeInUp'],
                'subheadline'       => ['show' => true, 'text' => 'Community Marketplace', 'color' => 'rgba(255,255,255,0.72)', 'size' => 15, 'weight' => '400', 'animation' => 'fadeInUp'],
                'badge'             => ['show' => true, 'text' => 'Premium Experience', 'color' => 'rgba(255,255,255,0.85)', 'bg' => 'rgba(255,255,255,0.14)'],
                'cta'               => ['show' => false, 'text' => 'Open App', 'style' => 'white', 'animation' => 'fadeInUp'],
            ])],
        ];
    }

    private static function templateNeon(): array
    {
        return [
            'global'  => static::baseGlobal(),
            'screens' => [static::baseScreen([
                'bg_gradient_from'  => '#0D0D1A',
                'bg_gradient_to'    => '#1A0D2E',
                'bg_gradient_angle' => 150,
                'logo'              => ['show' => true, 'src' => null, 'size' => 78, 'radius' => 20, 'animation' => 'zoomIn'],
                'headline'          => ['show' => true, 'text' => 'SouthApp', 'color' => '#E879F9', 'size' => 36, 'weight' => '900', 'animation' => 'fadeInUp'],
                'subheadline'       => ['show' => true, 'text' => 'Community Marketplace', 'color' => 'rgba(232,121,249,0.55)', 'size' => 14, 'weight' => '400', 'animation' => 'fadeInUp'],
                'badge'             => ['show' => true, 'text' => 'Now Available', 'color' => '#E879F9', 'bg' => 'rgba(232,121,249,0.12)'],
            ])],
        ];
    }

    private static function templateLuxury(): array
    {
        return [
            'global'  => static::baseGlobal(),
            'screens' => [static::baseScreen([
                'bg_gradient_from'  => '#0A0A0A',
                'bg_gradient_to'    => '#1A1200',
                'bg_gradient_angle' => 160,
                'logo'              => ['show' => true, 'src' => null, 'size' => 72, 'radius' => 16, 'animation' => 'fadeIn'],
                'headline'          => ['show' => true, 'text' => 'SouthApp', 'color' => '#D4AF37', 'size' => 34, 'weight' => '700', 'animation' => 'fadeInUp'],
                'subheadline'       => ['show' => true, 'text' => 'The Finest Community Marketplace', 'color' => 'rgba(212,175,55,0.55)', 'size' => 13, 'weight' => '400', 'animation' => 'fadeInUp'],
                'badge'             => ['show' => true, 'text' => '★ Premium', 'color' => '#D4AF37', 'bg' => 'rgba(212,175,55,0.10)'],
            ])],
        ];
    }

    private static function templateAurora(): array
    {
        return [
            'global'  => static::baseGlobal(),
            'screens' => [static::baseScreen([
                'bg_gradient_from'  => '#0F4C81',
                'bg_gradient_to'    => '#1A7A4A',
                'bg_gradient_angle' => 145,
                'logo'              => ['show' => true, 'src' => null, 'size' => 80, 'radius' => 22, 'animation' => 'zoomIn'],
                'headline'          => ['show' => true, 'text' => 'SouthApp', 'color' => '#FFFFFF', 'size' => 34, 'weight' => '800', 'animation' => 'fadeInUp'],
                'subheadline'       => ['show' => true, 'text' => 'Community Marketplace', 'color' => 'rgba(160,230,200,0.75)', 'size' => 15, 'weight' => '400', 'animation' => 'fadeInUp'],
                'cta'               => ['show' => false, 'text' => 'Explore', 'style' => 'white', 'animation' => 'fadeInUp'],
            ])],
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

class PwaSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static ?array $storedCache = null;

    public static function defaults(): array
    {
        return [
            // Master toggle
            'pwa_enabled'            => '1',

            // App Identity
            'app_name'               => 'SouthApp — Marketplace',
            'short_name'             => 'SouthApp',
            'description'            => 'The trusted marketplace for the Congolese community in South Africa',
            'categories'             => 'shopping,social',
            'language'               => 'en',
            'start_url'              => '/',
            'scope'                  => '/',

            // Branding & Colors
            'theme_color'            => '#A62C2C',
            'background_color'       => '#FAF8F6',
            'status_bar_style'       => 'black-translucent',

            // Display & Orientation
            'display_mode'           => 'standalone',
            'orientation'            => 'portrait',

            // Icons & Splash
            'icon_192'               => '/icons/icon-192.png',
            'icon_512'               => '/icons/icon-512.png',
            'favicon'                => '/favicon.ico',
            'apple_touch_icon'       => '/icons/icon-192.png',
            'splash_screen_enabled'  => '1',
            'splash_bg_color'        => '#A62C2C',

            // Service Worker
            'sw_enabled'             => '1',
            'sw_cache_version'       => 'v1',
            'sw_strategy'            => 'network-first',
            'sw_precache_urls'       => "/\n/css/app.css\n/offline",
            'sw_skip_waiting'        => '1',
            'sw_clients_claim'       => '1',

            // Offline Mode
            'offline_enabled'        => '1',
            'offline_page'           => '/offline',
            'offline_image_fallback' => '1',

            // Cache Management
            'cache_css'              => '1',
            'cache_js'               => '1',
            'cache_images'           => '1',
            'cache_fonts'            => '1',
            'cache_api'              => '0',
            'cache_max_age_hours'    => '24',
            'cache_max_entries'      => '100',

            // Install Prompt
            'install_prompt_enabled'     => '1',
            'install_prompt_delay_secs'  => '30',
            'install_prompt_show_banner' => '1',
            'install_prompt_pages'       => '',

            // Install Banner Customisation
            'install_banner_layout'      => 'bottom-sheet',
            'install_banner_title'       => '',
            'install_banner_subtitle'    => 'Install the app for a faster, native experience.',
            'install_banner_cta'         => 'Install',
            'install_banner_dismiss'     => 'Not Now',
            'install_cooldown_days'      => '3',
            'install_max_shows'          => '3',

            // Push Notifications
            'push_enabled'           => '1',
            'push_vapid_public'      => '',
            'push_vapid_private'     => '',

            // Performance
            'lazy_loading'           => '1',
            'preconnect_origins'     => "https://cdn.jsdelivr.net\nhttps://fonts.googleapis.com",
            'dns_prefetch'           => '1',

            // Shortcuts
            'shortcuts_enabled'      => '1',

            // Update Handling
            'auto_update_sw'         => '1',
            'update_notification'    => '1',
            'force_reload_on_update' => '0',

            // Homepage Install Section
            'home_install_enabled'   => '1',
            'home_install_title'     => 'Take SouthApp With You',
            'home_install_subtitle'  => 'Install for instant access, offline browsing, and a native experience.',
            'home_install_btn_text'  => 'Install App',
        ];
    }

    protected static function stored(): array
    {
        if (static::$storedCache !== null) {
            return static::$storedCache;
        }

        try {
            $rows = static::query()->get(['key', 'value']);
        } catch (Throwable) {
            return static::$storedCache = [];
        }

        $settings = [];
        foreach ($rows as $row) {
            $settings[$row->key] = $row->value;
        }

        return static::$storedCache = $settings;
    }

    public static function effective(): array
    {
        return array_replace(static::defaults(), static::stored());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::effective();
        return $settings[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value === null ? null : (string) $value]
        );
        static::flushCache();
    }

    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => $value === null ? null : (string) $value]
            );
        }
        static::flushCache();
    }

    public static function clearAll(): void
    {
        try {
            static::query()->delete();
        } catch (Throwable) {
        }
        static::flushCache();
    }

    public static function flushCache(): void
    {
        static::$storedCache = null;
    }

    public static function isEnabled(): bool
    {
        return static::get('pwa_enabled', '1') === '1';
    }

    /**
     * Build the full manifest array from current settings.
     */
    public static function manifest(): array
    {
        $s = static::effective();

        $manifest = [
            'name'             => $s['app_name'],
            'short_name'       => $s['short_name'],
            'description'      => $s['description'],
            'start_url'        => $s['start_url'],
            'scope'            => $s['scope'],
            'display'          => $s['display_mode'],
            'background_color' => $s['background_color'],
            'theme_color'      => $s['theme_color'],
            'orientation'      => $s['orientation'],
            'lang'             => $s['language'],
            'categories'       => array_map('trim', explode(',', $s['categories'] ?? '')),
            'icons'            => [],
        ];

        if (!empty($s['icon_192'])) {
            $manifest['icons'][] = [
                'src'     => $s['icon_192'],
                'sizes'   => '192x192',
                'type'    => 'image/png',
                'purpose' => 'any',
            ];
            $manifest['icons'][] = [
                'src'     => $s['icon_192'],
                'sizes'   => '192x192',
                'type'    => 'image/png',
                'purpose' => 'maskable',
            ];
        }

        if (!empty($s['icon_512'])) {
            $manifest['icons'][] = [
                'src'     => $s['icon_512'],
                'sizes'   => '512x512',
                'type'    => 'image/png',
                'purpose' => 'any',
            ];
            $manifest['icons'][] = [
                'src'     => $s['icon_512'],
                'sizes'   => '512x512',
                'type'    => 'image/png',
                'purpose' => 'maskable',
            ];
        }

        if ($s['shortcuts_enabled'] === '1') {
            $manifest['shortcuts'] = [
                [
                    'name'  => 'Browse Listings',
                    'url'   => '/listings',
                    'icons' => [['src' => $s['icon_192'], 'sizes' => '192x192']],
                ],
                [
                    'name'  => 'Sell an Item',
                    'url'   => '/sell',
                    'icons' => [['src' => $s['icon_192'], 'sizes' => '192x192']],
                ],
            ];
        }

        return $manifest;
    }

    /**
     * Build the service worker JavaScript from current settings.
     */
    public static function serviceWorkerJs(): string
    {
        $s = static::effective();

        $cacheName  = 'southapp-' . $s['sw_cache_version'];
        $offlineUrl = $s['offline_page'] ?: '/offline';
        $strategy   = $s['sw_strategy'];

        $precacheRaw = array_filter(array_map('trim', explode("\n", $s['sw_precache_urls'] ?? '')));
        $precacheJs  = json_encode(array_values($precacheRaw));

        $skipWaiting  = $s['sw_skip_waiting'] === '1' ? 'self.skipWaiting()' : '';
        $clientsClaim = $s['sw_clients_claim'] === '1' ? 'self.clients.claim()' : '';

        $cacheImages = $s['cache_images'] === '1';
        $offlineImageFallback = $s['offline_image_fallback'] === '1';

        $maxEntries = (int) ($s['cache_max_entries'] ?: 100);
        $maxAgeHrs  = (int) ($s['cache_max_age_hours'] ?: 24);

        $fetchStrategy = '';
        if ($strategy === 'cache-first') {
            $fetchStrategy = <<<JS
    event.respondWith(
        caches.match(event.request).then(cached => {
            if (cached) return cached;
            return fetch(event.request).then(response => {
                if (response.ok && event.request.url.startsWith(self.location.origin)) {
                    const clone = response.clone();
                    caches.open(CACHE_NAME).then(cache => cache.put(event.request, clone));
                }
                return response;
            });
        }).catch(() => {
            if (event.request.destination === 'image') return new Response('', { status: 404 });
        })
    );
JS;
        } else {
            $fetchStrategy = <<<JS
    event.respondWith(
        fetch(event.request).then(response => {
            if (response.ok && event.request.url.startsWith(self.location.origin)) {
                const clone = response.clone();
                caches.open(CACHE_NAME).then(cache => cache.put(event.request, clone));
            }
            return response;
        }).catch(() => {
            return caches.match(event.request).then(cached => {
                if (cached) return cached;
                if (event.request.destination === 'image') return new Response('', { status: 404 });
            });
        })
    );
JS;
        }

        return <<<JS
const CACHE_NAME = '{$cacheName}';
const OFFLINE_URL = '{$offlineUrl}';
const PRECACHE_URLS = {$precacheJs};

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(PRECACHE_URLS))
            .then(() => {$skipWaiting})
    );
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(
                keys.filter(key => key !== CACHE_NAME).map(key => caches.delete(key))
            )
        ).then(() => {$clientsClaim})
    );
});

self.addEventListener('fetch', event => {
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request).catch(() => caches.match(OFFLINE_URL))
        );
        return;
    }

{$fetchStrategy}
});

self.addEventListener('push', event => {
    const data = event.data ? event.data.json() : {};
    const title = data.title || 'SouthApp';
    const options = {
        body: data.body || '',
        icon: data.icon || '/icons/icon-192.png',
        badge: '/icons/icon-192.png',
        data: { url: data.url || '/' }
    };
    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', event => {
    event.notification.close();
    const url = event.notification.data.url || '/';
    event.waitUntil(clients.openWindow(url));
});
JS;
    }
}

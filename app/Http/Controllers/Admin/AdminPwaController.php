<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PwaSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPwaController extends Controller
{
    public function index()
    {
        $settings = PwaSetting::effective();
        $manifest = PwaSetting::manifest();

        $status = $this->buildStatus($settings);

        return view('admin.pwa.index', compact('settings', 'manifest', 'status'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            // Master toggle
            'pwa_enabled'            => ['required', 'in:0,1'],

            // App Identity
            'app_name'               => ['required', 'string', 'max:100'],
            'short_name'             => ['required', 'string', 'max:25'],
            'description'            => ['required', 'string', 'max:300'],
            'categories'             => ['nullable', 'string', 'max:255'],
            'language'               => ['required', 'string', 'max:10'],
            'start_url'              => ['required', 'string', 'max:255'],
            'scope'                  => ['required', 'string', 'max:255'],

            // Branding & Colors
            'theme_color'            => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'background_color'       => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'status_bar_style'       => ['required', 'in:default,black,black-translucent'],

            // Display & Orientation
            'display_mode'           => ['required', 'in:standalone,fullscreen,minimal-ui,browser'],
            'orientation'            => ['required', 'in:portrait,landscape,any'],

            // Splash
            'splash_screen_enabled'  => ['required', 'in:0,1'],
            'splash_bg_color'        => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],

            // Service Worker
            'sw_enabled'             => ['required', 'in:0,1'],
            'sw_cache_version'       => ['required', 'string', 'max:20'],
            'sw_strategy'            => ['required', 'in:network-first,cache-first'],
            'sw_precache_urls'       => ['nullable', 'string', 'max:2000'],
            'sw_skip_waiting'        => ['required', 'in:0,1'],
            'sw_clients_claim'       => ['required', 'in:0,1'],

            // Offline
            'offline_enabled'        => ['required', 'in:0,1'],
            'offline_page'           => ['required', 'string', 'max:255'],
            'offline_image_fallback' => ['required', 'in:0,1'],

            // Cache
            'cache_css'              => ['required', 'in:0,1'],
            'cache_js'               => ['required', 'in:0,1'],
            'cache_images'           => ['required', 'in:0,1'],
            'cache_fonts'            => ['required', 'in:0,1'],
            'cache_api'              => ['required', 'in:0,1'],
            'cache_max_age_hours'    => ['required', 'integer', 'min:1', 'max:720'],
            'cache_max_entries'      => ['required', 'integer', 'min:10', 'max:1000'],

            // Install Prompt
            'install_prompt_enabled'     => ['required', 'in:0,1'],
            'install_prompt_delay_secs'  => ['required', 'integer', 'min:0', 'max:300'],
            'install_prompt_show_banner' => ['required', 'in:0,1'],
            'install_prompt_pages'       => ['nullable', 'string', 'max:500'],
            'install_banner_layout'      => ['required', 'in:bottom-sheet,floating-card'],
            'install_banner_title'       => ['nullable', 'string', 'max:100'],
            'install_banner_subtitle'    => ['nullable', 'string', 'max:200'],
            'install_banner_cta'         => ['required', 'string', 'max:50'],
            'install_banner_dismiss'     => ['required', 'string', 'max:50'],
            'install_cooldown_days'      => ['required', 'integer', 'min:0', 'max:90'],
            'install_max_shows'          => ['required', 'integer', 'min:0', 'max:20'],

            // Push
            'push_enabled'           => ['required', 'in:0,1'],
            'push_vapid_public'      => ['nullable', 'string', 'max:500'],
            'push_vapid_private'     => ['nullable', 'string', 'max:500'],

            // Performance
            'lazy_loading'           => ['required', 'in:0,1'],
            'preconnect_origins'     => ['nullable', 'string', 'max:1000'],
            'dns_prefetch'           => ['required', 'in:0,1'],

            // Shortcuts & Updates
            'shortcuts_enabled'      => ['required', 'in:0,1'],
            'auto_update_sw'         => ['required', 'in:0,1'],
            'update_notification'    => ['required', 'in:0,1'],
            'force_reload_on_update' => ['required', 'in:0,1'],

            // Homepage Install Section
            'home_install_enabled'   => ['required', 'in:0,1'],
            'home_install_title'     => ['required', 'string', 'max:100'],
            'home_install_subtitle'  => ['nullable', 'string', 'max:200'],
            'home_install_btn_text'  => ['required', 'string', 'max:50'],
        ]);

        PwaSetting::setMany($data);

        // Regenerate the static sw.js and manifest.webmanifest files
        $this->regenerateFiles();

        return redirect()->route('admin.pwa.index')->with('success', 'PWA settings saved and files regenerated.');
    }

    public function uploadIcon(Request $request)
    {
        $request->validate([
            'icon_file' => ['required', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
            'icon_type' => ['required', 'in:icon_192,icon_512,favicon,apple_touch_icon'],
        ]);

        $type = $request->input('icon_type');
        $file = $request->file('icon_file');

        $publicPaths = [
            'icon_192'         => 'icons/icon-192.png',
            'icon_512'         => 'icons/icon-512.png',
            'favicon'          => 'icons/favicon.ico',
            'apple_touch_icon' => 'icons/apple-touch-icon.png',
        ];

        $relativePath = $publicPaths[$type];
        $publicDir    = public_path(dirname($relativePath));
        $fileName     = basename($relativePath);
        $finalUrl     = null;

        // Attempt 1: write directly to public/ (preferred — stable, short URLs)
        if (!is_dir($publicDir)) {
            @mkdir($publicDir, 0775, true);
        }

        if (is_writable($publicDir)) {
            $file->move($publicDir, $fileName);
            $finalUrl = '/' . $relativePath;
        } else {
            // Attempt 2: fall back to storage disk (symlinked to public/storage)
            $storagePath = \Illuminate\Support\Facades\Storage::disk('public')
                ->putFileAs('icons', $file, $fileName);

            if ($storagePath) {
                $finalUrl = '/storage/' . $storagePath;
            }
        }

        if (!$finalUrl) {
            return redirect()->route('admin.pwa.index')
                ->with('error', 'Icon upload failed — check storage permissions.');
        }

        PwaSetting::set($type, $finalUrl);
        $this->regenerateFiles();

        return redirect()->route('admin.pwa.index')
            ->with('success', ucfirst(str_replace('_', ' ', $type)) . ' uploaded and manifest regenerated.');
    }

    public function regenerate()
    {
        $this->regenerateFiles();

        return redirect()->route('admin.pwa.index')->with('success', 'Service worker and manifest regenerated from current settings.');
    }

    public function reset()
    {
        PwaSetting::clearAll();
        $this->regenerateFiles();

        return redirect()->route('admin.pwa.index')->with('success', 'PWA settings reset to defaults. Files regenerated.');
    }

    public function manifestPreview()
    {
        return response()->json(PwaSetting::manifest(), 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function swPreview()
    {
        return response(PwaSetting::serviceWorkerJs(), 200, ['Content-Type' => 'application/javascript']);
    }

    // ────────────────────────────────────────

    protected function regenerateFiles(): void
    {
        // Write manifest.webmanifest
        $manifestJson = json_encode(PwaSetting::manifest(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        file_put_contents(public_path('manifest.webmanifest'), $manifestJson . "\n");

        // Write sw.js
        file_put_contents(public_path('sw.js'), PwaSetting::serviceWorkerJs() . "\n");
    }

    protected function buildStatus(array $s): array
    {
        $checks = [];

        $checks['pwa_enabled'] = [
            'label'  => 'PWA Enabled',
            'ok'     => $s['pwa_enabled'] === '1',
            'detail' => $s['pwa_enabled'] === '1' ? 'Active' : 'Disabled',
        ];

        $checks['manifest'] = [
            'label'  => 'Web Manifest',
            'ok'     => file_exists(public_path('manifest.webmanifest')),
            'detail' => file_exists(public_path('manifest.webmanifest')) ? 'Present' : 'Missing',
        ];

        $checks['sw'] = [
            'label'  => 'Service Worker',
            'ok'     => $s['sw_enabled'] === '1' && file_exists(public_path('sw.js')),
            'detail' => $s['sw_enabled'] === '1' ? ($s['sw_strategy'] === 'cache-first' ? 'Cache-first strategy' : 'Network-first strategy') : 'Disabled',
        ];

        $checks['icons'] = [
            'label'  => 'App Icons',
            'ok'     => file_exists(public_path('icons/icon-192.png')) && file_exists(public_path('icons/icon-512.png')),
            'detail' => (file_exists(public_path('icons/icon-192.png')) ? '192px ' : '') . (file_exists(public_path('icons/icon-512.png')) ? '512px' : ''),
        ];

        $checks['offline'] = [
            'label'  => 'Offline Page',
            'ok'     => $s['offline_enabled'] === '1',
            'detail' => $s['offline_enabled'] === '1' ? $s['offline_page'] : 'Disabled',
        ];

        $checks['install'] = [
            'label'  => 'Install Prompt',
            'ok'     => $s['install_prompt_enabled'] === '1',
            'detail' => $s['install_prompt_enabled'] === '1' ? 'Enabled (' . $s['install_prompt_delay_secs'] . 's delay)' : 'Disabled',
        ];

        $checks['push'] = [
            'label'  => 'Push Notifications',
            'ok'     => $s['push_enabled'] === '1' && !empty($s['push_vapid_public']),
            'detail' => $s['push_enabled'] === '1' ? (!empty($s['push_vapid_public']) ? 'Configured' : 'VAPID keys missing') : 'Disabled',
        ];

        $checks['https'] = [
            'label'  => 'HTTPS',
            'ok'     => request()->isSecure() || str_starts_with(config('app.url', ''), 'https'),
            'detail' => request()->isSecure() ? 'Secure connection' : 'Not secure (required for PWA)',
        ];

        $checks['display'] = [
            'label'  => 'Display Mode',
            'ok'     => in_array($s['display_mode'], ['standalone', 'fullscreen']),
            'detail' => ucfirst($s['display_mode']),
        ];

        $passCount = collect($checks)->where('ok', true)->count();
        $totalCount = count($checks);

        return [
            'checks' => $checks,
            'score'  => $passCount,
            'total'  => $totalCount,
            'pct'    => $totalCount > 0 ? round(($passCount / $totalCount) * 100) : 0,
        ];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PwaSetting;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AdminLogoController extends Controller
{
    protected array $slots = [
        'main_logo' => [
            'label'      => 'Main Logo',
            'desc'       => 'Primary logo shown in the site header.',
            'hint'       => 'PNG or SVG recommended · 200×60 px',
            'source'     => 'site_content',
            'key'        => 'branding.logo',
            'icon'       => 'bi-image',
            'color'      => '#6366F1',
            'aspect'     => '3/1',
        ],
        'footer_logo' => [
            'label'      => 'Footer Logo',
            'desc'       => 'Logo displayed in the site footer.',
            'hint'       => 'PNG or SVG recommended · 180×54 px',
            'source'     => 'site_content',
            'key'        => 'branding.footer_logo',
            'icon'       => 'bi-layout-text-window-reverse',
            'color'      => '#8B5CF6',
            'aspect'     => '3/1',
        ],
        'icon_192' => [
            'label'      => 'App Icon 192×192',
            'desc'       => 'Android home screen & PWA taskbar icon.',
            'hint'       => 'PNG · exactly 192×192 px',
            'source'     => 'pwa',
            'key'        => 'icon_192',
            'icon'       => 'bi-app-indicator',
            'color'      => '#059669',
            'aspect'     => '1/1',
        ],
        'icon_512' => [
            'label'      => 'App Icon 512×512',
            'desc'       => 'Splash screen and app store listing.',
            'hint'       => 'PNG · exactly 512×512 px',
            'source'     => 'pwa',
            'key'        => 'icon_512',
            'icon'       => 'bi-grid-3x3-gap-fill',
            'color'      => '#0EA5E9',
            'aspect'     => '1/1',
        ],
        'apple_touch_icon' => [
            'label'      => 'Apple Touch Icon',
            'desc'       => 'iOS home screen icon (Safari Add-to-Home).',
            'hint'       => 'PNG · 180×180 px',
            'source'     => 'pwa',
            'key'        => 'apple_touch_icon',
            'icon'       => 'bi-apple',
            'color'      => '#374151',
            'aspect'     => '1/1',
        ],
        'favicon' => [
            'label'      => 'Favicon',
            'desc'       => 'Browser tab icon.',
            'hint'       => 'ICO or PNG · 32×32 or 64×64 px',
            'source'     => 'pwa',
            'key'        => 'favicon',
            'icon'       => 'bi-browser-chrome',
            'color'      => '#F59E0B',
            'aspect'     => '1/1',
        ],
    ];

    public function index()
    {
        $pwa     = PwaSetting::effective();
        $sc      = $this->siteContentValues();
        $current = [];

        foreach ($this->slots as $slotKey => $meta) {
            $current[$slotKey] = $meta['source'] === 'pwa'
                ? ($pwa[$meta['key']] ?? '')
                : ($sc[$meta['key']] ?? '');
        }

        return view('admin.logo.index', [
            'slots'   => $this->slots,
            'current' => $current,
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'slot'  => ['required', 'in:' . implode(',', array_keys($this->slots))],
            'image' => ['required', 'file', 'mimes:png,jpg,jpeg,webp,svg,ico', 'max:4096'],
        ]);

        $slotKey = $request->input('slot');
        $meta    = $this->slots[$slotKey];
        $file    = $request->file('image');

        $fileNames = [
            'main_logo'        => 'logo.' . $file->getClientOriginalExtension(),
            'footer_logo'      => 'logo-footer.' . $file->getClientOriginalExtension(),
            'icon_192'         => 'icon-192.png',
            'icon_512'         => 'icon-512.png',
            'apple_touch_icon' => 'apple-touch-icon.png',
            'favicon'          => 'favicon.' . ($file->getClientOriginalExtension() ?: 'ico'),
        ];

        $fileName    = $fileNames[$slotKey];
        $subDir      = in_array($slotKey, ['icon_192','icon_512','apple_touch_icon','favicon'])
                       ? 'icons'
                       : 'logos';
        $publicDir   = public_path($subDir);
        $finalUrl    = null;

        if (!is_dir($publicDir)) {
            @mkdir($publicDir, 0775, true);
        }

        if (is_writable($publicDir)) {
            $file->move($publicDir, $fileName);
            $finalUrl = '/' . $subDir . '/' . $fileName;
        } else {
            $storagePath = Storage::disk('public')->putFileAs($subDir, $file, $fileName);
            if ($storagePath) {
                $finalUrl = '/storage/' . $storagePath;
            }
        }

        if (!$finalUrl) {
            return response()->json([
                'success' => false,
                'error'   => 'Upload failed — check storage permissions.',
            ], 500);
        }

        if ($meta['source'] === 'pwa') {
            PwaSetting::set($meta['key'], $finalUrl);
            $this->regeneratePwaFiles();
        } else {
            $this->saveSiteContent($meta['key'], $finalUrl);
        }

        return response()->json([
            'success' => true,
            'url'     => $finalUrl,
            'label'   => $meta['label'],
        ]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'slot' => ['required', 'in:' . implode(',', array_keys($this->slots))],
        ]);

        $slotKey = $request->input('slot');
        $meta    = $this->slots[$slotKey];

        if ($meta['source'] === 'pwa') {
            $defaults = PwaSetting::defaults();
            PwaSetting::set($meta['key'], $defaults[$meta['key']] ?? '');
            $this->regeneratePwaFiles();
        } else {
            $this->saveSiteContent($meta['key'], '');
        }

        return response()->json(['success' => true]);
    }

    protected function siteContentValues(): array
    {
        try {
            return SiteContent::whereIn('key', ['branding.logo', 'branding.footer_logo', 'branding.favicon'])
                ->pluck('value', 'key')
                ->toArray();
        } catch (\Throwable) {
            return [];
        }
    }

    protected function saveSiteContent(string $key, string $value): void
    {
        SiteContent::where('key', $key)->update(['value' => $value, 'draft' => $value]);
        Cache::forget('site_content');
        Cache::forget('sc_' . $key);
    }

    protected function regeneratePwaFiles(): void
    {
        $manifestJson = json_encode(PwaSetting::manifest(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        @file_put_contents(public_path('manifest.webmanifest'), $manifestJson . "\n");
        @file_put_contents(public_path('sw.js'), PwaSetting::serviceWorkerJs() . "\n");
    }
}

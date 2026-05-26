@extends('layouts.admin')
@section('title', 'PWA Manager')

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="sa-badge {{ $settings['pwa_enabled'] === '1' ? 'sa-badge-success' : 'sa-badge-muted' }} mb-2">
                    {{ $settings['pwa_enabled'] === '1' ? 'PWA Active' : 'PWA Disabled' }}
                </div>
                <h1 class="mb-2">PWA Manager</h1>
                <p class="text-secondary mb-0" style="font-size:0.875rem;max-width:720px;">
                    Configure every aspect of your Progressive Web App — branding, icons, service worker, caching, install prompts, push notifications, and more. Changes here regenerate the manifest and service worker files automatically.
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <form action="{{ route('admin.pwa.regenerate') }}" method="POST">
                    @csrf
                    <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">
                        <i class="bi bi-arrow-repeat"></i> Regenerate Files
                    </button>
                </form>
                <form action="{{ route('admin.pwa.reset') }}" method="POST" onsubmit="return confirm('Reset all PWA settings to factory defaults?');">
                    @csrf
                    <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Defaults
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- PWA Readiness Score --}}
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-3">
            <div>
                <h3 class="mb-1" style="font-size:1.0625rem;">PWA Readiness Score</h3>
                <p class="text-secondary mb-0" style="font-size:0.8125rem;">{{ $status['score'] }} of {{ $status['total'] }} checks passing</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div style="width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.125rem;color:#fff;background:{{ $status['pct'] >= 80 ? 'var(--sa-success)' : ($status['pct'] >= 50 ? '#E6A817' : 'var(--sa-red)') }};">
                    {{ $status['pct'] }}%
                </div>
            </div>
        </div>
        <div class="row g-2">
            @foreach($status['checks'] as $check)
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:var(--sa-bg);border:1px solid var(--sa-border-light);">
                        <i class="bi {{ $check['ok'] ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }}" style="font-size:1.125rem;"></i>
                        <div>
                            <div style="font-weight:600;font-size:0.8125rem;">{{ $check['label'] }}</div>
                            <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $check['detail'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Navigation Tabs --}}
    <div class="sa-card mb-3" style="padding:0;">
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <div class="d-flex" style="border-bottom:2px solid var(--sa-border-light);min-width:max-content;">
                @php
                    $tabs = [
                        'identity'  => ['icon' => 'bi-app-indicator', 'label' => 'App Identity'],
                        'branding'  => ['icon' => 'bi-palette',       'label' => 'Branding'],
                        'icons'     => ['icon' => 'bi-image',         'label' => 'Icons & Splash'],
                        'sw'        => ['icon' => 'bi-gear-wide',     'label' => 'Service Worker'],
                        'offline'   => ['icon' => 'bi-wifi-off',      'label' => 'Offline'],
                        'cache'     => ['icon' => 'bi-database',      'label' => 'Cache'],
                        'install'   => ['icon' => 'bi-download',      'label' => 'Install Prompt'],
                        'push'      => ['icon' => 'bi-bell',          'label' => 'Push'],
                        'perf'      => ['icon' => 'bi-speedometer2',  'label' => 'Performance'],
                        'manifest'  => ['icon' => 'bi-file-code',     'label' => 'Manifest'],
                    ];
                @endphp
                @foreach($tabs as $tabKey => $tab)
                    <button class="pwa-tab-btn {{ $loop->first ? 'active' : '' }}" data-tab="{{ $tabKey }}" type="button" style="padding:0.875rem 1.25rem;font-size:0.8125rem;font-weight:600;border:none;background:none;color:var(--sa-text-secondary);cursor:pointer;white-space:nowrap;border-bottom:3px solid transparent;transition:all 0.2s;">
                        <i class="bi {{ $tab['icon'] }}"></i> {{ $tab['label'] }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Settings Form --}}
    <form action="{{ route('admin.pwa.update') }}" method="POST" id="pwaForm">
        @csrf
        @method('PUT')

        {{-- ═══════════════════ TAB: App Identity ═══════════════════ --}}
        <div class="pwa-tab-panel active" id="tab-identity">
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--sa-red),#8F2323);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                        <i class="bi bi-app-indicator"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">App Identity & Information</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">Name, description, and core identity of your PWA</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="sa-label mb-0">PWA Enabled</label>
                            <div class="pwa-toggle-group">
                                <select name="pwa_enabled" class="sa-input" style="max-width:140px;">
                                    <option value="1" {{ $settings['pwa_enabled'] === '1' ? 'selected' : '' }}>Enabled</option>
                                    <option value="0" {{ $settings['pwa_enabled'] === '0' ? 'selected' : '' }}>Disabled</option>
                                </select>
                            </div>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);">Master switch to enable or disable all PWA functionality</div>
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">App Name <span class="text-danger">*</span></label>
                        <input type="text" name="app_name" class="sa-input @error('app_name') is-invalid @enderror" value="{{ old('app_name', $settings['app_name']) }}" required>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Full name shown in OS app drawer and install dialogs</div>
                        @error('app_name')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Short Name <span class="text-danger">*</span></label>
                        <input type="text" name="short_name" class="sa-input @error('short_name') is-invalid @enderror" value="{{ old('short_name', $settings['short_name']) }}" required maxlength="25">
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Shown under the app icon on the home screen (max 25 chars)</div>
                        @error('short_name')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="sa-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="sa-input @error('description') is-invalid @enderror" rows="2" required>{{ old('description', $settings['description']) }}</textarea>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Used in app stores and install prompts</div>
                        @error('description')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Categories</label>
                        <input type="text" name="categories" class="sa-input" value="{{ old('categories', $settings['categories']) }}" placeholder="shopping,social">
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Comma-separated app categories</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Language</label>
                        <select name="language" class="sa-input">
                            @foreach(['en' => 'English', 'fr' => 'French', 'pt' => 'Portuguese', 'sw' => 'Swahili', 'zu' => 'Zulu', 'af' => 'Afrikaans'] as $code => $lang)
                                <option value="{{ $code }}" {{ old('language', $settings['language']) === $code ? 'selected' : '' }}>{{ $lang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Start URL</label>
                        <input type="text" name="start_url" class="sa-input" value="{{ old('start_url', $settings['start_url']) }}">
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Page loaded when the app launches</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Scope</label>
                        <input type="text" name="scope" class="sa-input" value="{{ old('scope', $settings['scope']) }}">
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Navigation scope of the PWA (usually /)</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════ TAB: Branding ═══════════════════ --}}
        <div class="pwa-tab-panel" id="tab-branding">
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#7C3AED,#4F46E5);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                        <i class="bi bi-palette"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">Branding & Appearance</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">Colors, display mode, and visual behavior of your PWA</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="sa-label">Theme Color <span class="text-danger">*</span></label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" name="theme_color" value="{{ old('theme_color', $settings['theme_color']) }}" style="width:44px;height:36px;border:1px solid var(--sa-border);border-radius:var(--sa-radius);padding:2px;cursor:pointer;">
                            <input type="text" class="sa-input" value="{{ old('theme_color', $settings['theme_color']) }}" style="flex:1;" readonly id="themeColorText">
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Browser address bar and OS UI tint color</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Background Color <span class="text-danger">*</span></label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" name="background_color" value="{{ old('background_color', $settings['background_color']) }}" style="width:44px;height:36px;border:1px solid var(--sa-border);border-radius:var(--sa-radius);padding:2px;cursor:pointer;">
                            <input type="text" class="sa-input" value="{{ old('background_color', $settings['background_color']) }}" style="flex:1;" readonly id="bgColorText">
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Splash screen and loading background color</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Splash Background</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" name="splash_bg_color" value="{{ old('splash_bg_color', $settings['splash_bg_color']) }}" style="width:44px;height:36px;border:1px solid var(--sa-border);border-radius:var(--sa-radius);padding:2px;cursor:pointer;">
                            <input type="text" class="sa-input" value="{{ old('splash_bg_color', $settings['splash_bg_color']) }}" style="flex:1;" readonly id="splashColorText">
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Splash screen background when app is loading</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Status Bar Style</label>
                        <select name="status_bar_style" class="sa-input">
                            @foreach(['default' => 'Default (white)', 'black' => 'Black', 'black-translucent' => 'Black Translucent'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('status_bar_style', $settings['status_bar_style']) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">iOS status bar appearance (Apple devices)</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Display Mode <span class="text-danger">*</span></label>
                        <select name="display_mode" class="sa-input">
                            @foreach(['standalone' => 'Standalone (App-like)', 'fullscreen' => 'Fullscreen (Immersive)', 'minimal-ui' => 'Minimal UI', 'browser' => 'Browser Tab'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('display_mode', $settings['display_mode']) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">How the app appears when launched. Standalone recommended</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Orientation</label>
                        <select name="orientation" class="sa-input">
                            @foreach(['portrait' => 'Portrait', 'landscape' => 'Landscape', 'any' => 'Any'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('orientation', $settings['orientation']) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Preferred screen orientation for the app</div>
                    </div>
                </div>

                {{-- Live Preview --}}
                <div class="mt-4 p-3 rounded" style="background:var(--sa-bg);border:1px solid var(--sa-border-light);">
                    <div style="font-weight:600;font-size:0.8125rem;margin-bottom:0.75rem;"><i class="bi bi-eye"></i> Live Branding Preview</div>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div id="previewPhone" style="width:180px;height:320px;border-radius:24px;border:3px solid #333;overflow:hidden;position:relative;background:{{ $settings['background_color'] }};">
                            <div id="previewStatusBar" style="height:28px;background:{{ $settings['theme_color'] }};display:flex;align-items:center;justify-content:center;">
                                <span style="font-size:0.625rem;color:#fff;font-weight:600;">{{ $settings['short_name'] }}</span>
                            </div>
                            <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:calc(100% - 28px);padding:1rem;">
                                @if(!empty($settings['icon_192']))
                                    <img src="{{ $settings['icon_192'] }}" alt="Icon" style="width:56px;height:56px;border-radius:14px;margin-bottom:0.75rem;box-shadow:0 2px 8px rgba(0,0,0,0.15);">
                                @endif
                                <div style="font-weight:700;font-size:0.75rem;color:#333;">{{ $settings['short_name'] }}</div>
                                <div style="font-size:0.625rem;color:#999;margin-top:0.25rem;">{{ $settings['display_mode'] }}</div>
                            </div>
                        </div>
                        <div style="flex:1;min-width:200px;">
                            <div style="font-size:0.8125rem;color:var(--sa-text-secondary);line-height:1.7;">
                                <strong>Theme Color:</strong> <span style="display:inline-block;width:12px;height:12px;border-radius:3px;background:{{ $settings['theme_color'] }};vertical-align:middle;"></span> {{ $settings['theme_color'] }}<br>
                                <strong>Background:</strong> <span style="display:inline-block;width:12px;height:12px;border-radius:3px;background:{{ $settings['background_color'] }};vertical-align:middle;border:1px solid #ddd;"></span> {{ $settings['background_color'] }}<br>
                                <strong>Display:</strong> {{ ucfirst($settings['display_mode']) }}<br>
                                <strong>Orientation:</strong> {{ ucfirst($settings['orientation']) }}<br>
                                <strong>Status Bar:</strong> {{ ucfirst(str_replace('-', ' ', $settings['status_bar_style'])) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════ TAB: Icons & Splash ═══════════════════ --}}
        <div class="pwa-tab-panel" id="tab-icons">
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#059669,#10B981);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                        <i class="bi bi-image"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">Icons, Favicon & Splash Screen</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">Upload icons that represent your app on home screens and launch</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    @foreach([
                        ['key' => 'icon_192', 'label' => 'App Icon 192×192', 'desc' => 'Required. Used on Android home screen and taskbar.', 'size' => '192×192px PNG'],
                        ['key' => 'icon_512', 'label' => 'App Icon 512×512', 'desc' => 'Required. Used for splash screen and app store.', 'size' => '512×512px PNG'],
                        ['key' => 'favicon', 'label' => 'Favicon', 'desc' => 'Browser tab icon. ICO or PNG.', 'size' => '32×32px or 64×64px'],
                        ['key' => 'apple_touch_icon', 'label' => 'Apple Touch Icon', 'desc' => 'iOS home screen icon.', 'size' => '180×180px PNG'],
                    ] as $icon)
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 rounded text-center" style="border:2px dashed var(--sa-border);background:var(--sa-bg);">
                                @if(!empty($settings[$icon['key']]) && file_exists(public_path(ltrim($settings[$icon['key']], '/'))))
                                    <img src="{{ $settings[$icon['key']] }}" alt="{{ $icon['label'] }}" style="width:64px;height:64px;border-radius:14px;margin-bottom:0.75rem;box-shadow:0 2px 6px rgba(0,0,0,0.1);">
                                @else
                                    <div style="width:64px;height:64px;border-radius:14px;background:var(--sa-border-light);margin:0 auto 0.75rem;display:flex;align-items:center;justify-content:center;">
                                        <i class="bi bi-image text-secondary" style="font-size:1.5rem;"></i>
                                    </div>
                                @endif
                                <div style="font-weight:600;font-size:0.8125rem;">{{ $icon['label'] }}</div>
                                <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-bottom:0.75rem;">{{ $icon['size'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-3 rounded" style="background:var(--sa-bg);border:1px solid var(--sa-border-light);">
                    <div style="font-weight:600;font-size:0.875rem;margin-bottom:0.75rem;"><i class="bi bi-upload"></i> Upload New Icon</div>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="sa-label">Icon Type</label>
                            <select name="icon_type" class="sa-input" form="iconUploadForm">
                                <option value="icon_192">App Icon 192×192</option>
                                <option value="icon_512">App Icon 512×512</option>
                                <option value="favicon">Favicon</option>
                                <option value="apple_touch_icon">Apple Touch Icon</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="sa-label">Image File</label>
                            <input type="file" name="icon_file" class="sa-input" accept="image/png,image/jpeg,image/svg+xml,image/webp,image/x-icon" form="iconUploadForm">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="sa-btn sa-btn-red w-100" form="iconUploadForm">
                                <i class="bi bi-upload"></i> Upload
                            </button>
                        </div>
                    </div>
                </div>

                <div class="sa-divider"></div>

                <h4 style="font-size:0.9375rem;margin-bottom:0.75rem;">Splash Screen</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Splash Screen Enabled</label>
                            <select name="splash_screen_enabled" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['splash_screen_enabled'] === '1' ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ $settings['splash_screen_enabled'] === '0' ? 'selected' : '' }}>Disabled</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Show branded loading screen when app starts</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════ TAB: Service Worker ═══════════════════ --}}
        <div class="pwa-tab-panel" id="tab-sw">
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#D97706,#F59E0B);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                        <i class="bi bi-gear-wide"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">Service Worker Configuration</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">Control how the service worker caches and serves content</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Service Worker</label>
                            <select name="sw_enabled" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['sw_enabled'] === '1' ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ $settings['sw_enabled'] === '0' ? 'selected' : '' }}>Disabled</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Master switch for the service worker</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Cache Version</label>
                        <input type="text" name="sw_cache_version" class="sa-input" value="{{ old('sw_cache_version', $settings['sw_cache_version']) }}" placeholder="v1">
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Change this to force a cache refresh for all users</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Caching Strategy</label>
                        <select name="sw_strategy" class="sa-input">
                            <option value="network-first" {{ $settings['sw_strategy'] === 'network-first' ? 'selected' : '' }}>Network First (Recommended)</option>
                            <option value="cache-first" {{ $settings['sw_strategy'] === 'cache-first' ? 'selected' : '' }}>Cache First (Faster)</option>
                        </select>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">How the SW fetches resources</div>
                    </div>
                    <div class="col-12">
                        <label class="sa-label">Pre-cache URLs</label>
                        <textarea name="sw_precache_urls" class="sa-input" rows="4" style="font-family:monospace;font-size:0.8125rem;">{{ old('sw_precache_urls', $settings['sw_precache_urls']) }}</textarea>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">One URL per line. These are cached immediately when the SW installs</div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Skip Waiting</label>
                            <select name="sw_skip_waiting" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['sw_skip_waiting'] === '1' ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $settings['sw_skip_waiting'] === '0' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Activate new SW immediately on install</div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Clients Claim</label>
                            <select name="sw_clients_claim" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['sw_clients_claim'] === '1' ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $settings['sw_clients_claim'] === '0' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Take control of all open tabs immediately</div>
                    </div>
                </div>

                <div class="sa-divider"></div>

                <h4 style="font-size:0.9375rem;margin-bottom:0.75rem;">Update Handling</h4>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Auto-Update SW</label>
                            <select name="auto_update_sw" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['auto_update_sw'] === '1' ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $settings['auto_update_sw'] === '0' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Automatically check for SW updates</div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Update Notification</label>
                            <select name="update_notification" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['update_notification'] === '1' ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $settings['update_notification'] === '0' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Notify users when a new version is available</div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Force Reload on Update</label>
                            <select name="force_reload_on_update" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['force_reload_on_update'] === '1' ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $settings['force_reload_on_update'] === '0' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Auto-reload page when SW updates</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════ TAB: Offline ═══════════════════ --}}
        <div class="pwa-tab-panel" id="tab-offline">
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#6366F1,#818CF8);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                        <i class="bi bi-wifi-off"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">Offline Mode Settings</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">Configure offline behavior and fallback content</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Offline Mode</label>
                            <select name="offline_enabled" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['offline_enabled'] === '1' ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ $settings['offline_enabled'] === '0' ? 'selected' : '' }}>Disabled</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Show a custom page when user is offline</div>
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Offline Fallback Page</label>
                        <input type="text" name="offline_page" class="sa-input" value="{{ old('offline_page', $settings['offline_page']) }}" placeholder="/offline">
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">URL shown when a page is requested and user is offline</div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Offline Image Fallback</label>
                            <select name="offline_image_fallback" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['offline_image_fallback'] === '1' ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ $settings['offline_image_fallback'] === '0' ? 'selected' : '' }}>Disabled</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Return a placeholder for unavailable images</div>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded" style="background:var(--sa-bg);border:1px solid var(--sa-border-light);">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-info-circle text-primary" style="font-size:1.25rem;margin-top:2px;"></i>
                        <div>
                            <strong style="font-size:0.875rem;">Offline Page Best Practices</strong>
                            <p class="mb-0 text-secondary" style="font-size:0.8125rem;margin-top:0.25rem;">The offline page should be a simple, lightweight page that loads entirely from cache. It should inform users they are offline and suggest reconnecting. Ensure the offline URL is included in the pre-cache URLs above.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════ TAB: Cache ═══════════════════ --}}
        <div class="pwa-tab-panel" id="tab-cache">
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#0891B2,#06B6D4);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                        <i class="bi bi-database"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">Cache Management</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">Control which assets are cached and for how long</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-3 col-6">
                        <div class="p-3 rounded text-center" style="background:var(--sa-bg);border:1px solid var(--sa-border-light);">
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                <i class="bi bi-filetype-css" style="font-size:1.25rem;color:var(--sa-red);"></i>
                                <strong style="font-size:0.875rem;">CSS</strong>
                            </div>
                            <select name="cache_css" class="sa-input">
                                <option value="1" {{ $settings['cache_css'] === '1' ? 'selected' : '' }}>Cache</option>
                                <option value="0" {{ $settings['cache_css'] === '0' ? 'selected' : '' }}>Skip</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-3 rounded text-center" style="background:var(--sa-bg);border:1px solid var(--sa-border-light);">
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                <i class="bi bi-filetype-js" style="font-size:1.25rem;color:#F59E0B;"></i>
                                <strong style="font-size:0.875rem;">JavaScript</strong>
                            </div>
                            <select name="cache_js" class="sa-input">
                                <option value="1" {{ $settings['cache_js'] === '1' ? 'selected' : '' }}>Cache</option>
                                <option value="0" {{ $settings['cache_js'] === '0' ? 'selected' : '' }}>Skip</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-3 rounded text-center" style="background:var(--sa-bg);border:1px solid var(--sa-border-light);">
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                <i class="bi bi-image" style="font-size:1.25rem;color:#10B981;"></i>
                                <strong style="font-size:0.875rem;">Images</strong>
                            </div>
                            <select name="cache_images" class="sa-input">
                                <option value="1" {{ $settings['cache_images'] === '1' ? 'selected' : '' }}>Cache</option>
                                <option value="0" {{ $settings['cache_images'] === '0' ? 'selected' : '' }}>Skip</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-3 rounded text-center" style="background:var(--sa-bg);border:1px solid var(--sa-border-light);">
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                <i class="bi bi-fonts" style="font-size:1.25rem;color:#8B5CF6;"></i>
                                <strong style="font-size:0.875rem;">Fonts</strong>
                            </div>
                            <select name="cache_fonts" class="sa-input">
                                <option value="1" {{ $settings['cache_fonts'] === '1' ? 'selected' : '' }}>Cache</option>
                                <option value="0" {{ $settings['cache_fonts'] === '0' ? 'selected' : '' }}>Skip</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Cache API Requests</label>
                            <select name="cache_api" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['cache_api'] === '1' ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $settings['cache_api'] === '0' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Cache AJAX/API responses (use with caution)</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Max Cache Age (hours)</label>
                        <input type="number" name="cache_max_age_hours" class="sa-input" value="{{ old('cache_max_age_hours', $settings['cache_max_age_hours']) }}" min="1" max="720">
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">How long cached assets remain valid</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Max Cache Entries</label>
                        <input type="number" name="cache_max_entries" class="sa-input" value="{{ old('cache_max_entries', $settings['cache_max_entries']) }}" min="10" max="1000">
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Maximum number of items to cache</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════ TAB: Install Prompt ═══════════════════ --}}
        <div class="pwa-tab-panel" id="tab-install">

            {{-- Trigger settings --}}
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#DB2777,#EC4899);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                        <i class="bi bi-download"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">Install Prompt — Trigger Settings</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">Control when and how often the install prompt appears</p>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="sa-label">Install Prompt</label>
                        <select name="install_prompt_enabled" class="sa-input">
                            <option value="1" {{ ($settings['install_prompt_enabled']??'1') === '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ ($settings['install_prompt_enabled']??'1') === '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Show Install Banner</label>
                        <select name="install_prompt_show_banner" class="sa-input">
                            <option value="1" {{ ($settings['install_prompt_show_banner']??'1') === '1' ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ ($settings['install_prompt_show_banner']??'1') === '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Delay Before Showing</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" name="install_prompt_delay_secs" class="sa-input"
                                   value="{{ old('install_prompt_delay_secs', $settings['install_prompt_delay_secs'] ?? 30) }}"
                                   min="0" max="300" style="width:90px;">
                            <span style="font-size:0.8125rem;color:var(--sa-text-muted);">seconds</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Cooldown After Dismiss</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" name="install_cooldown_days" class="sa-input"
                                   value="{{ old('install_cooldown_days', $settings['install_cooldown_days'] ?? 3) }}"
                                   min="0" max="90" style="width:90px;">
                            <span style="font-size:0.8125rem;color:var(--sa-text-muted);">days</span>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">0 = always re-show</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Max Times to Show</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" name="install_max_shows" class="sa-input"
                                   value="{{ old('install_max_shows', $settings['install_max_shows'] ?? 3) }}"
                                   min="0" max="20" style="width:90px;">
                            <span style="font-size:0.8125rem;color:var(--sa-text-muted);">times</span>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">0 = no limit</div>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Show on Pages</label>
                        <input type="text" name="install_prompt_pages" class="sa-input"
                               value="{{ old('install_prompt_pages', $settings['install_prompt_pages'] ?? '') }}"
                               placeholder="home,listings (empty = everywhere)">
                    </div>
                </div>
            </div>

            {{-- Banner design --}}
            <div class="sa-card sa-card-body mb-3">
                <h3 class="mb-3" style="font-size:1.0625rem;"><i class="bi bi-palette" style="color:var(--sa-red);"></i> Banner Customisation</h3>
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="sa-label">Banner Layout</label>
                                <select name="install_banner_layout" class="sa-input" id="ipLayoutSel" onchange="updateIPPreview()">
                                    <option value="bottom-sheet" {{ ($settings['install_banner_layout']??'bottom-sheet')==='bottom-sheet'?'selected':'' }}>Bottom Sheet</option>
                                    <option value="floating-card" {{ ($settings['install_banner_layout']??'bottom-sheet')==='floating-card'?'selected':'' }}>Floating Card</option>
                                </select>
                                <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Bottom sheet slides up; floating card appears in corner</div>
                            </div>
                            <div class="col-md-6">
                                <label class="sa-label">Banner Title</label>
                                <input type="text" name="install_banner_title" class="sa-input"
                                       value="{{ old('install_banner_title', $settings['install_banner_title'] ?? '') }}"
                                       placeholder="{{ $settings['short_name'] ?? 'SouthApp' }} (default)"
                                       oninput="updateIPPreview()">
                                <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Leave empty to use app short name</div>
                            </div>
                            <div class="col-12">
                                <label class="sa-label">Banner Subtitle</label>
                                <input type="text" name="install_banner_subtitle" class="sa-input"
                                       value="{{ old('install_banner_subtitle', $settings['install_banner_subtitle'] ?? 'Install the app for a faster, native experience.') }}"
                                       oninput="updateIPPreview()">
                            </div>
                            <div class="col-md-6">
                                <label class="sa-label">Install Button Text</label>
                                <input type="text" name="install_banner_cta" class="sa-input"
                                       value="{{ old('install_banner_cta', $settings['install_banner_cta'] ?? 'Install') }}"
                                       maxlength="50" oninput="updateIPPreview()">
                            </div>
                            <div class="col-md-6">
                                <label class="sa-label">Dismiss Button Text</label>
                                <input type="text" name="install_banner_dismiss" class="sa-input"
                                       value="{{ old('install_banner_dismiss', $settings['install_banner_dismiss'] ?? 'Not Now') }}"
                                       maxlength="50" oninput="updateIPPreview()">
                            </div>
                        </div>
                    </div>

                    {{-- Live banner preview --}}
                    <div class="col-lg-5">
                        <label class="sa-label">Preview</label>
                        <div style="background:#E8E4E0;border-radius:var(--sa-radius);padding:1.25rem;min-height:180px;position:relative;overflow:hidden;">
                            <div style="font-size:0.6875rem;color:#888;margin-bottom:0.75rem;text-align:center;">App content area</div>
                            <div id="ipPreviewMount"></div>
                        </div>
                        <p style="font-size:0.7rem;color:var(--sa-text-muted);margin-top:0.375rem;text-align:center;">Updates as you type</p>
                    </div>
                </div>
            </div>

            {{-- Homepage Install Section --}}
            <div class="sa-card sa-card-body mb-3">
                <h3 class="mb-3" style="font-size:1.0625rem;"><i class="bi bi-house-door" style="color:var(--sa-red);"></i> Homepage Install Section</h3>
                <p style="font-size:0.8125rem;color:var(--sa-text-muted);margin-bottom:1.25rem;">
                    A premium install section displayed at the bottom of the homepage on mobile and tablet devices.
                    Hidden automatically when the app is already installed or on desktop screens.
                </p>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="sa-label">Show Section</label>
                        <select name="home_install_enabled" class="sa-input">
                            <option value="1" {{ ($settings['home_install_enabled']??'1') === '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ ($settings['home_install_enabled']??'1') === '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="sa-label">Section Title</label>
                        <input type="text" name="home_install_title" class="sa-input" maxlength="100"
                               value="{{ old('home_install_title', $settings['home_install_title'] ?? 'Take SouthApp With You') }}">
                    </div>
                    <div class="col-md-8">
                        <label class="sa-label">Subtitle</label>
                        <input type="text" name="home_install_subtitle" class="sa-input" maxlength="200"
                               value="{{ old('home_install_subtitle', $settings['home_install_subtitle'] ?? 'Install for instant access, offline browsing, and a native experience.') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Button Text</label>
                        <input type="text" name="home_install_btn_text" class="sa-input" maxlength="50"
                               value="{{ old('home_install_btn_text', $settings['home_install_btn_text'] ?? 'Install App') }}">
                    </div>
                </div>
            </div>

            {{-- Shortcuts --}}
            <div class="sa-card sa-card-body mb-3">
                <h3 class="mb-3" style="font-size:1.0625rem;"><i class="bi bi-grid-3x3" style="color:var(--sa-red);"></i> App Shortcuts</h3>
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-weight:600;font-size:0.875rem;">Long-press shortcuts on home screen</div>
                        <div style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-top:0.25rem;">
                            Browse Listings &amp; Sell an Item shortcuts in the manifest
                        </div>
                    </div>
                    <select name="shortcuts_enabled" class="sa-input" style="max-width:140px;">
                        <option value="1" {{ ($settings['shortcuts_enabled']??'1') === '1' ? 'selected' : '' }}>Enabled</option>
                        <option value="0" {{ ($settings['shortcuts_enabled']??'1') === '0' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>
            </div>

        </div>

        @push('scripts')
        <script>
        function updateIPPreview() {
            var layout  = document.getElementById('ipLayoutSel')?.value || 'bottom-sheet';
            var title   = document.querySelector('[name="install_banner_title"]')?.value || '{{ $settings['short_name'] ?? 'SouthApp' }}';
            var sub     = document.querySelector('[name="install_banner_subtitle"]')?.value || '';
            var cta     = document.querySelector('[name="install_banner_cta"]')?.value || 'Install';
            var dim     = document.querySelector('[name="install_banner_dismiss"]')?.value || 'Not Now';
            var logo    = '{{ $settings['icon_192'] ?? '/icons/icon-192.png' }}';
            var mount   = document.getElementById('ipPreviewMount');
            if (!mount) return;
            if (!title) title = '{{ $settings['short_name'] ?? 'SouthApp' }}';

            if (layout === 'floating-card') {
                mount.innerHTML =
                    '<div style="background:var(--sa-card);border-radius:var(--sa-radius);box-shadow:var(--sa-shadow-md);padding:0.75rem;display:flex;align-items:center;gap:0.625rem;">' +
                    '<img src="'+logo+'" style="width:40px;height:40px;border-radius:10px;object-fit:cover;" onerror="this.style.display=\'none\'">' +
                    '<div style="flex:1;min-width:0;">' +
                    '<div style="font-weight:700;font-size:0.8125rem;color:var(--sa-text);">'+esc(title)+'</div>' +
                    '<div style="font-size:0.6875rem;color:var(--sa-text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">'+esc(sub)+'</div>' +
                    '</div>' +
                    '<button style="padding:0.375rem 0.75rem;background:var(--sa-red);color:#fff;border:none;border-radius:var(--sa-radius-sm);font-size:0.75rem;font-weight:700;">'+esc(cta)+'</button>' +
                    '<button style="background:none;border:none;color:var(--sa-text-muted);font-size:1rem;cursor:pointer;padding:0 0.25rem;">×</button>' +
                    '</div>';
            } else {
                mount.innerHTML =
                    '<div style="background:var(--sa-card);border-radius:var(--sa-radius-lg) var(--sa-radius-lg) 0 0;box-shadow:var(--sa-shadow-lg);padding:1rem;position:absolute;bottom:0;left:0;right:0;">' +
                    '<div style="width:36px;height:4px;background:var(--sa-border);border-radius:2px;margin:0 auto 0.875rem;"></div>' +
                    '<div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.875rem;">' +
                    '<img src="'+logo+'" style="width:48px;height:48px;border-radius:12px;object-fit:cover;" onerror="this.style.display=\'none\'">' +
                    '<div style="flex:1;min-width:0;">' +
                    '<div style="font-weight:700;font-size:0.9375rem;color:var(--sa-text);">'+esc(title)+'</div>' +
                    '<div style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-top:1px;">'+esc(sub)+'</div>' +
                    '</div></div>' +
                    '<div style="display:flex;gap:0.5rem;">' +
                    '<button style="flex:1;padding:0.625rem;background:var(--sa-red);color:#fff;border:none;border-radius:var(--sa-radius-sm);font-weight:700;font-size:0.875rem;">'+esc(cta)+'</button>' +
                    '<button style="flex:1;padding:0.625rem;background:var(--sa-bg);color:var(--sa-text-secondary);border:1px solid var(--sa-border);border-radius:var(--sa-radius-sm);font-size:0.875rem;">'+esc(dim)+'</button>' +
                    '</div></div>';
            }
        }
        function esc(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
        updateIPPreview();
        </script>
        @endpush

        {{-- ═══════════════════ TAB: Push Notifications ═══════════════════ --}}
        <div class="pwa-tab-panel" id="tab-push">
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#DC2626,#EF4444);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                        <i class="bi bi-bell"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">Push Notification Configuration</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">Enable and configure Web Push for re-engaging users</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Push Notifications</label>
                            <select name="push_enabled" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['push_enabled'] === '1' ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ $settings['push_enabled'] === '0' ? 'selected' : '' }}>Disabled</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Master switch for push notifications</div>
                    </div>
                    <div class="col-12">
                        <label class="sa-label">VAPID Public Key</label>
                        <textarea name="push_vapid_public" class="sa-input" rows="2" style="font-family:monospace;font-size:0.75rem;">{{ old('push_vapid_public', $settings['push_vapid_public']) }}</textarea>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Public key for Web Push VAPID authentication</div>
                    </div>
                    <div class="col-12">
                        <label class="sa-label">VAPID Private Key</label>
                        <textarea name="push_vapid_private" class="sa-input" rows="2" style="font-family:monospace;font-size:0.75rem;">{{ old('push_vapid_private', $settings['push_vapid_private']) }}</textarea>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Private key — keep this secret. Never share publicly</div>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded" style="background:var(--sa-bg);border:1px solid var(--sa-border-light);">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-key text-warning" style="font-size:1.25rem;margin-top:2px;"></i>
                        <div>
                            <strong style="font-size:0.875rem;">Generating VAPID Keys</strong>
                            <p class="mb-0 text-secondary" style="font-size:0.8125rem;margin-top:0.25rem;">
                                Generate VAPID keys using: <code>npx web-push generate-vapid-keys</code> or an online VAPID key generator. Both keys are required for push notifications to work.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════ TAB: Performance ═══════════════════ --}}
        <div class="pwa-tab-panel" id="tab-perf">
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#059669,#34D399);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">Performance & Optimization</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">Speed up loading and improve perceived performance</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">Lazy Loading</label>
                            <select name="lazy_loading" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['lazy_loading'] === '1' ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ $settings['lazy_loading'] === '0' ? 'selected' : '' }}>Disabled</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Defer loading off-screen images</div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <label class="sa-label mb-0">DNS Prefetch</label>
                            <select name="dns_prefetch" class="sa-input" style="max-width:140px;">
                                <option value="1" {{ $settings['dns_prefetch'] === '1' ? 'selected' : '' }}>Enabled</option>
                                <option value="0" {{ $settings['dns_prefetch'] === '0' ? 'selected' : '' }}>Disabled</option>
                            </select>
                        </div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Pre-resolve DNS for external origins</div>
                    </div>
                    <div class="col-12">
                        <label class="sa-label">Preconnect Origins</label>
                        <textarea name="preconnect_origins" class="sa-input" rows="3" style="font-family:monospace;font-size:0.8125rem;">{{ old('preconnect_origins', $settings['preconnect_origins']) }}</textarea>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">One origin per line. Browser pre-connects for faster loading (e.g. https://cdn.jsdelivr.net)</div>
                    </div>
                </div>

                <div class="sa-divider"></div>

                <h4 style="font-size:0.9375rem;margin-bottom:0.75rem;">Compatibility Checklist</h4>
                <div class="row g-2">
                    @php
                        $compat = [
                            ['Chrome / Edge',   'bi-browser-chrome',  true,  'Full PWA support including install prompt'],
                            ['Firefox',          'bi-browser-firefox', true,  'Service worker and caching supported'],
                            ['Safari / iOS',     'bi-browser-safari',  true,  'PWA support via Add to Home Screen'],
                            ['Samsung Internet', 'bi-phone',           true,  'Full PWA support'],
                        ];
                    @endphp
                    @foreach($compat as [$browser, $icon, $supported, $note])
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:var(--sa-bg);border:1px solid var(--sa-border-light);">
                                <i class="bi {{ $icon }}" style="font-size:1.25rem;color:{{ $supported ? 'var(--sa-success)' : 'var(--sa-text-muted)' }};"></i>
                                <div>
                                    <div style="font-weight:600;font-size:0.8125rem;">{{ $browser }}</div>
                                    <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $note }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ═══════════════════ TAB: Manifest Preview ═══════════════════ --}}
        <div class="pwa-tab-panel" id="tab-manifest">
            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#374151,#6B7280);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.125rem;">
                        <i class="bi bi-file-code"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">Manifest & Service Worker Preview</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">Review the generated output files</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-lg-6">
                        <div style="font-weight:600;font-size:0.875rem;margin-bottom:0.5rem;"><i class="bi bi-file-earmark-code"></i> manifest.webmanifest</div>
                        <pre style="background:#1E293B;color:#E2E8F0;padding:1rem;border-radius:var(--sa-radius);font-size:0.75rem;max-height:400px;overflow:auto;line-height:1.6;"><code>{{ json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                    </div>
                    <div class="col-lg-6">
                        <div style="font-weight:600;font-size:0.875rem;margin-bottom:0.5rem;"><i class="bi bi-file-earmark-code"></i> sw.js</div>
                        <pre style="background:#1E293B;color:#E2E8F0;padding:1rem;border-radius:var(--sa-radius);font-size:0.75rem;max-height:400px;overflow:auto;line-height:1.6;"><code>// Cache: southapp-{{ $settings['sw_cache_version'] }}
// Strategy: {{ $settings['sw_strategy'] }}
// Skip Waiting: {{ $settings['sw_skip_waiting'] === '1' ? 'Yes' : 'No' }}
// Clients Claim: {{ $settings['sw_clients_claim'] === '1' ? 'Yes' : 'No' }}
// Pre-cached URLs: {{ count(array_filter(explode("\n", $settings['sw_precache_urls'] ?? ''))) }} files

// Full SW is auto-generated at /sw.js
// Use "Regenerate Files" to rebuild</code></pre>
                        <div class="d-flex gap-2 mt-2">
                            <a href="/manifest.webmanifest" target="_blank" class="sa-btn sa-btn-outline sa-btn-sm">
                                <i class="bi bi-box-arrow-up-right"></i> View Manifest
                            </a>
                            <a href="/sw.js" target="_blank" class="sa-btn sa-btn-outline sa-btn-sm">
                                <i class="bi bi-box-arrow-up-right"></i> View SW
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Save Button (persistent) --}}
        <div class="sa-card sa-card-body">
            <div class="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
                <p class="text-secondary mb-0" style="font-size:0.8125rem;">
                    Saving will regenerate <code>manifest.webmanifest</code> and <code>sw.js</code> in your public directory. Users will receive the updated files on their next visit.
                </p>
                <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">
                    <i class="bi bi-save2"></i> Save PWA Settings
                </button>
            </div>
        </div>
    </form>

    {{-- Icon Upload Form (separate) --}}
    <form id="iconUploadForm" action="{{ route('admin.pwa.upload-icon') }}" method="POST" enctype="multipart/form-data" style="display:none;">
        @csrf
    </form>

    {{-- ══ Splash Builder — always visible below the settings ══ --}}
    <div id="splash-builder-section" style="margin-top:1.5rem;">
        @include('admin.pwa._splash-tab')
    </div>

</div>

@push('scripts')
<script>
(function() {
    // Tab navigation
    const tabs = document.querySelectorAll('.pwa-tab-btn');
    const panels = document.querySelectorAll('.pwa-tab-panel');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            panels.forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            const panel = document.getElementById('tab-' + tab.dataset.tab);
            if (panel) panel.classList.add('active');
        });
    });

    // Color picker sync
    document.querySelectorAll('input[type="color"]').forEach(picker => {
        picker.addEventListener('input', function() {
            const textInput = this.nextElementSibling;
            if (textInput) textInput.value = this.value;
        });
    });

    // Scroll to splash builder if hash present
    if (window.location.hash === '#splash' || window.location.search.includes('splash_id')) {
        const s = document.getElementById('splash-builder-section');
        if (s) setTimeout(() => s.scrollIntoView({ behavior: 'smooth', block: 'start' }), 200);
    }
})();
</script>
@endpush

@endsection

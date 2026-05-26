<!DOCTYPE html>
@php use App\Models\PwaSetting; $pwa = PwaSetting::effective(); @endphp
<html lang="{{ $pwa['language'] ?? 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ $pwa['theme_color'] ?? '#A62C2C' }}">
    <meta name="background-color" content="{{ $pwa['background_color'] ?? '#FAF8F6' }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="{{ str_replace('_', '-', $pwa['status_bar_style'] ?? 'black-translucent') }}">
    <meta name="apple-mobile-web-app-title" content="{{ $pwa['short_name'] ?? 'SouthApp' }}">
    <title>@yield('title', $pwa['short_name'] ?? 'SouthApp') — {{ str_replace(' — ', ' ', $pwa['app_name'] ?? 'Marketplace') }}</title>
    <meta name="description" content="@yield('description', $pwa['description'] ?? 'The trusted marketplace for the Congolese community in South Africa. Buy, sell, and connect.')">
    @if(PwaSetting::isEnabled())
        <link rel="manifest" href="/manifest.webmanifest">
        <link rel="icon" href="{{ $pwa['favicon'] ?? '/favicon.ico' }}">
        <link rel="apple-touch-icon" href="{{ $pwa['apple_touch_icon'] ?? ($pwa['icon_192'] ?? '/icons/icon-192.png') }}">
        @if($pwa['dns_prefetch'] === '1')
            @foreach(array_filter(explode("\n", $pwa['preconnect_origins'] ?? '')) as $origin)
                <link rel="preconnect" href="{{ trim($origin) }}" crossorigin>
                <link rel="dns-prefetch" href="{{ trim($origin) }}">
            @endforeach
        @endif
    @else
        <link rel="icon" href="/favicon.ico">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="/css/app.css?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
    @if(\App\Models\ThemeSetting::isCustomized())
    <style>{!! \App\Models\ThemeSetting::cssVarsInline() !!}</style>
    @endif
    @if(\App\Models\AdSetting::get('ads_enabled', '0') === '1' && \App\Models\AdSetting::get('adsense_client_id'))
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ \App\Models\AdSetting::get('adsense_client_id') }}" crossorigin="anonymous"></script>
    @endif
    @stack('styles')
</head>
<body class="@yield('body-class')">
    @php
        $hideBottomNav = request()->routeIs('otp.*', 'login', 'register', 'password.request', 'password.reset');
        $donationSettings = \App\Models\DonationSetting::publicConfig();
    @endphp

    @hasSection('custom-header')
        @yield('custom-header')
    @else
        @include('components.header', ['donationSettings' => $donationSettings])
    @endif

    @if(session('success'))
        <div class="sa-page mt-2">
            <div class="sa-alert sa-alert-success">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="sa-page mt-2">
            <div class="sa-alert sa-alert-danger">
                <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="sa-page mt-2">
            <div class="sa-alert sa-alert-danger">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ $errors->first() }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <div id="sa-notification-toasts" class="sa-notification-toast-root" aria-live="polite" aria-atomic="true"></div>

    @unless($hideBottomNav)
        @auth
            @include('components.bottom-nav')
        @else
            @include('components.bottom-nav-guest')
        @endauth
    @endunless

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @if(PwaSetting::isEnabled() && ($pwa['sw_enabled'] ?? '1') === '1')
        <script>
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js').then(function(registration) {
                    @if(($pwa['auto_update_sw'] ?? '1') === '1')
                    registration.addEventListener('updatefound', function() {
                        var installingWorker = registration.installing;
                        installingWorker.addEventListener('statechange', function() {
                            if (installingWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                @if(($pwa['update_notification'] ?? '1') === '1')
                                if (confirm('A new version of the app is available. Refresh to update?')) {
                                    window.location.reload();
                                }
                                @elseif(($pwa['force_reload_on_update'] ?? '0') === '1')
                                window.location.reload();
                                @endif
                            }
                        });
                    });
                    @endif
                }).catch(function(){});
            }
        </script>
    @endif
    @if(PwaSetting::isEnabled() && ($pwa['install_prompt_enabled'] ?? '1') === '1')
    @php
        $ipPages = array_filter(array_map('trim', explode(',', $pwa['install_prompt_pages'] ?? '')));
    @endphp
    <script>
        // Buffer beforeinstallprompt BEFORE the deferred script loads — never miss the event.
        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            window._sa_bip = e;
        });
        window.SA_INSTALL_CONFIG = {
            enabled:      true,
            show_banner:  {{ ($pwa['install_prompt_show_banner'] ?? '1') === '1' ? 'true' : 'false' }},
            delay_ms:     {{ (int)($pwa['install_prompt_delay_secs'] ?? 5) * 1000 }},
            layout:       {{ json_encode($pwa['install_banner_layout']   ?? 'bottom-sheet') }},
            app_name:     {{ json_encode($pwa['short_name']              ?? 'SouthApp') }},
            title:        {{ json_encode($pwa['install_banner_title']    ?? '') }},
            subtitle:     {{ json_encode($pwa['install_banner_subtitle'] ?? 'Install the app for a faster, native experience.') }},
            cta:          {{ json_encode($pwa['install_banner_cta']      ?? 'Install') }},
            dismiss:      {{ json_encode($pwa['install_banner_dismiss']  ?? 'Not Now') }},
            logo:         {{ json_encode($pwa['icon_192']               ?? '/icons/icon-192.png') }},
            cooldown_days:{{ (int)($pwa['install_cooldown_days'] ?? 3) }},
            max_shows:    {{ (int)($pwa['install_max_shows']    ?? 3) }},
            pages:        {!! json_encode(array_values($ipPages)) !!},
        };
    </script>
    <script src="/js/install-prompt.js?v={{ filemtime(public_path('js/install-prompt.js')) }}" defer></script>
    @endif
    @auth
        <script>
            window.SA_NOTIFICATIONS = {!! json_encode([
                'summaryUrl'    => route('account.notifications.summary'),
                'payloadUrl'    => route('account.notifications.push.payload'),
                'subscribeUrl'  => route('account.notifications.subscribe'),
                'unsubscribeUrl'=> route('account.notifications.unsubscribe'),
                'csrfToken'     => csrf_token(),
                'userId'        => auth()->id(),
            ], JSON_UNESCAPED_SLASHES) !!};
        </script>
        <script src="/js/notifications.js" defer></script>

        {{-- PIN & Biometric auth --}}
        @php $userPin = auth()->user()->pin; @endphp
        @if($userPin && $userPin->is_enabled)
        <script>
            window.SA_PIN_CONFIG = {
                enabled:            true,
                pinLength:          {{ $userPin->pin_length }},
                appName:            {{ json_encode($pwa['short_name'] ?? 'SouthApp') }},
                csrfToken:          '{{ csrf_token() }}',
                verifyUrl:          '{{ route("pin.verify") }}',
                webauthnEnabled:    {{ auth()->user()->hasWebAuthn() ? 'true' : 'false' }},
                webauthnChallengeUrl: '{{ route("webauthn.challenge") }}',
                webauthnAuthUrl:      '{{ route("webauthn.authenticate") }}',
                lockAfterMinutes:   5,
            };
        </script>
        <script src="/js/pin-auth.js" defer></script>
        @endif
    @endauth

    {{-- Splash screen runtime --}}
    @php $activeSplash = \App\Models\SplashConfig::active(); @endphp
    @if($activeSplash)
    <script>
        window.SA_APP_ICON = '{{ asset($pwa["icon_192"] ?? "/icons/icon-192.png") }}';
        window.SA_SPLASH_CONFIG = {!! json_encode(array_merge($activeSplash->config, ['version' => $activeSplash->version]), JSON_UNESCAPED_SLASHES) !!};
    </script>
    <script src="/js/splash.js" defer></script>
    @endif

    @stack('scripts')
</body>
</html>

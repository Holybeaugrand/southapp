@php
    $pageTitle = $pageTitle ?? 'SouthApp';
    $showMobileTabBar = $showMobileTabBar ?? !request()->routeIs('admin.*', 'login', 'register', 'password.*');
    $hideTopbar = $hideTopbar ?? false;
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f8b8d">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title>{{ $pageTitle }} | {{ config('app.name', 'SouthApp') }}</title>
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/app.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body class="{{ $bodyClass ?? 'app-body' }}">
    <div class="app-backdrop">
        <div class="app-glow app-glow-one"></div>
        <div class="app-glow app-glow-two"></div>
    </div>

    @unless($hideTopbar)
        <header class="app-topbar sticky-top">
            <div class="container">
                <div class="topbar-shell">
                    <a href="{{ route('home') }}" class="brand-mark">
                        <span class="brand-mark__logo">S</span>
                        <span>
                            <strong>SouthApp</strong>
                            <small>Congolese community marketplace</small>
                        </span>
                    </a>

                    <nav class="topbar-nav d-none d-lg-flex">
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'is-active' : '' }}">Categories</a>
                        <a href="{{ route('listings.index') }}" class="{{ request()->routeIs('listings.index') ? 'is-active' : '' }}">Search</a>
                        <a href="{{ route('pages.help-safety') }}" class="{{ request()->routeIs('pages.help-safety') ? 'is-active' : '' }}">Safety</a>
                    </nav>

                    <div class="topbar-actions">
                        <button type="button" class="btn btn-premium-soft d-none d-md-inline-flex" data-install-app hidden>
                            <i class="bi bi-download me-2"></i>Install
                        </button>

                        @auth
                            <a href="{{ route('account.dashboard') }}" class="btn btn-premium-soft d-none d-sm-inline-flex">
                                <i class="bi bi-person-circle me-2"></i>Account
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-premium-outline">Log out</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-premium-soft">Log in</a>
                            <a href="{{ route('register') }}" class="btn btn-premium">Join</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>
    @endunless

    <main class="page-frame {{ $pageClass ?? '' }}">
        <div class="container page-container">
            <x-flash />
            @yield('content')
        </div>
    </main>

    @if($showMobileTabBar)
        <x-mobile-tabbar />
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/app.js') }}"></script>
    @stack('scripts')
</body>
</html>

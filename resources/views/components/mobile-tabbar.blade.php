@php
    $tabs = [
        ['label' => 'Home', 'icon' => 'house-door', 'route' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Search', 'icon' => 'search', 'route' => route('listings.index'), 'active' => request()->routeIs('listings.index')],
        ['label' => 'Sell', 'icon' => 'plus-circle', 'route' => auth()->check() ? route('account.listings.create') : route('login'), 'active' => request()->routeIs('account.listings.create')],
        ['label' => 'Favorites', 'icon' => 'heart', 'route' => auth()->check() ? route('account.favorites.index') : route('login'), 'active' => request()->routeIs('account.favorites.index')],
        ['label' => 'Account', 'icon' => 'person', 'route' => auth()->check() ? route('account.dashboard') : route('login'), 'active' => request()->routeIs('account.*', 'login', 'register')],
    ];
@endphp

<nav class="mobile-tabbar d-lg-none">
    @foreach($tabs as $tab)
        <a href="{{ $tab['route'] }}" class="mobile-tabbar__item {{ $tab['active'] ? 'is-active' : '' }}">
            <i class="bi bi-{{ $tab['icon'] }}"></i>
            <span>{{ $tab['label'] }}</span>
        </a>
    @endforeach
</nav>

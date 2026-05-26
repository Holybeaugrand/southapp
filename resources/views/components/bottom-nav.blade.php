<nav class="sa-bottom-nav sa-mobile-only">
    <a href="{{ route('home') }}" class="sa-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <i class="bi {{ request()->routeIs('home') ? 'bi-house-fill' : 'bi-house' }}"></i>
        <span>Home</span>
    </a>
    <a href="{{ route('listings.index') }}" class="sa-nav-item {{ request()->routeIs('listings.index') ? 'active' : '' }}">
        <i class="bi {{ request()->routeIs('listings.index') ? 'bi-search-heart-fill' : 'bi-search' }}"></i>
        <span>Search</span>
    </a>
    <a href="{{ route('listings.create') }}" class="sa-nav-item sa-nav-sell" aria-label="Post a listing">
        <i class="bi bi-plus-lg"></i>
    </a>
    <a href="{{ route('announcements.index') }}" class="sa-nav-item {{ request()->routeIs('announcements.*') ? 'active' : '' }}">
        <i class="bi {{ request()->routeIs('announcements.*') ? 'bi-newspaper' : 'bi-megaphone' }}"></i>
        <span>News</span>
    </a>
    <a href="{{ route('account.dashboard') }}" class="sa-nav-item {{ request()->routeIs('account.*') && !request()->routeIs('account.notifications*') ? 'active' : '' }}">
        <i class="bi {{ request()->routeIs('account.*') && !request()->routeIs('account.notifications*') ? 'bi-person-fill' : 'bi-person' }}"></i>
        <span>Account</span>
    </a>
</nav>

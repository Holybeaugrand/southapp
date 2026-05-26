<header class="sa-header">
    <div class="sa-header-inner">
        <a href="{{ route('home') }}" class="sa-logo">
            @if(site_content('branding.logo'))
                <img src="{{ site_content('branding.logo') }}" alt="{{ site_content('branding.site_name', 'SouthApp') }}" style="height:32px;">
            @else
                South<span>App</span>
            @endif
        </a>
        <div class="sa-header-actions">
            <a href="{{ route('listings.index') }}" class="sa-btn-ghost sa-desktop-only" style="font-size:0.8125rem;font-weight:600;">Browse</a>
            <a href="{{ route('categories') }}" class="sa-btn-ghost sa-desktop-only" style="font-size:0.8125rem;font-weight:600;">Categories</a>
            <a href="{{ route('businesses.index') }}" class="sa-btn-ghost sa-desktop-only" style="font-size:0.8125rem;font-weight:600;">Businesses</a>
            <a href="{{ route('groups.index') }}" class="sa-btn-ghost sa-desktop-only" style="font-size:0.8125rem;font-weight:600;">Groups</a>
            <a href="{{ route('announcements.index') }}" class="sa-btn-ghost sa-desktop-only" style="font-size:0.8125rem;font-weight:600;">News</a>
            @if(($donationSettings['available'] ?? false))
                <a href="{{ route('donations.show') }}" class="sa-btn sa-btn-outline sa-btn-sm sa-donate-link {{ request()->routeIs('donations.show') ? 'active' : '' }}" aria-label="{{ $donationSettings['button_label'] }}">
                    <i class="bi bi-heart-fill"></i>
                    <span class="sa-desktop-only">{{ $donationSettings['button_label'] }}</span>
                </a>
            @endif
            @auth
                @php
                    $unreadNotifications = auth()->user()->appNotifications()->inbox()->unread()->count();
                @endphp
                <a href="{{ route('listings.create') }}" class="sa-btn sa-btn-primary sa-btn-sm sa-desktop-only">
                    <i class="bi bi-plus-lg"></i> Sell
                </a>
                <a href="{{ route('account.notifications') }}" class="sa-notification-bell" title="Notifications" aria-label="Notifications" data-notification-bell>
                    <i class="bi bi-bell-fill"></i>
                    <span class="sa-notification-badge" data-notification-badge style="{{ $unreadNotifications > 0 ? '' : 'display:none;' }}">{{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}</span>
                </a>
                <a href="{{ route('account.dashboard') }}" class="sa-btn sa-btn-ghost sa-btn-icon sa-desktop-only" title="Account">
                    <i class="bi bi-person-circle"></i>
                </a>
            @else
                <a href="{{ route('login') }}" class="sa-btn sa-btn-outline sa-btn-sm">Log In</a>
                <a href="{{ route('register') }}" class="sa-btn sa-btn-primary sa-btn-sm sa-desktop-only">Sign Up</a>
            @endauth
        </div>
    </div>
</header>

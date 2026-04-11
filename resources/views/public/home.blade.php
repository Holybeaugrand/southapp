@extends('layouts.app')

@section('content')
    <section class="hero-panel">
        <div class="hero-panel__grid">
            <div>
                <span class="hero-panel__eyebrow"><i class="bi bi-stars"></i>Premium community marketplace</span>
                <h1>Buy, sell, and connect with confidence.</h1>
                <p>SouthApp is built for the Congolese community in South Africa with modern design, trusted local discovery, and frictionless contact through WhatsApp, calls, or direct inquiries.</p>

                <form action="{{ route('listings.index') }}" method="GET" class="hero-search mt-4">
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-lg-5">
                            <label class="form-label small text-muted mb-2">What are you looking for?</label>
                            <input type="text" name="q" class="form-control" placeholder="Search phones, furniture, services...">
                        </div>
                        <div class="col-6 col-lg-3">
                            <label class="form-label small text-muted mb-2">Category</label>
                            <select name="category" class="form-select">
                                <option value="">All</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->slug }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-lg-2">
                            <label class="form-label small text-muted mb-2">City</label>
                            <select name="city" class="form-select">
                                <option value="">Anywhere</option>
                                @foreach($featuredCities as $city)
                                    <option value="{{ $city->slug }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-lg-2">
                            <button type="submit" class="btn btn-premium w-100">Search</button>
                        </div>
                    </div>
                </form>

                <div class="hero-stat-grid mt-4">
                    <div class="hero-stat">
                        <strong>{{ number_format($metrics['active_listings']) }}</strong>
                        <span>Active community listings</span>
                    </div>
                    <div class="hero-stat">
                        <strong>{{ number_format($metrics['sellers']) }}</strong>
                        <span>Community sellers</span>
                    </div>
                    <div class="hero-stat">
                        <strong>{{ number_format($metrics['cities']) }}</strong>
                        <span>South African cities</span>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-3">
                @foreach($banners as $banner)
                    <article class="surface-card p-4">
                        @if($banner->badge)
                            <span class="hero-panel__eyebrow">{{ $banner->badge }}</span>
                        @endif
                        <h3 class="mt-3 mb-2">{{ $banner->title }}</h3>
                        <p class="meta-copy">{{ $banner->subtitle }}</p>
                        @if($banner->cta_label && $banner->cta_url)
                            <a href="{{ $banner->cta_url }}" class="btn btn-premium mt-3">{{ $banner->cta_label }}</a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="premium-panel p-4">
        <x-section-heading
            title="Browse by category"
            subtitle="Curated shortcuts for the most active community sections."
            action-label="See all"
            :action-url="route('categories.index')"
        />

        <div class="categories-grid">
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="category-tile">
                    <div class="category-tile__icon"><i class="bi bi-{{ $category->icon }}"></i></div>
                    <h3 class="mt-3">{{ $category->name }}</h3>
                    <p>{{ $category->description }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="premium-panel p-4">
        <x-section-heading
            title="Featured listings"
            subtitle="Highlighted community offers curated for trust and quality."
            action-label="Browse all"
            :action-url="route('listings.index')"
        />

        <div class="listing-grid">
            @forelse($featuredListings as $listing)
                <x-listing-card :listing="$listing" />
            @empty
                <x-empty-state title="Featured listings are coming in" message="Seed data or admin promotion will surface curated picks here." icon="stars" />
            @endforelse
        </div>
    </section>

    <section class="premium-panel p-4">
        <x-section-heading
            title="Latest listings"
            subtitle="Fresh arrivals from Johannesburg, Pretoria, Cape Town, and beyond."
        />

        <div class="listing-grid">
            @foreach($latestListings as $listing)
                <x-listing-card :listing="$listing" />
            @endforeach
        </div>
    </section>

    <section class="premium-panel p-4">
        <x-section-heading
            title="Recommended for you"
            subtitle="A smart placeholder for nearby and community-relevant picks."
        />

        <div class="listing-grid">
            @forelse($recommendedListings as $listing)
                <x-listing-card :listing="$listing" />
            @empty
                <x-empty-state title="Recommendations will appear here" message="As the marketplace grows, SouthApp can surface more relevant nearby listings." icon="geo-alt" />
            @endforelse
        </div>
    </section>

    <section class="premium-panel p-4">
        <x-section-heading
            title="Trust and safety"
            subtitle="Simple actions that keep the marketplace credible and easy to use."
        />

        <div class="trust-grid">
            <article class="surface-card p-4">
                <h3>Direct contact, not checkout clutter</h3>
                <p class="meta-copy">Buyers contact sellers directly through WhatsApp, a phone call, or an inquiry form.</p>
            </article>
            <article class="surface-card p-4">
                <h3>Moderated community listings</h3>
                <p class="meta-copy">Admin moderation and community reports help reduce spam and improve trust.</p>
            </article>
            <article class="surface-card p-4">
                <h3>Mobile-first and installable</h3>
                <p class="meta-copy">The interface is designed to feel like a native app on Android and iPhone.</p>
            </article>
        </div>
    </section>

    <section class="hero-panel">
        <div class="hero-panel__grid">
            <div>
                <span class="hero-panel__eyebrow"><i class="bi bi-pin-map"></i>Popular near you</span>
                <h2 class="mt-3">Built for neighborhood discovery.</h2>
                <p>This section is ready for future geo-personalization and city-aware recommendations.</p>
            </div>
            <div class="surface-card p-4">
                <h3>Ready to list something?</h3>
                <p class="meta-copy">Post a phone, furniture, service, or opportunity in a guided seven-step flow.</p>
                <a href="{{ auth()->check() ? route('account.listings.create') : route('login') }}" class="btn btn-premium mt-3">Post a listing</a>
            </div>
        </div>
    </section>
@endsection

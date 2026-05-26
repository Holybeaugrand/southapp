@extends('layouts.app')
@section('title', 'Home')

@push('styles')
<style>
    /* Home Page Desktop Responsive Enhancements */
    .sa-home-page {
        --home-gap: clamp(1.5rem, 3vw, 2.5rem);
    }

    /* Hero enhancements for desktop */
    .sa-home-page .sa-hero {
        margin-bottom: var(--home-gap);
    }
    @media (min-width: 1200px) {
        .sa-home-page .sa-hero {
            margin: 1.5rem auto 2.5rem;
            max-width: 1400px;
        }
        .sa-home-page .sa-hero-image {
            height: 400px;
            border-radius: var(--sa-radius-xl);
        }
        .sa-home-page .sa-hero-body {
            margin-top: -4rem;
            padding: 0 2rem;
        }
        .sa-home-page .sa-hero-card {
            padding: 2.5rem 2.5rem 2rem;
            max-width: 720px;
            margin: 0 auto;
        }
        .sa-home-page .sa-hero-card h1 {
            font-size: clamp(1.75rem, 2.5vw, 2.5rem);
        }
        .sa-home-page .sa-hero-card p {
            font-size: 1rem;
            max-width: 480px;
            margin-left: auto;
            margin-right: auto;
        }
        .sa-home-page .sa-hero-search,
        .sa-home-page .sa-hero-actions {
            max-width: 560px;
        }
        .sa-home-page .sa-hero-stats {
            padding: 1rem 2rem;
        }
        .sa-home-page .sa-hero-stat-value {
            font-size: 1.25rem;
        }
        .sa-home-page .sa-hero-stat-label {
            font-size: 0.625rem;
        }
    }
    @media (min-width: 1400px) {
        .sa-home-page .sa-hero-image {
            height: 460px;
        }
        .sa-home-page .sa-hero-card {
            max-width: 800px;
        }
    }

    /* Category grid - more columns on large screens */
    @media (min-width: 1200px) {
        .sa-home-page .sa-cat-grid {
            grid-template-columns: repeat(8, 1fr);
            gap: 1.25rem;
        }
        .sa-home-page .sa-cat-icon {
            width: 56px;
            height: 56px;
            font-size: 1.5rem;
        }
        .sa-home-page .sa-cat-name {
            font-size: 0.8125rem;
        }
    }
    @media (min-width: 1400px) {
        .sa-home-page .sa-cat-grid {
            grid-template-columns: repeat(10, 1fr);
        }
    }

    /* Featured scroll - larger cards on desktop */
    @media (min-width: 1200px) {
        .sa-home-page .sa-scroll-row {
            gap: 1.25rem;
        }
        .sa-home-page .sa-scroll-card {
            width: 280px;
        }
    }
    @media (min-width: 1400px) {
        .sa-home-page .sa-scroll-card {
            width: 300px;
        }
    }

    /* Listing grid - 5 columns on large screens */
    @media (min-width: 1200px) {
        .sa-home-page .sa-listing-grid {
            grid-template-columns: repeat(5, 1fr);
            gap: 1.25rem;
        }
    }
    @media (min-width: 1400px) {
        .sa-home-page .sa-listing-grid {
            grid-template-columns: repeat(6, 1fr);
        }
    }

    /* Business scroll cards - larger on desktop */
    @media (min-width: 1200px) {
        .sa-home-page .sa-scroll-card[style*="width:260px"] {
            width: 300px !important;
        }
    }

    /* Trust grid - more spacious on desktop */
    @media (min-width: 1200px) {
        .sa-home-page .sa-trust-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            max-width: 1000px;
            margin: 0 auto;
        }
        .sa-home-page .sa-trust-item {
            padding: 1.5rem 1rem;
        }
        .sa-home-page .sa-trust-item i {
            font-size: 2rem;
            margin-bottom: 0.75rem;
        }
        .sa-home-page .sa-trust-item h4 {
            font-size: 0.875rem;
        }
        .sa-home-page .sa-trust-item p {
            font-size: 0.8125rem;
        }
    }

    /* CTA Banner - wider on large screens */
    @media (min-width: 1200px) {
        .sa-home-page .sa-cta-banner {
            padding: 3rem 2.5rem;
            max-width: 900px;
            margin: 0 auto;
        }
        .sa-home-page .sa-cta-banner h3 {
            font-size: 1.5rem;
        }
        .sa-home-page .sa-cta-banner p {
            font-size: 1rem;
            max-width: 480px;
            margin-left: auto;
            margin-right: auto;
        }
    }

    /* Section spacing consistency */
    .sa-home-page .mb-section {
        margin-bottom: var(--home-gap);
    }
    .sa-home-page .sa-section-header {
        margin-bottom: 1rem;
    }
    @media (min-width: 1200px) {
        .sa-home-page .sa-section-header h2 {
            font-size: 1.5rem;
        }
    }

    /* Wide page container for larger screens */
    @media (min-width: 1400px) {
        .sa-home-page .sa-page-wide {
            max-width: 1400px;
        }
    }

    /* ── PWA Install Section ───────────────────────── */
    .sa-home-install {
        margin-top: 2rem;
        padding-bottom: 1.5rem;
    }
    .sa-home-install-inner {
        position: relative;
        background: var(--sa-surface, #fff);
        border: 1px solid var(--sa-border-light, #e8e4df);
        border-radius: var(--sa-radius-xl, 20px);
        padding: 2rem 1.5rem 1.75rem;
        text-align: center;
        overflow: hidden;
    }
    .sa-home-install-inner::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 70% 60% at 50% -10%, rgba(166,44,44,0.07) 0%, transparent 70%);
        pointer-events: none;
    }
    .sa-home-install-logo img {
        width: 72px;
        height: 72px;
        border-radius: 18px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.13);
        margin-bottom: 1.25rem;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }
    .sa-home-install-title {
        font-size: 1.1875rem;
        font-weight: 700;
        color: var(--sa-text, #1a1a1a);
        margin: 0 0 0.5rem;
        line-height: 1.3;
    }
    .sa-home-install-sub {
        font-size: 0.875rem;
        color: var(--sa-text-muted, #6b6b6b);
        margin: 0 auto 1.25rem;
        max-width: 320px;
        line-height: 1.5;
    }
    .sa-home-install-badges {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }
    .sa-home-install-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--sa-text-muted, #6b6b6b);
        letter-spacing: 0.01em;
    }
    .sa-home-install-badge i {
        font-size: 0.8125rem;
        color: var(--sa-red, #a62c2c);
    }
    .sa-home-install-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        position: relative;
    }
    .sa-home-install-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--sa-red, #a62c2c);
        color: #fff;
        border: none;
        border-radius: var(--sa-radius-lg, 12px);
        padding: 0.875rem 1.75rem;
        font-size: 0.9375rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        box-shadow: 0 4px 16px rgba(166,44,44,0.28);
        letter-spacing: 0.01em;
    }
    .sa-home-install-btn:hover,
    .sa-home-install-btn:focus-visible {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(166,44,44,0.36);
        outline: none;
    }
    .sa-home-install-btn:active {
        transform: translateY(0);
        box-shadow: 0 2px 8px rgba(166,44,44,0.2);
    }
    .sa-home-install-btn[data-loading="1"] {
        opacity: 0.75;
        cursor: wait;
    }
    .sa-home-install-dismiss {
        position: absolute;
        top: -2.25rem;
        right: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid var(--sa-border-light, #e8e4df);
        background: var(--sa-bg, #faf8f6);
        color: var(--sa-text-muted, #6b6b6b);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 1.125rem;
        transition: background 0.15s, color 0.15s;
    }
    .sa-home-install-dismiss:hover {
        background: var(--sa-border-light, #e8e4df);
        color: var(--sa-text, #1a1a1a);
    }
    .sa-home-install-ios-hint {
        margin-top: 1rem;
        font-size: 0.8125rem;
        color: var(--sa-text-muted, #6b6b6b);
        line-height: 1.5;
        padding: 0.75rem 1rem;
        background: var(--sa-bg, #faf8f6);
        border-radius: var(--sa-radius-md, 8px);
        border: 1px solid var(--sa-border-light, #e8e4df);
    }
    /* Animate in */
    @keyframes saHomeInstallIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .sa-home-install.is-visible {
        animation: saHomeInstallIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* ── Hero Slider (hs-*) ───────────────────────── */
    .hs-hero {
        position: relative;
        overflow: visible;
        padding: 0;
    }
    .hs-track {
        position: relative;
        width: 100%;
        height: 240px;
        overflow: hidden;
    }
    .hs-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        transition: opacity 0.7s ease;
        pointer-events: none;
    }
    .hs-slide.active {
        opacity: 1;
        pointer-events: auto;
    }
    .hs-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
    }
    .hs-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .hs-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        background: linear-gradient(
            to bottom,
            rgba(0,0,0, calc(var(--hs-overlay, 0.4) * 0.5)) 0%,
            rgba(0,0,0, var(--hs-overlay, 0.4)) 55%,
            rgba(0,0,0, calc(var(--hs-overlay, 0.4) + 0.15)) 100%
        );
    }
    .hs-content {
        position: absolute;
        inset: 0;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem 1.25rem 3rem;
    }
    .hs-content .sa-hero-card {
        background: transparent;
        box-shadow: none;
        border: none;
        padding: 0;
        max-width: 720px;
    }
    .hs-content .sa-hero-card h1 {
        text-shadow: 0 2px 16px rgba(0,0,0,0.5);
    }
    .hs-content .sa-hero-card p {
        text-shadow: 0 1px 8px rgba(0,0,0,0.35);
    }
    .hs-body-overlay {
        position: relative;
        z-index: 3;
        margin-top: -2rem;
        padding: 0 1.25rem;
    }
    .hs-body-overlay .sa-hero-card {
        position: relative;
    }
    .hs-controls {
        position: absolute;
        bottom: 0.75rem;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .hs-dots {
        display: flex;
        gap: 6px;
    }
    .hs-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        border: none;
        background: rgba(255,255,255,0.5);
        cursor: pointer;
        padding: 0;
        transition: all 0.25s ease;
    }
    .hs-dot.active {
        background: #fff;
        width: 22px;
        border-radius: 4px;
    }
    .hs-arrow { display: none; }
    @media (min-width: 768px) {
        .hs-track { height: 300px; border-radius: var(--sa-radius-xl); }
        .hs-body-overlay { margin-top: -2.5rem; padding: 0 1.5rem; }
        .hs-content { padding: 1.5rem 2rem 3.5rem; }
    }
    @media (min-width: 992px) {
        .hs-track { height: 360px; }
        .hs-body-overlay { margin-top: -3rem; }
        .hs-content { padding: 2rem 2.5rem 4rem; }
    }
    @media (min-width: 1200px) {
        .hs-track { height: 420px; }
        .hs-body-overlay { margin-top: -3.5rem; padding: 0 2rem; }
    }
    @media (min-width: 1400px) {
        .hs-track { height: 480px; }
    }
</style>
@endpush

@push('scripts')
<script>
/* ── Homepage PWA Install Section ──────────────────────── */
(function () {
    var section   = document.getElementById('saHomeInstall');
    if (!section) return;

    var btn       = document.getElementById('saHomeInstallBtn');
    var dismiss   = document.getElementById('saHomeInstallDismiss');
    var iosHint   = document.getElementById('saHomeInstallIosHint');
    var DISMISS_KEY = 'sa_hi_dismissed';

    function hide() {
        section.classList.remove('is-visible');
        section.setAttribute('hidden', '');
    }

    function reveal() {
        // Desktop hidden — only mobile/tablet (< 992px)
        if (window.matchMedia('(min-width: 992px)').matches) return;
        section.removeAttribute('hidden');
        section.classList.add('is-visible');
    }

    function init() {
        var api = window.SAInstall;

        // Already installed or permanently dismissed
        if (localStorage.getItem(DISMISS_KEY)) return;
        if (api && api.isInstalled && api.isInstalled()) return;

        var hasAndroidPrompt = api && api.hasPrompt && api.hasPrompt();
        var isIOSSafari      = api && api.isIOSSafari;

        // Only show if we can actually do something
        if (!hasAndroidPrompt && !isIOSSafari) return;

        reveal();

        if (btn) {
            btn.addEventListener('click', function () {
                if (!api) return;
                if (api.hasPrompt && api.hasPrompt()) {
                    btn.setAttribute('data-loading', '1');
                    api.trigger();
                } else if (isIOSSafari && iosHint) {
                    iosHint.removeAttribute('hidden');
                }
            });
        }

        if (dismiss) {
            dismiss.addEventListener('click', function () {
                localStorage.setItem(DISMISS_KEY, '1');
                hide();
            });
        }

        // Hide once the app is installed
        window.addEventListener('sa:installed', hide);
    }

    // install-prompt.js is deferred — wait for it to set SAInstall
    // It fires sa:promptready when a deferred prompt is captured.
    // On iOS, SAInstall is available synchronously after the script runs.
    function tryInit() {
        if (window.SAInstall) {
            init();
        }
        // If no SAInstall yet, listen for the event
    }

    window.addEventListener('sa:promptready', function () { init(); });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { setTimeout(tryInit, 50); });
    } else {
        setTimeout(tryInit, 50);
    }
})();

/* ── Hero Slider ────────────────────────────────────────── */
(function () {
    var slides = document.querySelectorAll('.hs-slide');
    var dots   = document.querySelectorAll('.hs-dot');
    var cur    = 0;
    var total  = slides.length;
    var timer;

    if (total <= 1) return;

    function goTo(idx) {
        slides[cur].classList.remove('active');
        dots[cur] && dots[cur].classList.remove('active');
        cur = (idx + total) % total;
        slides[cur].classList.add('active');
        dots[cur] && dots[cur].classList.add('active');
    }

    function autoPlay() { timer = setInterval(function () { goTo(cur + 1); }, 5500); }
    function resetTimer() { clearInterval(timer); autoPlay(); }

    window.hsGoTo  = function (i) { goTo(i); resetTimer(); };
    window.hsNext  = function ()  { goTo(cur + 1); resetTimer(); };
    window.hsPrev  = function ()  { goTo(cur - 1); resetTimer(); };

    autoPlay();

    // Pause on hover/focus
    var hero = document.getElementById('heroSection');
    if (hero) {
        hero.addEventListener('mouseenter', function () { clearInterval(timer); });
        hero.addEventListener('mouseleave', autoPlay);
    }
})();
</script>
@endpush

@section('content')
<div class="sa-home-page">

    {{-- ═══════════════════════════════════════════
         HERO — Dynamic slider (falls back to static)
         ═══════════════════════════════════════════ --}}
    @if($heroSlides->count())
        {{-- Dynamic multi-slide hero --}}
        <section class="sa-hero hs-hero" id="heroSection">
            <div class="hs-track" id="hsTrack">
                @foreach($heroSlides as $i => $slide)
                    <div class="hs-slide {{ $i === 0 ? 'active' : '' }}"
                         style="--hs-overlay: {{ $slide->overlay_opacity / 100 }};
                                --hs-color: {{ $slide->text_color }};
                                --hs-align: {{ $slide->text_align }};">
                        <div class="hs-bg">
                            <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                        </div>
                        <div class="hs-overlay"></div>
                        <div class="hs-content">
                            <div class="sa-hero-card" style="text-align:var(--hs-align); color:var(--hs-color);">
                                <h1 style="color:var(--hs-color);">{!! $slide->title !!}</h1>
                                @if($slide->subtitle)
                                    <p style="color:var(--hs-color); opacity:0.88;">{{ $slide->subtitle }}</p>
                                @endif
                                @if($slide->cta_text && $slide->cta_url)
                                    <div class="sa-hero-actions" style="{{ $slide->text_align === 'center' ? 'justify-content:center;' : '' }}">
                                        <a href="{{ $slide->cta_url }}" class="sa-hero-action sa-hero-action-primary">
                                            {{ $slide->cta_text }}
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Slider controls (inside track for proper positioning) --}}
                @if($heroSlides->count() > 1)
                    <div class="hs-controls">
                        <button class="hs-arrow" onclick="hsPrev()" aria-label="Previous slide">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <div class="hs-dots" id="hsDots">
                            @foreach($heroSlides as $i => $slide)
                                <button class="hs-dot {{ $i === 0 ? 'active' : '' }}"
                                        onclick="hsGoTo({{ $i }})"
                                        aria-label="Slide {{ $i + 1 }}"></button>
                            @endforeach
                        </div>
                        <button class="hs-arrow" onclick="hsNext()" aria-label="Next slide">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                @endif
            </div>

            {{-- Search + actions + stats overlay card --}}
            <div class="hs-body-overlay">
                <div class="sa-hero-card">
                    <form action="{{ route('listings.index') }}" method="GET" class="sa-hero-search">
                        <i class="bi bi-search sa-search-icon"></i>
                        <input type="text" name="q" placeholder="{{ site_content('hero.search_placeholder', 'Search phones, cars, fashion...') }}" autocomplete="off">
                    </form>
                    <div class="sa-hero-actions">
                        <a href="{{ route('listings.create') }}" class="sa-hero-action sa-hero-action-primary">
                            <i class="bi bi-plus-circle"></i> Sell Now
                        </a>
                        <a href="{{ route('listings.index') }}" class="sa-hero-action">
                            <i class="bi bi-grid"></i> Browse
                        </a>
                        <a href="{{ route('categories') }}" class="sa-hero-action">
                            <i class="bi bi-tag"></i> Categories
                        </a>
                    </div>
                    <div class="sa-hero-stats">
                        <div class="sa-hero-stat">
                            <div class="sa-hero-stat-value">{{ number_format($heroStats['listings']) }}+</div>
                            <div class="sa-hero-stat-label">Listings</div>
                        </div>
                        <div class="sa-hero-stat">
                            <div class="sa-hero-stat-value">{{ number_format($heroStats['members']) }}+</div>
                            <div class="sa-hero-stat-label">Members</div>
                        </div>
                        <div class="sa-hero-stat">
                            <div class="sa-hero-stat-value">{{ $heroStats['categories'] }}</div>
                            <div class="sa-hero-stat-label">Categories</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    @else
        {{-- Static fallback hero --}}
        <section class="sa-hero">
            <div class="sa-hero-image">
                <img src="{{ site_content('hero.bg_image', '/images/hero-bg.jpg') }}" alt="Community marketplace" loading="eager">
            </div>
            <div class="sa-hero-body">
                <div class="sa-hero-card">
                    <h1>{!! site_content('hero.title', 'Buy &amp; Sell in <span>Your Community</span>') !!}</h1>
                    <p>{{ site_content('hero.subtitle', 'The trusted marketplace for the Congolese community in South Africa') }}</p>
                    <form action="{{ route('listings.index') }}" method="GET" class="sa-hero-search">
                        <i class="bi bi-search sa-search-icon"></i>
                        <input type="text" name="q" placeholder="{{ site_content('hero.search_placeholder', 'Search phones, cars, fashion...') }}" autocomplete="off">
                    </form>
                    <div class="sa-hero-actions">
                        <a href="{{ route('listings.create') }}" class="sa-hero-action sa-hero-action-primary">
                            <i class="bi {{ site_content('hero.cta_primary_icon', 'bi-plus-circle') }}"></i> {{ site_content('hero.cta_primary_text', 'Sell Now') }}
                        </a>
                        <a href="{{ route('listings.index') }}" class="sa-hero-action">
                            <i class="bi bi-grid"></i> Browse
                        </a>
                        <a href="{{ route('categories') }}" class="sa-hero-action">
                            <i class="bi bi-tag"></i> Categories
                        </a>
                    </div>
                    <div class="sa-hero-stats">
                        <div class="sa-hero-stat">
                            <div class="sa-hero-stat-value">{{ number_format($heroStats['listings']) }}+</div>
                            <div class="sa-hero-stat-label">Listings</div>
                        </div>
                        <div class="sa-hero-stat">
                            <div class="sa-hero-stat-value">{{ number_format($heroStats['members']) }}+</div>
                            <div class="sa-hero-stat-label">Members</div>
                        </div>
                        <div class="sa-hero-stat">
                            <div class="sa-hero-stat-value">{{ $heroStats['categories'] }}</div>
                            <div class="sa-hero-stat-label">Categories</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <div class="sa-page sa-page-wide">
        {{-- Ad: After Hero --}}
        @include('components.ad-slot', ['position' => 'home_after_hero'])

        {{-- Community Ad: Hero Banner --}}
        @include('components.community-ad', ['slot' => 'home-hero'])

        {{-- Category shortcuts --}}
        <div class="mb-section">
            <div class="sa-section-header">
                <h2>Categories</h2>
                <a href="{{ route('categories') }}" class="sa-view-all">See All</a>
            </div>
            <div class="sa-cat-grid">
                @foreach($categories->take(8) as $cat)
                    <a href="{{ route('listings.index', ['category' => $cat->id]) }}" class="sa-cat-item">
                        <div class="sa-cat-icon"><i class="bi {{ $cat->icon }}"></i></div>
                        <span class="sa-cat-name">{{ $cat->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Featured listings --}}
        @if($featured->count())
            <div class="mb-section">
                <div class="sa-section-header">
                    <h2>Featured</h2>
                    <a href="{{ route('listings.index') }}" class="sa-view-all">See All</a>
                </div>
                <div class="sa-scroll-row">
                    @foreach($featured as $listing)
                        <div class="sa-scroll-card">
                            @include('components.listing-card', ['listing' => $listing])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Ad: After Featured --}}
        @include('components.ad-slot', ['position' => 'home_after_featured'])

        {{-- Community Ad: Featured Sponsor Cards --}}
        @include('components.community-ad', ['slot' => 'home-featured'])

        {{-- Latest listings --}}
        @if($latest->count())
            <div class="mb-section">
                <div class="sa-section-header">
                    <h2>Latest Listings</h2>
                    <a href="{{ route('listings.index', ['sort' => 'newest']) }}" class="sa-view-all">See All</a>
                </div>
                <div class="sa-listing-grid">
                    @foreach($latest as $listing)
                        @include('components.listing-card', ['listing' => $listing])
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Ad: After Latest --}}
        @include('components.ad-slot', ['position' => 'home_after_latest'])

        {{-- CTA --}}
        <div class="mb-section">
            <div class="sa-cta-banner">
                <h3>{{ site_content('cta.title', 'Got something to sell?') }}</h3>
                <p>{{ site_content('cta.subtitle', 'Post your listing in minutes and reach thousands of buyers') }}</p>
                <a href="{{ route('listings.create') }}" class="sa-btn">
                    <i class="bi {{ site_content('cta.button_icon', 'bi-plus-circle') }}"></i> {{ site_content('cta.button_text', 'Post a Listing') }}
                </a>
            </div>
        </div>

        {{-- Community Businesses --}}
        @if(isset($businesses) && $businesses->count())
            <div class="mb-section">
                <div class="sa-section-header">
                    <h2><i class="bi bi-shop" style="color:var(--sa-red);font-size:0.875rem;"></i> Community Businesses</h2>
                    <a href="{{ route('businesses.index') }}" class="sa-view-all">See All</a>
                </div>
                <div class="sa-scroll-row">
                    @foreach($businesses as $biz)
                        <div class="sa-scroll-card" style="width:260px;">
                            @include('businesses._card', ['business' => $biz])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Community Groups --}}
        @if(isset($groups) && $groups->count())
            <div class="mb-section">
                <div class="sa-section-header">
                    <h2><i class="bi bi-people" style="color:var(--sa-red);font-size:0.875rem;"></i> Community Groups</h2>
                    <a href="{{ route('groups.index') }}" class="sa-view-all">See All</a>
                </div>
                <div class="sa-scroll-row">
                    @foreach($groups as $group)
                        <div class="sa-scroll-card" style="width:280px;">
                            @include('groups._card', ['group' => $group])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Trust section --}}
        <div class="mb-section">
            <div class="sa-trust-grid">
                <div class="sa-trust-item">
                    <i class="bi {{ site_content('trust.item1_icon', 'bi-shield-check') }}"></i>
                    <h4>{{ site_content('trust.item1_title', 'Safe & Trusted') }}</h4>
                    <p>{{ site_content('trust.item1_text', 'Community-verified sellers') }}</p>
                </div>
                <div class="sa-trust-item">
                    <i class="bi {{ site_content('trust.item2_icon', 'bi-lightning-charge') }}"></i>
                    <h4>{{ site_content('trust.item2_title', 'Quick & Easy') }}</h4>
                    <p>{{ site_content('trust.item2_text', 'Post in minutes') }}</p>
                </div>
                <div class="sa-trust-item">
                    <i class="bi {{ site_content('trust.item3_icon', 'bi-people') }}"></i>
                    <h4>{{ site_content('trust.item3_title', 'Community First') }}</h4>
                    <p>{{ site_content('trust.item3_text', 'Built for us, by us') }}</p>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════
             PWA INSTALL SECTION — mobile/tablet only
             ═══════════════════════════════════════════ --}}
        @if(\App\Models\PwaSetting::isEnabled() && (\App\Models\PwaSetting::get('home_install_enabled', '1') === '1'))
        @php
            $hiTitle  = \App\Models\PwaSetting::get('home_install_title',    'Take SouthApp With You');
            $hiSub    = \App\Models\PwaSetting::get('home_install_subtitle',  'Install for instant access, offline browsing, and a native experience.');
            $hiBtn    = \App\Models\PwaSetting::get('home_install_btn_text',  'Install App');
            $hiIcon   = \App\Models\PwaSetting::get('icon_192',               '/icons/icon-192.png');
        @endphp
        <section class="sa-home-install" id="saHomeInstall" aria-label="Install app" hidden>
            <div class="sa-home-install-inner">
                <div class="sa-home-install-logo">
                    <img src="{{ $hiIcon }}" alt="{{ \App\Models\PwaSetting::get('short_name', 'SouthApp') }}" width="72" height="72">
                </div>
                <div class="sa-home-install-body">
                    <h3 class="sa-home-install-title">{{ $hiTitle }}</h3>
                    <p class="sa-home-install-sub">{{ $hiSub }}</p>
                    <div class="sa-home-install-badges" aria-hidden="true">
                        <span class="sa-home-install-badge"><i class="bi bi-wifi-off"></i> Offline</span>
                        <span class="sa-home-install-badge"><i class="bi bi-lightning-charge"></i> Fast</span>
                        <span class="sa-home-install-badge"><i class="bi bi-shield-check"></i> Secure</span>
                    </div>
                </div>
                <div class="sa-home-install-actions">
                    <button class="sa-home-install-btn" id="saHomeInstallBtn" type="button">
                        <i class="bi bi-download"></i>
                        <span>{{ $hiBtn }}</span>
                    </button>
                    <button class="sa-home-install-dismiss" id="saHomeInstallDismiss" type="button" aria-label="Dismiss">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <p class="sa-home-install-ios-hint" id="saHomeInstallIosHint" hidden>
                    Tap <strong><i class="bi bi-box-arrow-up"></i> Share</strong> then <strong>Add to Home Screen</strong>
                </p>
            </div>
        </section>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <section class="hero-panel">
        <div class="hero-panel__grid">
            <div>
                <span class="hero-panel__eyebrow"><i class="bi bi-phone"></i>Installable marketplace app</span>
                <h1>SouthApp helps the Congolese community trade locally with elegance.</h1>
                <p>Modern, trustworthy, and mobile-first. Browse quality listings, save favorites, contact sellers instantly, and post your own offers in a polished step-by-step flow.</p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('home') }}" class="btn btn-premium">Enter marketplace</a>
                    <a href="{{ auth()->check() ? route('account.listings.create') : route('register') }}" class="btn btn-premium-soft">Start selling</a>
                </div>
            </div>

            <div class="surface-card p-4">
                <h3>Designed like a premium app</h3>
                <p class="meta-copy">Soft layers, rounded cards, clear typography, and intuitive mobile navigation combine to create a native-feeling community marketplace.</p>
                <div class="hero-stat-grid mt-4">
                    <div class="hero-stat">
                        <strong>7 steps</strong>
                        <span>Guided listing flow</span>
                    </div>
                    <div class="hero-stat">
                        <strong>3 contact modes</strong>
                        <span>WhatsApp, call, inquiry</span>
                    </div>
                    <div class="hero-stat">
                        <strong>PWA</strong>
                        <span>Install on your phone</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

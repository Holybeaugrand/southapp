@extends('layouts.app')

@section('content')
    <section class="premium-panel p-4">
        <x-section-heading title="About SouthApp" subtitle="A modern classified marketplace for the Congolese community in South Africa." />

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="surface-card p-4 h-100">
                    <h3>Community first</h3>
                    <p class="meta-copy mt-3">SouthApp focuses on trusted local discovery instead of complex checkout flows. It is designed to help community members post listings quickly, browse easily on mobile, and connect directly with sellers.</p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="surface-card p-4 h-100">
                    <h3>What makes it different</h3>
                    <p class="meta-copy mt-3">Premium app-inspired design, moderation-ready tools, seller profiles, favorites, and direct contact methods built around real community usage.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

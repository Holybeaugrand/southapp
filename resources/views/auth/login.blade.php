@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <div class="auth-wrap">
        <section class="auth-card">
            <span class="hero-panel__eyebrow"><i class="bi bi-lock"></i>Welcome back</span>
            <h1 class="mt-3">Log in to SouthApp</h1>
            <p class="meta-copy mt-2">Access your listings, favorites, inquiries, and seller profile.</p>

            <form method="POST" action="{{ route('login') }}" class="row g-3 mt-3">
                @csrf
                <div class="col-12">
                    <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
                </div>
                <div class="col-12">
                    <input type="password" name="password" class="form-control" placeholder="Password">
                </div>
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="text-muted small">Forgot password?</a>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-premium w-100">Log in</button>
                </div>
                <div class="col-12 text-center text-muted">
                    No account yet? <a href="{{ route('register') }}" class="fw-semibold">Create one</a>
                </div>
            </form>
        </section>

        <section class="surface-card p-4">
            <h3>Built for fast mobile trading</h3>
            <p class="meta-copy mt-3">Pick up where you left off with favorites, direct seller contact, and a guided sell flow designed to feel like a native app.</p>
        </section>
    </div>
@endsection

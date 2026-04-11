@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <section class="auth-card">
        <span class="hero-panel__eyebrow"><i class="bi bi-key"></i>Password reset</span>
        <h1 class="mt-3">Forgot your password?</h1>
        <p class="meta-copy mt-2">Enter your email and SouthApp will send a reset link using Laravel's password broker.</p>

        <form method="POST" action="{{ route('password.email') }}" class="row g-3 mt-3">
            @csrf
            <div class="col-12">
                <input type="email" name="email" class="form-control" placeholder="Email address" value="{{ old('email') }}">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-premium">Send reset link</button>
            </div>
        </form>
    </section>
@endsection

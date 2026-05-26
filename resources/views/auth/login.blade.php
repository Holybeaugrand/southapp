@extends('layouts.app')
@section('body-class', 'no-bottom-pad')
@section('title', 'Log In')

@section('custom-header')
@endsection

@section('content')
<div class="sa-auth-page">
    <div class="sa-auth-header">
        <a href="{{ route('home') }}" class="sa-logo" style="font-size:1.75rem;">South<span>App</span></a>
        <h1 class="mt-3">Welcome Back</h1>
        <p>Log in to your account. A secure code may be required after your password.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="sa-form-group">
            <label class="sa-label">Email</label>
            <input type="email" name="email" class="sa-input" value="{{ old('email') }}" placeholder="your@email.com" required autofocus>
        </div>
        <div class="sa-form-group">
            <label class="sa-label">Password</label>
            <input type="password" name="password" class="sa-input" placeholder="Enter password" required>
        </div>
        <div class="d-flex align-items-center justify-content-between mb-4">
            <label class="d-flex align-items-center gap-2" style="font-size:0.8125rem;color:var(--sa-text-secondary);">
                <input type="checkbox" name="remember"> Remember me
            </label>
            <a href="{{ route('password.request') }}" style="font-size:0.8125rem;">Forgot password?</a>
        </div>
        <button type="submit" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block">Log In</button>
    </form>

    <div class="sa-auth-footer">
        Don't have an account? <a href="{{ route('register') }}">Sign Up</a>
    </div>
</div>
@endsection

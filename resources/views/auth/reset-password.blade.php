@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <section class="auth-card">
        <span class="hero-panel__eyebrow"><i class="bi bi-shield-lock"></i>Choose a new password</span>
        <h1 class="mt-3">Reset password</h1>

        <form method="POST" action="{{ route('password.store') }}" class="row g-3 mt-3">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="col-12">
                <input type="email" name="email" class="form-control" placeholder="Email address" value="{{ old('email', $email) }}">
            </div>
            <div class="col-md-6">
                <input type="password" name="password" class="form-control" placeholder="New password">
            </div>
            <div class="col-md-6">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-premium">Reset password</button>
            </div>
        </form>
    </section>
@endsection

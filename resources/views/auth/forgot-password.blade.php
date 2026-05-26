@extends('layouts.app')
@section('body-class', 'no-bottom-pad')
@section('title', 'Forgot Password')

@section('custom-header')
@endsection

@section('content')
<div class="sa-auth-page">
    <div class="sa-auth-header">
        <a href="{{ route('home') }}" class="sa-logo" style="font-size:1.75rem;">South<span>App</span></a>
        <h1 class="mt-3">Reset Password</h1>
        <p>Enter your email to receive a secure verification code.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="sa-form-group">
            <label class="sa-label">Email</label>
            <input type="email" name="email" class="sa-input" value="{{ old('email') }}" placeholder="your@email.com" required autofocus>
        </div>
        <button type="submit" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block">Send Verification Code</button>
    </form>

    <div class="sa-auth-footer">
        <a href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> Back to Login</a>
    </div>
</div>
@endsection

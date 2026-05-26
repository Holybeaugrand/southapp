@extends('layouts.app')
@section('body-class', 'no-bottom-pad')
@section('title', 'Offline')

@section('custom-header')
@endsection

@section('content')
<div class="sa-empty" style="min-height:80vh;display:flex;flex-direction:column;align-items:center;justify-content:center;">
    <i class="bi bi-wifi-off" style="font-size:4rem;color:var(--sa-border);margin-bottom:1.5rem;"></i>
    <h1 style="font-size:1.5rem;">You're Offline</h1>
    <p style="color:var(--sa-text-secondary);max-width:300px;">Check your internet connection and try again.</p>
    <button onclick="window.location.reload()" class="sa-btn sa-btn-primary sa-btn-sm mt-2">
        <i class="bi bi-arrow-clockwise"></i> Try Again
    </button>
</div>
@endsection

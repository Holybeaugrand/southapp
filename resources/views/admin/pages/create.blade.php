@extends('layouts.admin')
@section('title', 'Create Page')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.pages.index') }}" class="sa-btn sa-btn-ghost sa-btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="sa-admin-page-title mb-0">Create Static Page</h1>
</div>

{{-- ── Template Picker ──────────────────────────────────────── --}}
@if(!$template)
<div class="sa-card sa-card-body mb-4" style="border-left:3px solid var(--sa-red);">
    <div style="font-size:0.9375rem;font-weight:700;margin-bottom:0.75rem;">
        <i class="bi bi-lightning-fill" style="color:var(--sa-red);"></i> Start from a Template
    </div>
    <p style="font-size:0.8125rem;color:var(--sa-text-muted);margin-bottom:1rem;">
        Choose a pre-filled template to get started quickly, or scroll down to create a blank page.
    </p>
    <div class="row g-3">
        @foreach([
            ['key'=>'privacy', 'icon'=>'bi-shield-lock-fill',   'label'=>'Privacy Policy',     'desc'=>'GDPR-ready privacy policy covering data collection, usage, and user rights.'],
            ['key'=>'terms',   'icon'=>'bi-file-text-fill',     'label'=>'Terms & Conditions', 'desc'=>'Platform usage rules, prohibited content, and liability limitations.'],
            ['key'=>'help',    'icon'=>'bi-question-circle-fill','label'=>'Help Center',        'desc'=>'Step-by-step guides on posting listings, managing accounts, and staying safe.'],
            ['key'=>'faq',     'icon'=>'bi-chat-left-text-fill', 'label'=>'FAQ',               'desc'=>'Quick answers to the most common questions from your community.'],
        ] as $tpl)
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.pages.create', ['template' => $tpl['key']]) }}"
                   style="display:block;padding:1rem;border:1.5px solid var(--sa-border);border-radius:var(--sa-radius-lg);text-decoration:none;color:var(--sa-text);transition:var(--sa-transition);"
                   onmouseover="this.style.borderColor='var(--sa-red)';this.style.background='var(--sa-red-light)';"
                   onmouseout="this.style.borderColor='var(--sa-border)';this.style.background='transparent';">
                    <i class="bi {{ $tpl['icon'] }}" style="font-size:1.5rem;color:var(--sa-red);margin-bottom:0.5rem;display:block;"></i>
                    <div style="font-weight:700;margin-bottom:0.25rem;">{{ $tpl['label'] }}</div>
                    <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $tpl['desc'] }}</div>
                </a>
            </div>
        @endforeach
    </div>
    <div style="margin-top:0.75rem;padding-top:0.75rem;border-top:1px solid var(--sa-border-light);font-size:0.75rem;color:var(--sa-text-muted);">
        Or continue below to create a blank page.
    </div>
</div>
@else
<div class="sa-alert sa-alert-success mb-4">
    <i class="bi bi-magic"></i>
    Template applied: <strong>{{ \App\Models\Page::TYPES[$template] ?? $template }}</strong>.
    Review and customise the content before saving.
</div>
@endif

@php
    // Merge template data as a stub $page object so the form partial reads defaults
    $page = $templateData ? (object) array_merge([
        'title' => '', 'slug' => '', 'content' => '', 'excerpt' => '',
        'meta_title' => '', 'meta_description' => '', 'featured_image' => null,
        'status' => 'draft', 'page_type' => 'general',
        'show_in_nav' => false, 'nav_order' => 0,
    ], $templateData) : null;
@endphp

<form action="{{ route('admin.pages.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.pages._form')
    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('admin.pages.index') }}" class="sa-btn sa-btn-outline">Cancel</a>
        <button type="submit" class="sa-btn sa-btn-primary">
            <i class="bi bi-check-lg"></i> Create Page
        </button>
    </div>
</form>
@endsection

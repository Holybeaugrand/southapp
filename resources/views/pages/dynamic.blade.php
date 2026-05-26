@extends('layouts.app')
@section('title', $page->effective_meta_title)

@if($page->meta_description)
    @push('meta')
        <meta name="description" content="{{ $page->meta_description }}">
    @endpush
@endif

@section('content')
<div class="sa-page" style="max-width:800px;">

    @if($page->featured_image_url)
        <div style="width:100%;border-radius:var(--sa-radius-lg);overflow:hidden;margin-bottom:1.5rem;">
            <img src="{{ $page->featured_image_url }}" alt="{{ $page->title }}"
                 style="width:100%;max-height:320px;object-fit:cover;display:block;">
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('home') }}" class="text-secondary" style="font-size:0.8125rem;">
            <i class="bi bi-house"></i> Home
        </a>
        <span class="text-secondary" style="font-size:0.8125rem;"> / {{ $page->title }}</span>
    </div>

    <h1 style="font-size:1.75rem;font-weight:900;letter-spacing:-0.02em;margin-bottom:0.75rem;">
        {{ $page->title }}
    </h1>

    @if($page->excerpt)
        <p style="font-size:1.0625rem;color:var(--sa-text-secondary);line-height:1.65;margin-bottom:1.5rem;">
            {{ $page->excerpt }}
        </p>
        <div class="sa-divider"></div>
    @endif

    <div class="sa-page-content" style="font-size:0.9375rem;line-height:1.8;color:var(--sa-text-secondary);">
        {!! $page->content !!}
    </div>

    @if($page->published_at)
        <div class="sa-divider mt-4"></div>
        <p style="font-size:0.75rem;color:var(--sa-text-muted);">
            Last updated {{ $page->updated_at->format('d M Y') }}
        </p>
    @endif

</div>
@endsection

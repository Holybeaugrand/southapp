@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="sa-page sa-page-wide py-3">
    <h1 class="mb-3">All Categories</h1>

    @foreach($categories as $cat)
        <div class="sa-card mb-3">
            <a href="{{ route('listings.index', ['category' => $cat->id]) }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none" style="color:var(--sa-text);">
                <div class="sa-cat-icon"><i class="bi {{ $cat->icon }}"></i></div>
                <div class="flex-grow-1">
                    <strong style="font-size:0.9375rem;">{{ $cat->name }}</strong>
                    <span class="text-secondary" style="font-size:0.75rem;display:block;">{{ $cat->listings_count }} {{ Str::plural('listing', $cat->listings_count) }}</span>
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
            </a>
            @if($cat->subcategories->count())
                <div class="px-3 pb-3">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($cat->subcategories as $sub)
                            <a href="{{ route('listings.index', ['category' => $cat->id, 'subcategory' => $sub->id]) }}" class="sa-chip" style="font-size:0.75rem;padding:0.375rem 0.75rem;">
                                {{ $sub->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endforeach
</div>
@endsection

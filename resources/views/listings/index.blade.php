@extends('layouts.app')
@section('title', 'Browse Listings')

@section('content')
<div class="sa-page sa-page-wide py-3">
    {{-- Search bar --}}
    <form action="{{ route('listings.index') }}" method="GET" class="mb-3">
        <div class="sa-search-bar mb-3">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search listings..." autocomplete="off">
        </div>

        {{-- Filter chips --}}
        <div class="sa-scroll-row mb-3" style="gap:0.5rem;">
            <button type="button" class="sa-chip" onclick="document.getElementById('filterPanel').classList.toggle('d-none')">
                <i class="bi bi-sliders"></i> Filters
            </button>
            @foreach($categories->take(6) as $cat)
                <a href="{{ route('listings.index', array_merge(request()->query(), ['category' => $cat->id])) }}"
                   class="sa-chip {{ request('category') == $cat->id ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        {{-- Expandable filter panel --}}
        <div id="filterPanel" class="sa-card sa-card-body mb-3 {{ request()->hasAny(['city','condition','price_min','price_max']) ? '' : 'd-none' }}">
            <div class="row g-2">
                <div class="col-6">
                    <select name="category" class="sa-input" style="font-size:0.8125rem;">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <select name="city" class="sa-input" style="font-size:0.8125rem;">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ request('city') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <input type="number" name="price_min" class="sa-input" placeholder="Min price" value="{{ request('price_min') }}" style="font-size:0.8125rem;">
                </div>
                <div class="col-6">
                    <input type="number" name="price_max" class="sa-input" placeholder="Max price" value="{{ request('price_max') }}" style="font-size:0.8125rem;">
                </div>
                <div class="col-6">
                    <select name="condition" class="sa-input" style="font-size:0.8125rem;">
                        <option value="">Any Condition</option>
                        <option value="new" {{ request('condition') == 'new' ? 'selected' : '' }}>New</option>
                        <option value="like_new" {{ request('condition') == 'like_new' ? 'selected' : '' }}>Like New</option>
                        <option value="good" {{ request('condition') == 'good' ? 'selected' : '' }}>Good</option>
                        <option value="fair" {{ request('condition') == 'fair' ? 'selected' : '' }}>Fair</option>
                    </select>
                </div>
                <div class="col-6">
                    <select name="sort" class="sa-input" style="font-size:0.8125rem;">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm sa-btn-block">Apply Filters</button>
                </div>
            </div>
        </div>
    </form>

    {{-- Results count --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <p class="mb-0" style="font-size:0.8125rem;color:var(--sa-text-secondary);">
            <strong>{{ $listings->total() }}</strong> {{ Str::plural('listing', $listings->total()) }} found
        </p>
        @if(request()->hasAny(['q','category','city','condition','price_min','price_max']))
            <a href="{{ route('listings.index') }}" style="font-size:0.8125rem;font-weight:600;">Clear all</a>
        @endif
    </div>

    {{-- Ad: Listings Top --}}
    @include('components.ad-slot', ['position' => 'listings_top'])

    {{-- Grid --}}
    @if($listings->count())
        <div class="sa-listing-grid">
            @foreach($listings as $listing)
                @include('components.listing-card', ['listing' => $listing])
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4 sa-pagination">
            {{ $listings->links('vendor.pagination.bootstrap-5') }}
        </div>
    @else
        <div class="sa-empty">
            <i class="bi bi-search"></i>
            <h3>No listings found</h3>
            <p>Try adjusting your search or filters</p>
            <a href="{{ route('listings.index') }}" class="sa-btn sa-btn-outline sa-btn-sm">Clear Filters</a>
        </div>
    @endif
</div>
@endsection

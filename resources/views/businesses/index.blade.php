@extends('layouts.app')
@section('title', 'Community Businesses')

@section('content')
<div class="sa-page sa-page-wide py-3">
    {{-- Header --}}
    <div class="sa-biz-header mb-4">
        <div class="sa-biz-header-content">
            <h1><i class="bi bi-shop"></i> Community Businesses</h1>
            <p>Discover and support businesses from our community</p>
        </div>
        @auth
            <a href="{{ route('businesses.create') }}" class="sa-btn sa-btn-primary sa-btn-sm">
                <i class="bi bi-plus-lg"></i> List Your Business
            </a>
        @endauth
    </div>

    {{-- Category Pills --}}
    @if($categories->count())
        <div class="sa-scroll-row mb-3" style="gap:0.5rem;">
            <a href="{{ route('businesses.index', request()->except('category')) }}" class="sa-chip {{ !request('category') ? 'active' : '' }}">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('businesses.index', array_merge(request()->except('category'), ['category' => $cat->id])) }}"
                   class="sa-chip {{ request('category') == $cat->id ? 'active' : '' }}">
                    <i class="bi {{ $cat->icon }}"></i> {{ $cat->name }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- Search & Filters --}}
    <form action="{{ route('businesses.index') }}" method="GET" class="sa-biz-filters mb-4">
        <div class="sa-biz-search">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search businesses..." class="sa-input">
        </div>
        <select name="city" class="sa-input sa-biz-filter-select" onchange="this.form.submit()">
            <option value="">All Cities</option>
            @foreach($cities as $city)
                <option value="{{ $city->id }}" {{ request('city') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
            @endforeach
        </select>
        <select name="sort" class="sa-input sa-biz-filter-select" onchange="this.form.submit()">
            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest</option>
            <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>A–Z</option>
            <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Most Popular</option>
        </select>
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
    </form>

    {{-- Featured Businesses --}}
    @if($featured->count() && !request('q') && !request('category'))
        <div class="mb-section">
            <div class="sa-section-header">
                <h2><i class="bi bi-star-fill" style="color:#F5A623;font-size:0.875rem;"></i> Featured</h2>
            </div>
            <div class="sa-scroll-row">
                @foreach($featured as $biz)
                    <div class="sa-scroll-card" style="width:260px;">
                        @include('businesses._card', ['business' => $biz])
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Results --}}
    @if($businesses->count())
        <div class="sa-biz-grid">
            @foreach($businesses as $biz)
                @include('businesses._card', ['business' => $biz])
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4 sa-pagination">
            {{ $businesses->links('vendor.pagination.bootstrap-5') }}
        </div>
    @else
        <div class="sa-empty">
            <i class="bi bi-shop-window"></i>
            <h3>No businesses found</h3>
            <p>Be the first to list your business in the community!</p>
            @auth
                <a href="{{ route('businesses.create') }}" class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-plus-lg"></i> List Your Business</a>
            @endauth
        </div>
    @endif
</div>
@endsection

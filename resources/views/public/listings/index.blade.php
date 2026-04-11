@extends('layouts.app')

@section('content')
    <section class="search-filter-card p-4">
        <x-section-heading
            title="Search the marketplace"
            subtitle="Filter by keyword, category, city, price, and condition."
        />

        <form method="GET" action="{{ route('listings.index') }}">
            <div class="row g-3">
                <div class="col-12 col-lg-4">
                    <input type="text" name="q" class="form-control" placeholder="Search listings" value="{{ $activeFilters['q'] ?? '' }}">
                </div>
                <div class="col-6 col-lg-2">
                    <select name="category" class="form-select">
                        <option value="">Category</option>
                        @foreach($navigationCategories as $category)
                            <option value="{{ $category->slug }}" @selected(($activeFilters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <select name="city" class="form-select">
                        <option value="">City</option>
                        @foreach($navigationCities as $city)
                            <option value="{{ $city->slug }}" @selected(($activeFilters['city'] ?? '') === $city->slug)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-1">
                    <input type="number" name="min_price" class="form-control" placeholder="Min" value="{{ $activeFilters['min_price'] ?? '' }}">
                </div>
                <div class="col-6 col-lg-1">
                    <input type="number" name="max_price" class="form-control" placeholder="Max" value="{{ $activeFilters['max_price'] ?? '' }}">
                </div>
                <div class="col-6 col-lg-1">
                    <select name="condition" class="form-select">
                        <option value="">Condition</option>
                        @foreach($listingConditions as $condition)
                            <option value="{{ $condition }}" @selected(($activeFilters['condition'] ?? '') === $condition)>{{ $condition }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-1">
                    <button type="submit" class="btn btn-premium w-100">Go</button>
                </div>
            </div>
        </form>
    </section>

    @auth
        <section class="surface-card p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h3 class="mb-1">Save this search</h3>
                    <p class="meta-copy">Keep your favorite filters in your account for fast access later.</p>
                </div>
                <form method="POST" action="{{ route('saved-searches.store') }}" class="d-flex flex-wrap gap-2">
                    @csrf
                    <input type="hidden" name="name" value="{{ ($activeFilters['q'] ?? 'Community search') }}">
                    <input type="hidden" name="q" value="{{ $activeFilters['q'] ?? '' }}">
                    <button type="submit" class="btn btn-premium-soft">Save search</button>
                </form>
            </div>
        </section>
    @endauth

    <section class="premium-panel p-4">
        <x-section-heading
            :title="$listings->total().' listings found'"
            subtitle="Fresh results tuned for mobile browsing."
        />

        <div class="listing-grid">
            @forelse($listings as $listing)
                <x-listing-card :listing="$listing" />
            @empty
                <x-empty-state title="No listings match those filters" message="Try widening the search or removing one of the selected filters." icon="search" />
            @endforelse
        </div>

        <div class="mt-4">
            {{ $listings->links() }}
        </div>
    </section>
@endsection

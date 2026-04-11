@extends('layouts.app')

@section('content')
    <section class="premium-panel p-4">
        <x-section-heading
            title="Marketplace categories"
            subtitle="Quickly jump into the sections the community uses most."
        />

        <div class="categories-grid">
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="category-tile">
                    <div class="category-tile__icon"><i class="bi bi-{{ $category->icon }}"></i></div>
                    <h3 class="mt-3">{{ $category->name }}</h3>
                    <p>{{ $category->live_listings_count }} active listings</p>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @foreach($category->subcategories->take(4) as $subcategory)
                            <span class="category-chip">{{ $subcategory->name }}</span>
                        @endforeach
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection

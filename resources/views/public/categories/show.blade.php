@extends('layouts.app')

@section('content')
    <section class="premium-panel p-4">
        <x-section-heading
            :title="$category->name"
            :subtitle="$category->description"
            action-label="Back to categories"
            :action-url="route('categories.index')"
        />

        <div class="d-flex flex-wrap gap-2 mb-4">
            @foreach($category->subcategories as $subcategory)
                <span class="category-chip">{{ $subcategory->name }}</span>
            @endforeach
        </div>

        <div class="listing-grid">
            @forelse($listings as $listing)
                <x-listing-card :listing="$listing" />
            @empty
                <x-empty-state title="No listings in this category yet" message="This section is ready for the community's next listing." icon="grid" />
            @endforelse
        </div>

        <div class="mt-4">
            {{ $listings->links() }}
        </div>
    </section>
@endsection

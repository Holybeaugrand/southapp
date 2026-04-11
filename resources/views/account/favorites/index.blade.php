@extends('layouts.app')

@section('content')
    <section class="premium-panel p-4">
        <x-section-heading title="Favorites" subtitle="Saved listings you want to revisit quickly." />

        <div class="listing-grid">
            @forelse($favorites as $listing)
                <x-listing-card :listing="$listing" />
            @empty
                <x-empty-state title="No favorites yet" message="Save listings from search results or listing detail pages." icon="heart" action-label="Browse listings" :action-url="route('listings.index')" />
            @endforelse
        </div>

        <div class="mt-4">{{ $favorites->links() }}</div>
    </section>
@endsection

@props(['listing'])

<a href="{{ route('listings.show', $listing) }}" class="sa-listing-card">
    <div class="sa-listing-img">
        @if($listing->images->isNotEmpty())
            <img src="{{ asset('storage/' . ($listing->images->firstWhere('is_cover', true)?->path ?? $listing->images->first()->path)) }}"
                 alt="{{ $listing->title }}" loading="lazy">
        @else
            <img src="https://placehold.co/400x300/FAF8F6/9A9A9A?text=No+Photo" alt="No photo" loading="lazy">
        @endif
        @if($listing->is_featured)
            <span class="sa-badge sa-badge-red">Featured</span>
        @elseif($listing->condition === 'new')
            <span class="sa-badge condition-new">New</span>
        @endif
    </div>
    <div class="sa-listing-info">
        <div class="sa-listing-price">{{ $listing->formatted_price }}</div>
        <div class="sa-listing-title">{{ $listing->title }}</div>
        <div class="sa-listing-meta">
            <i class="bi bi-geo-alt"></i>
            <span>{{ $listing->city->name ?? 'Unknown' }}</span>
            <span>&middot;</span>
            <span>{{ $listing->created_at->diffForHumans(short: true) }}</span>
        </div>
        @if($listing->relationLoaded('user') && $listing->user)
            @include('components.user-badges', ['user' => $listing->user, 'context' => 'card', 'size' => 'sm', 'primary' => true])
        @endif
    </div>
</a>

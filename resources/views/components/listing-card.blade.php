@props(['listing'])

@php
    $cover = $listing->cover_image_path ? asset('storage/'.$listing->cover_image_path) : null;
    $sellerName = $listing->user->sellerProfile?->display_name ?? $listing->user->name;
@endphp

<article class="listing-card">
    <div class="listing-card__media {{ $cover ? '' : 'listing-card__media--placeholder' }}">
        @if($cover)
            <img src="{{ $cover }}" alt="{{ $listing->title }}" loading="lazy" class="listing-card__image skeleton-media">
        @else
            <div class="listing-card__placeholder">
                <span>{{ strtoupper(substr($listing->title, 0, 1)) }}</span>
            </div>
        @endif

        <div class="listing-card__top">
            <span class="listing-chip">{{ $listing->condition }}</span>

            @auth
                <form method="POST" action="{{ route('favorites.toggle', $listing) }}" class="favorite-form" data-async>
                    @csrf
                    <button type="submit" class="icon-action {{ $listing->isFavoritedBy(auth()->user()) ? 'is-saved' : '' }}" aria-label="Save listing">
                        <i class="bi bi-heart{{ $listing->isFavoritedBy(auth()->user()) ? '-fill' : '' }}"></i>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="icon-action" aria-label="Save listing">
                    <i class="bi bi-heart"></i>
                </a>
            @endauth
        </div>
    </div>

    <div class="listing-card__body">
        <div class="listing-card__price">{{ $listing->presentPrice() }}</div>
        <a href="{{ route('listings.show', $listing) }}" class="listing-card__title">{{ $listing->title }}</a>
        <div class="listing-card__meta">
            <span><i class="bi bi-geo-alt"></i>{{ $listing->city?->name ?? 'South Africa' }}</span>
            <span><i class="bi bi-person-badge"></i>{{ $sellerName }}</span>
        </div>
        <p class="listing-card__excerpt">{{ \Illuminate\Support\Str::limit($listing->description, 90) }}</p>

        <div class="listing-card__footer">
            <span class="text-muted">Updated {{ optional($listing->last_refreshed_at ?? $listing->updated_at)->diffForHumans() }}</span>
            <a href="{{ route('listings.show', $listing) }}" class="btn btn-premium-soft btn-sm">View</a>
        </div>
    </div>
</article>

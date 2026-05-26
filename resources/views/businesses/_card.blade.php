<a href="{{ route('businesses.show', $business) }}" class="sa-biz-card">
    <div class="sa-biz-card-cover">
        @if($business->cover_url)
            <img src="{{ $business->cover_url }}" alt="{{ $business->name }}" loading="lazy">
        @else
            <div class="sa-biz-card-cover-placeholder">
                <i class="bi {{ $business->category->icon ?? 'bi-shop' }}"></i>
            </div>
        @endif
        @if($business->is_featured)
            <span class="sa-badge sa-badge-red sa-biz-card-badge">Featured</span>
        @endif
        @if($business->is_verified)
            <span class="sa-biz-verified-tick"><i class="bi bi-patch-check-fill"></i></span>
        @endif
    </div>
    <div class="sa-biz-card-body">
        <div class="sa-biz-card-logo-row">
            @if($business->logo_url)
                <img src="{{ $business->logo_url }}" alt="" class="sa-biz-card-logo">
            @else
                <div class="sa-biz-card-logo sa-biz-card-logo-fallback">
                    <i class="bi {{ $business->category->icon ?? 'bi-shop' }}"></i>
                </div>
            @endif
            <div class="sa-biz-card-info">
                <h3 class="sa-biz-card-name">{{ $business->name }}</h3>
                <span class="sa-biz-card-cat">
                    <i class="bi {{ $business->category->icon ?? 'bi-tag' }}"></i>
                    {{ $business->category->name ?? 'Uncategorized' }}
                </span>
            </div>
        </div>
        @include('components.business-badges', ['business' => $business, 'context' => 'card', 'size' => 'xs', 'max' => 3])
        <p class="sa-biz-card-desc">{{ Str::limit($business->short_description ?? $business->description, 80) }}</p>
        <div class="sa-biz-card-footer">
            @if($business->city)
                <span class="sa-biz-card-meta"><i class="bi bi-geo-alt"></i> {{ $business->city->name }}</span>
            @endif
            @if($business->phone || $business->whatsapp)
                <span class="sa-biz-card-meta"><i class="bi bi-telephone"></i> Contact</span>
            @endif
        </div>
    </div>
</a>

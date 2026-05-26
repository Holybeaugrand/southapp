<a href="{{ route('groups.show', $group) }}" class="sa-biz-card">
    <div class="sa-biz-card-cover">
        @if($group->cover_url)
            <img src="{{ $group->cover_url }}" alt="{{ $group->title }}" loading="lazy">
        @else
            <div class="sa-biz-card-cover-placeholder">
                <i class="bi {{ $group->category->icon ?? 'bi-people' }}"></i>
            </div>
        @endif
    </div>
    <div class="sa-biz-card-body">
        <div class="sa-biz-card-logo-row">
            <div class="sa-biz-card-logo sa-biz-card-logo-fallback">
                <i class="bi {{ $group->category->icon ?? 'bi-people' }}"></i>
            </div>
            <div class="sa-biz-card-info">
                <h3 class="sa-biz-card-name">{{ $group->title }}</h3>
                <span class="sa-biz-card-cat">
                    <i class="bi {{ $group->category->icon ?? 'bi-tag' }}"></i>
                    {{ $group->category->name ?? 'General' }}
                </span>
            </div>
        </div>
        <p class="sa-biz-card-desc">{{ Str::limit($group->short_description ?? $group->description, 80) }}</p>
        <div class="sa-biz-card-footer">
            @if($group->location)
                <span class="sa-biz-card-meta"><i class="bi bi-geo-alt"></i> {{ Str::limit($group->location, 22) }}</span>
            @endif
            @if($group->members_count > 0)
                <span class="sa-biz-card-meta"><i class="bi bi-people"></i> {{ number_format($group->members_count) }}</span>
            @endif
        </div>
    </div>
</a>

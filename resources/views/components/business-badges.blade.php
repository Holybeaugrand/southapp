{{--
    Usage:
    @include('components.business-badges', ['business' => $business])
    @include('components.business-badges', ['business' => $business, 'context' => 'card'])
    @include('components.business-badges', ['business' => $business, 'context' => 'listing'])
    @include('components.business-badges', ['business' => $business, 'context' => 'profile'])
    @include('components.business-badges', ['business' => $business, 'max' => 2, 'size' => 'sm'])
--}}

@php
    $context = $context ?? 'all';
    $max     = $max ?? 10;
    $size    = $size ?? 'default'; // default | sm | xs

    $badges = $business->visibleBadges ?? collect();

    if ($context === 'card') {
        $badges = $badges->where('show_on_card', true);
    } elseif ($context === 'listing') {
        $badges = $badges->where('show_on_listings', true);
    } elseif ($context === 'profile') {
        $badges = $badges->where('show_on_profile', true);
    }

    $badges = $badges->take($max);
@endphp

@if($badges->isNotEmpty())
    <span class="sa-user-badges sa-user-badges-{{ $size }}">
        @foreach($badges as $badge)
            <span class="sa-user-badge sa-user-badge-{{ $size }}" style="--badge-color:{{ $badge->color }};--badge-bg:{{ $badge->bg_color }};" title="{{ $badge->name }}">
                <i class="bi {{ $badge->icon }}"></i>{{ $size !== 'xs' ? ' ' . $badge->label : '' }}
            </span>
        @endforeach
    </span>
@endif

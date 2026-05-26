{{--
    Usage:
    @include('components.user-badges', ['user' => $user])                         — all badges
    @include('components.user-badges', ['user' => $user, 'context' => 'card'])     — only show_on_card
    @include('components.user-badges', ['user' => $user, 'context' => 'listing'])  — only show_on_listings
    @include('components.user-badges', ['user' => $user, 'context' => 'profile'])  — only show_on_profile
    @include('components.user-badges', ['user' => $user, 'max' => 2])             — limit count
    @include('components.user-badges', ['user' => $user, 'primary' => true])      — only primary badge
--}}

@php
    $context = $context ?? 'all';
    $max     = $max ?? 10;
    $primary = $primary ?? false;
    $size    = $size ?? 'default'; // default | sm | xs

    $badges = $user->visibleBadges ?? collect();

    if ($context === 'card') {
        $badges = $badges->where('show_on_card', true);
    } elseif ($context === 'listing') {
        $badges = $badges->where('show_on_listings', true);
    } elseif ($context === 'profile') {
        $badges = $badges->where('show_on_profile', true);
    }

    if ($primary && $badges->isNotEmpty()) {
        $badges = $badges->take(1);
    } else {
        $badges = $badges->take($max);
    }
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

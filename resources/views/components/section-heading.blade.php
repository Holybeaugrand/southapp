@props([
    'title',
    'subtitle' => null,
    'actionLabel' => null,
    'actionUrl' => null,
])

<div class="section-heading">
    <div>
        <h2>{{ $title }}</h2>
        @if($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
    </div>

    @if($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="btn btn-premium-soft btn-sm">{{ $actionLabel }}</a>
    @endif
</div>

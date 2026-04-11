@props([
    'title',
    'message',
    'icon' => 'inbox',
    'actionLabel' => null,
    'actionUrl' => null,
])

<div class="empty-state-card">
    <div class="empty-state-card__icon">
        <i class="bi bi-{{ $icon }}"></i>
    </div>
    <h3>{{ $title }}</h3>
    <p>{{ $message }}</p>
    @if($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="btn btn-premium">{{ $actionLabel }}</a>
    @endif
</div>

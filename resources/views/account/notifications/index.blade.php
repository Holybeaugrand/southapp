@extends('layouts.app')

@section('content')
    <section class="premium-panel p-4">
        <x-section-heading title="Notifications" subtitle="Updates about moderation, inquiries, and listing activity." />

        <div class="d-grid gap-3">
            @forelse($notifications as $notification)
                <article class="surface-card p-4">
                    <div class="d-flex justify-content-between gap-3">
                        <div>
                            <strong>{{ $notification->title }}</strong>
                            <p class="meta-copy mt-2">{{ $notification->body }}</p>
                        </div>
                        <span class="text-muted small">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                </article>
            @empty
                <x-empty-state title="No notifications yet" message="Marketplace updates will appear here." icon="bell" />
            @endforelse
        </div>

        <div class="mt-4">{{ $notifications->links() }}</div>
    </section>
@endsection

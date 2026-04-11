@extends('layouts.app')

@section('content')
    <section class="premium-panel p-4">
        <x-section-heading title="My listings" subtitle="Manage drafts, pending moderation, published, and sold items." action-label="Post a listing" :action-url="route('account.listings.create')" />

        <div class="listing-grid">
            @forelse($listings as $listing)
                <div class="d-grid gap-3">
                    <x-listing-card :listing="$listing" />
                    <div class="surface-card p-3">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <span class="status-pill status-pill--{{ $listing->status }}">{{ ucfirst($listing->status) }}</span>
                            <div class="table-actions">
                                <a href="{{ route('account.listings.edit', $listing) }}" class="btn btn-premium-soft btn-sm">Edit</a>
                                @if($listing->status !== 'sold')
                                    <form method="POST" action="{{ route('account.listings.mark-sold', $listing) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-premium-outline btn-sm">Mark sold</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <x-empty-state title="Nothing posted yet" message="Start by publishing your first community listing." icon="plus-circle" action-label="Post a listing" :action-url="route('account.listings.create')" />
            @endforelse
        </div>

        <div class="mt-4">{{ $listings->links() }}</div>
    </section>
@endsection

@extends('layouts.app')

@php($showMobileTabBar = false)

@section('content')
    <section class="admin-table-card">
        <x-section-heading title="Manage promoted listings" subtitle="Toggle promotion for high-visibility inventory." />

        <div class="d-grid gap-3">
            @foreach($listings as $listing)
                <article class="surface-card p-4 d-flex flex-column flex-lg-row justify-content-between gap-3">
                    <div>
                        <strong>{{ $listing->title }}</strong>
                        <p class="meta-copy mt-2">{{ $listing->user->name }} • {{ $listing->city?->name ?? 'N/A' }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.promoted-listings.update', $listing) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn {{ $listing->is_promoted ? 'btn-premium-outline' : 'btn-premium' }}">
                            {{ $listing->is_promoted ? 'Remove promotion' : 'Promote listing' }}
                        </button>
                    </form>
                </article>
            @endforeach
        </div>

        <div class="mt-4">{{ $listings->links() }}</div>
    </section>
@endsection

@extends('layouts.app')
@section('title', 'Saved Items')

@section('content')
<div class="sa-page py-3">
    <h1 class="mb-3">Saved Items</h1>

    @if($listings->count())
        <div class="sa-listing-grid">
            @foreach($listings as $listing)
                @include('components.listing-card', ['listing' => $listing])
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4 sa-pagination">
            {{ $listings->links('vendor.pagination.bootstrap-5') }}
        </div>
    @else
        <div class="sa-empty">
            <i class="bi bi-heart"></i>
            <h3>No saved items</h3>
            <p>Tap the heart icon on any listing to save it here</p>
            <a href="{{ route('listings.index') }}" class="sa-btn sa-btn-primary sa-btn-sm">Browse Listings</a>
        </div>
    @endif
</div>
@endsection

@extends('layouts.app')
@section('title', 'List Your Business')

@section('content')
<div class="sa-page py-3">
    <a href="{{ route('businesses.index') }}" class="sa-back-link mb-3"><i class="bi bi-arrow-left"></i> Businesses</a>
    <h1 class="mb-1">List Your Business</h1>
    <p style="font-size:0.8125rem;color:var(--sa-text-secondary);margin-bottom:1.5rem;">Share your business with the community. It will be reviewed before going live.</p>

    <form action="{{ route('businesses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('businesses._form')

        <button type="submit" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block mt-3">
            <i class="bi bi-check-lg"></i> Submit for Review
        </button>
    </form>
</div>
@endsection

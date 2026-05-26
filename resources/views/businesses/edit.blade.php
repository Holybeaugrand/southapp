@extends('layouts.app')
@section('title', 'Edit Business')

@section('content')
<div class="sa-page py-3">
    <a href="{{ route('account.businesses') }}" class="sa-back-link mb-3"><i class="bi bi-arrow-left"></i> My Businesses</a>
    <h1 class="mb-3">Edit Business</h1>

    <form action="{{ route('businesses.update', $business) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('businesses._form', ['business' => $business])

        <button type="submit" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block mt-3">
            <i class="bi bi-check-lg"></i> Save Changes
        </button>
    </form>
</div>
@endsection

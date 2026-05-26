@extends('layouts.admin')
@section('title', 'Edit Business')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('admin.businesses.index') }}" class="sa-back-link mb-1"><i class="bi bi-arrow-left"></i> Businesses</a>
        <h1 class="mb-0">Edit Business</h1>
    </div>
    <a href="{{ route('businesses.show', $business) }}" class="sa-btn sa-btn-outline sa-btn-sm" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View</a>
</div>

@if($errors->any())
    <div class="sa-alert sa-alert-danger mb-3">
        <i class="bi bi-exclamation-circle"></i> Please fix the errors below.
    </div>
@endif

<form action="{{ route('admin.businesses.update', $business) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @include('businesses._form', ['business' => $business])

    <div class="sa-card sa-card-body mb-3">
        <h3 class="sa-form-section-title"><i class="bi bi-sliders"></i> Admin Options</h3>
        <div class="row g-3">
            <div class="col-sm-6">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="sa-badge {{ $business->is_featured ? 'sa-badge-red' : 'sa-badge-muted' }}">{{ $business->is_featured ? 'Featured' : 'Not Featured' }}</span>
                    <span class="sa-badge {{ $business->is_verified ? 'sa-badge-success' : 'sa-badge-muted' }}">{{ $business->is_verified ? 'Verified' : 'Not Verified' }}</span>
                </div>
                <div class="text-secondary" style="font-size:0.8125rem;">
                    Owner: <strong>{{ $business->user->name ?? '—' }}</strong> &middot; Status: <strong>{{ ucfirst($business->status) }}</strong>
                </div>
            </div>
            <div class="col-sm-6 text-sm-end">
                <div class="d-flex gap-2 justify-content-sm-end flex-wrap">
                    <a href="{{ route('admin.businesses.badges', ['q' => $business->name]) }}" class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-award"></i> Manage Badges</a>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.businesses.index') }}" class="sa-btn sa-btn-ghost">Cancel</a>
        <button type="submit" class="sa-btn sa-btn-primary"><i class="bi bi-check-lg"></i> Save Changes</button>
    </div>
</form>
@endsection

@extends('layouts.admin')
@section('title', 'Create Badge Type')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.badges.index') }}" class="sa-btn sa-btn-ghost sa-btn-icon" style="width:36px;height:36px;"><i class="bi bi-arrow-left"></i></a>
    <h1 class="mb-0">Create Badge Type</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('admin.badges.store') }}" method="POST">
            @csrf
            @include('admin.badges._form')
            <button type="submit" class="sa-btn sa-btn-primary"><i class="bi bi-check-lg"></i> Create Badge Type</button>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="sa-card sa-card-body">
            <h3 class="mb-3" style="font-size:0.9375rem;">Preview</h3>
            <div id="badgePreview" class="text-center py-3">
                <div class="sa-badge-type-icon mx-auto mb-2" id="previewIcon" style="background:#E8F5FD;color:#1D9BF0;">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <span class="sa-user-badge" id="previewBadge" style="--badge-color:#1D9BF0;--badge-bg:#E8F5FD;">
                    <i class="bi bi-patch-check-fill"></i> <span id="previewLabel">Verified</span>
                </span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
@include('admin.badges._preview_script')
@endpush
@endsection

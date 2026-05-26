@extends('layouts.admin')
@section('title', 'Edit Badge Type')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.badges.index') }}" class="sa-btn sa-btn-ghost sa-btn-icon" style="width:36px;height:36px;"><i class="bi bi-arrow-left"></i></a>
    <h1 class="mb-0">Edit: {{ $badge->name }}</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('admin.badges.update', $badge) }}" method="POST">
            @csrf @method('PUT')
            @include('admin.badges._form', ['badge' => $badge])
            <button type="submit" class="sa-btn sa-btn-primary"><i class="bi bi-check-lg"></i> Update Badge Type</button>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="sa-card sa-card-body">
            <h3 class="mb-3" style="font-size:0.9375rem;">Preview</h3>
            <div id="badgePreview" class="text-center py-3">
                <div class="sa-badge-type-icon mx-auto mb-2" id="previewIcon" style="background:{{ $badge->bg_color }};color:{{ $badge->color }};">
                    <i class="bi {{ $badge->icon }}"></i>
                </div>
                <span class="sa-user-badge" id="previewBadge" style="--badge-color:{{ $badge->color }};--badge-bg:{{ $badge->bg_color }};">
                    <i class="bi {{ $badge->icon }}"></i> <span id="previewLabel">{{ $badge->label }}</span>
                </span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
@include('admin.badges._preview_script')
@endpush
@endsection

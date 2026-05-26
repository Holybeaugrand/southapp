@extends('layouts.admin')
@section('title', 'Add Group')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('admin.groups.index') }}" class="sa-back-link mb-1"><i class="bi bi-arrow-left"></i> Groups</a>
        <h1 class="mb-0">Add Community Group</h1>
    </div>
</div>

@if($errors->any())
    <div class="sa-alert sa-alert-danger mb-3">
        <i class="bi bi-exclamation-circle"></i> Please fix the errors below.
    </div>
@endif

<form action="{{ route('admin.groups.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @include('admin.groups._form')

    <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.groups.index') }}" class="sa-btn sa-btn-ghost">Cancel</a>
        <button type="submit" class="sa-btn sa-btn-primary"><i class="bi bi-check-lg"></i> Create Group</button>
    </div>
</form>
@endsection

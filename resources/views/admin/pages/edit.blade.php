@extends('layouts.admin')
@section('title', 'Edit Page')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('admin.pages.index') }}" class="sa-btn sa-btn-ghost sa-btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="sa-admin-page-title mb-0">Edit Page</h1>
    </div>
    <div class="d-flex gap-2">
        @if($page->status === 'published')
            <a href="{{ route('page.show', $page->slug) }}" target="_blank"
               class="sa-btn sa-btn-outline sa-btn-sm">
                <i class="bi bi-eye"></i> Preview
            </a>
        @endif
        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST"
              onsubmit="return confirm('Delete this page? This cannot be undone.')">
            @csrf @method('DELETE')
            <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm text-danger">
                <i class="bi bi-trash"></i> Delete
            </button>
        </form>
    </div>
</div>

<form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.pages._form', ['edit' => true])
    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('admin.pages.index') }}" class="sa-btn sa-btn-outline">Cancel</a>
        <button type="submit" class="sa-btn sa-btn-primary">
            <i class="bi bi-check-lg"></i> Save Changes
        </button>
    </div>
</form>
@endsection

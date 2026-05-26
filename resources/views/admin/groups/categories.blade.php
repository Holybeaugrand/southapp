@extends('layouts.admin')
@section('title', 'Group Categories')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('admin.groups.index') }}" class="sa-back-link mb-1"><i class="bi bi-arrow-left"></i> Groups</a>
        <h1 class="mb-0">Group Categories</h1>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('admin.groups.seed-categories') }}" method="POST">
            @csrf
            <button class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-magic"></i> Seed Defaults</button>
        </form>
    </div>
</div>

{{-- Create Category --}}
<div class="sa-card sa-card-body mb-4">
    <h3 class="mb-3" style="font-size:0.9375rem;">Add New Category</h3>
    <form action="{{ route('admin.groups.store-category') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-sm-4">
                <input type="text" name="name" class="sa-input" placeholder="Category name" required>
            </div>
            <div class="col-sm-3">
                <input type="text" name="icon" class="sa-input" placeholder="bi-icon-name" value="bi-people" required>
            </div>
            <div class="col-sm-4">
                <input type="text" name="description" class="sa-input" placeholder="Description (optional)">
            </div>
            <div class="col-sm-1">
                <button class="sa-btn sa-btn-primary w-100"><i class="bi bi-plus-lg"></i></button>
            </div>
        </div>
    </form>
</div>

{{-- Categories List --}}
@if($categories->count())
    <div class="row g-3">
        @foreach($categories as $cat)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="sa-card sa-card-body h-100">
                    <div class="d-flex align-items-start gap-3">
                        <div class="sa-cat-icon" style="width:48px;height:48px;font-size:1.25rem;flex-shrink:0;">
                            <i class="bi {{ $cat->icon }}"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h3 class="mb-1" style="font-size:1rem;">{{ $cat->name }}</h3>
                            <p class="text-secondary mb-2" style="font-size:0.75rem;">{{ $cat->description ?: 'No description' }}</p>
                            <div class="d-flex align-items-center gap-2">
                                <span class="sa-badge {{ $cat->is_active ? 'sa-badge-success' : 'sa-badge-muted' }}" style="font-size:0.625rem;">
                                    {{ $cat->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <span style="font-size:0.6875rem;color:var(--sa-text-muted);">{{ $cat->groups_count ?? $cat->groups()->count() }} groups</span>
                            </div>
                        </div>
                        <form action="{{ route('admin.groups.destroy-category', $cat) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                            @csrf @method('DELETE')
                            <button class="sa-btn sa-btn-ghost sa-btn-icon" style="color:var(--sa-danger);"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="sa-empty">
        <i class="bi bi-tag"></i>
        <h3>No categories yet</h3>
        <p>Create categories or seed the defaults to get started.</p>
    </div>
@endif
@endsection

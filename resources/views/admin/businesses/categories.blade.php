@extends('layouts.admin')
@section('title', 'Business Categories')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('admin.businesses.index') }}" class="sa-back-link mb-1"><i class="bi bi-arrow-left"></i> Businesses</a>
        <h1 class="mb-0">Business Categories</h1>
    </div>
    <form action="{{ route('admin.businesses.seed-categories') }}" method="POST">
        @csrf
        <button class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-magic"></i> Seed Defaults</button>
    </form>
</div>

{{-- Add form --}}
<div class="sa-card sa-card-body mb-4">
    <h3 style="font-size:0.9375rem;font-weight:700;margin-bottom:0.75rem;">Add Category</h3>
    <form action="{{ route('admin.businesses.store-category') }}" method="POST" class="d-flex gap-2 flex-wrap align-items-end">
        @csrf
        <div class="sa-form-group">
            <label class="sa-label">Name</label>
            <input type="text" name="name" class="sa-input" required placeholder="Category name" style="width:180px;">
        </div>
        <div class="sa-form-group">
            <label class="sa-label">Slug</label>
            <input type="text" name="slug" class="sa-input" required placeholder="category-slug" style="width:180px;">
        </div>
        <div class="sa-form-group">
            <label class="sa-label">Icon</label>
            <input type="text" name="icon" class="sa-input" value="bi-shop" placeholder="bi-shop" style="width:140px;">
        </div>
        <div class="sa-form-group">
            <label class="sa-label">Order</label>
            <input type="number" name="sort_order" class="sa-input" value="0" min="0" style="width:80px;">
        </div>
        <button class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-plus-lg"></i> Add</button>
    </form>
</div>

@if($categories->count())
    <div class="sa-table-wrap">
        <table class="sa-table">
            <thead>
                <tr>
                    <th>Icon</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Businesses</th>
                    <th>Order</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                    <tr>
                        <td><i class="bi {{ $cat->icon }}" style="font-size:1.125rem;"></i></td>
                        <td style="font-weight:600;">{{ $cat->name }}</td>
                        <td style="font-size:0.75rem;color:var(--sa-text-muted);font-family:monospace;">{{ $cat->slug }}</td>
                        <td>{{ $cat->businesses_count }}</td>
                        <td>{{ $cat->sort_order }}</td>
                        <td>
                            <form action="{{ route('admin.businesses.destroy-category', $cat) }}" method="POST" onsubmit="return confirm('Delete?');">
                                @csrf @method('DELETE')
                                <button class="sa-btn sa-btn-ghost sa-btn-xs" style="color:var(--sa-danger);"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="sa-empty">
        <i class="bi bi-tag"></i>
        <h3>No categories yet</h3>
        <p>Click "Seed Defaults" to create the standard categories.</p>
    </div>
@endif
@endsection

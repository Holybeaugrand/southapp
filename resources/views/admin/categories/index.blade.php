@extends('layouts.admin')
@section('title', 'Manage Categories')

@section('content')
<h1 class="mb-4">Manage Categories</h1>

{{-- Add category form --}}
<div class="sa-card sa-card-body mb-4">
    <h3 class="mb-3">Add New Category</h3>
    <form action="{{ route('admin.categories.store') }}" method="POST" class="d-flex gap-2 align-items-end flex-wrap">
        @csrf
        <div class="flex-grow-1" style="min-width:160px;">
            <label class="sa-label">Name</label>
            <input type="text" name="name" class="sa-input" placeholder="Category name" required>
        </div>
        <div style="width:200px;">
            <label class="sa-label">Icon (Bootstrap Icons)</label>
            <input type="text" name="icon" class="sa-input" placeholder="bi-tag">
        </div>
        <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Add</button>
    </form>
</div>

@if(session('success'))
    <div class="sa-alert sa-alert-success mb-4"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="sa-alert sa-alert-danger mb-4"><i class="bi bi-exclamation-circle"></i> {{ session('error') }}</div>
@endif

<div class="sa-card">
    <div class="table-responsive">
        <table class="sa-table">
            <thead>
                <tr>
                    <th>Icon</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Subcategories</th>
                    <th>Listings</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                <tr>
                    <td><i class="bi {{ $cat->icon }}" style="font-size:1.25rem;color:var(--sa-red);"></i></td>
                    <td>
                        <strong style="font-size:0.875rem;">{{ $cat->name }}</strong>
                        @if($cat->is_service)
                            <span class="sa-badge ms-1" style="font-size:0.65rem;background:var(--sa-red-light);color:var(--sa-red);border:1px solid var(--sa-red-border);">
                                <i class="bi bi-briefcase-fill"></i> Service
                            </span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.categories.toggle-service', $cat) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="sa-btn sa-btn-sm {{ $cat->is_service ? 'sa-btn-red' : 'sa-btn-ghost' }}"
                                    title="{{ $cat->is_service ? 'Remove service flag' : 'Mark as service category' }}">
                                <i class="bi bi-briefcase{{ $cat->is_service ? '-fill' : '' }}"></i>
                                {{ $cat->is_service ? 'Service' : 'Standard' }}
                            </button>
                        </form>
                    </td>
                    <td style="font-size:0.8125rem;">{{ $cat->subcategories_count }}</td>
                    <td style="font-size:0.8125rem;">{{ $cat->listings_count }}</td>
                    <td>
                        <span class="sa-badge {{ $cat->is_active ? 'sa-badge-success' : 'sa-badge-muted' }}">
                            {{ $cat->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <form action="{{ route('admin.categories.toggle', $cat) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;">
                                    {{ $cat->is_active ? 'Hide' : 'Show' }}
                                </button>
                            </form>
                            @if($cat->is_service)
                                <form action="{{ route('admin.categories.seed-subcategories', $cat) }}" method="POST"
                                      onsubmit="return confirm('Seed all service subcategories into {{ addslashes($cat->name) }}?')">
                                    @csrf
                                    <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;color:var(--sa-red);"
                                            title="Auto-add service subcategories">
                                        <i class="bi bi-lightning-fill"></i> Seed Subs
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST"
                                  onsubmit="return confirm('Delete this category?')">
                                @csrf @method('DELETE')
                                <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;color:var(--sa-danger);">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 p-3 sa-card sa-card-body" style="border-left:3px solid var(--sa-red);font-size:0.8125rem;">
    <strong><i class="bi bi-briefcase-fill" style="color:var(--sa-red);"></i> Service Categories</strong><br>
    Toggling a category as <em>Service</em> enables service-specific fields (pricing model, booking preference, availability, certifications, etc.) on listing forms when that category is selected.<br>
    Use <em>Seed Subs</em> to auto-populate professional service subcategories (Plumbing, Legal, Photography, etc.) into the category.
</div>
@endsection

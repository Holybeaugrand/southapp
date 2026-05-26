@extends('layouts.admin')
@section('title', 'Manage Banners')

@section('content')
<h1 class="mb-4">Manage Banners</h1>

<div class="sa-card sa-card-body mb-4">
    <h3 class="mb-3">Add New Banner</h3>
    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-2">
            <div class="col-md-4">
                <label class="sa-label">Title</label>
                <input type="text" name="title" class="sa-input" placeholder="Banner title" required>
            </div>
            <div class="col-md-4">
                <label class="sa-label">Subtitle</label>
                <input type="text" name="subtitle" class="sa-input" placeholder="Optional subtitle">
            </div>
            <div class="col-md-4">
                <label class="sa-label">Image</label>
                <input type="file" name="image" class="sa-input" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="sa-label">Link URL</label>
                <input type="url" name="link_url" class="sa-input" placeholder="https://...">
            </div>
            <div class="col-md-4">
                <label class="sa-label">Button Text</label>
                <input type="text" name="button_text" class="sa-input" placeholder="Shop Now">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm sa-btn-block">Add Banner</button>
            </div>
        </div>
    </form>
</div>

<div class="sa-card">
    <div class="table-responsive">
        <table class="sa-table">
            <thead>
                <tr><th>Banner</th><th>Title</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                    <tr>
                        <td>
                            @if($banner->image)
                                <img src="{{ asset('storage/' . $banner->image) }}" style="width:80px;height:40px;object-fit:cover;border-radius:6px;" alt="">
                            @else
                                <div style="width:80px;height:40px;background:var(--sa-border-light);border-radius:6px;"></div>
                            @endif
                        </td>
                        <td>
                            <strong style="font-size:0.8125rem;">{{ $banner->title }}</strong>
                            @if($banner->subtitle)<div style="font-size:0.6875rem;color:var(--sa-text-muted);">{{ $banner->subtitle }}</div>@endif
                        </td>
                        <td><span class="sa-badge {{ $banner->is_active ? 'sa-badge-success' : 'sa-badge-muted' }}">{{ $banner->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;">{{ $banner->is_active ? 'Hide' : 'Show' }}</button>
                                </form>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                                    @csrf @method('DELETE')
                                    <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;color:var(--sa-danger);"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">No banners yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

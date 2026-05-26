@extends('layouts.admin')
@section('title', 'Edit Announcement')

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="sa-card sa-card-body mb-3">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h1 class="mb-2">Edit Announcement</h1>
                <p class="text-secondary mb-0" style="font-size:0.875rem;">
                    Editing: <strong>{{ $announcement->title }}</strong>
                </p>
            </div>
            <a href="{{ route('admin.announcements.index') }}" class="sa-btn sa-btn-outline sa-btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="sa-card sa-card-body">
                    <h4 style="font-size:0.9375rem;margin-bottom:1rem;"><i class="bi bi-file-text"></i> Content</h4>

                    <div class="mb-3">
                        <label class="sa-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="sa-input @error('title') is-invalid @enderror" value="{{ old('title', $announcement->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="sa-label">Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="sa-input @error('content') is-invalid @enderror" rows="8" required>{{ old('content', $announcement->content) }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="sa-label">Call-to-Action Text</label>
                            <input type="text" name="action_text" class="sa-input @error('action_text') is-invalid @enderror" value="{{ old('action_text', $announcement->action_text) }}" placeholder="e.g., Learn More">
                            @error('action_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="sa-label">Call-to-Action URL</label>
                            <input type="text" name="action_url" class="sa-input @error('action_url') is-invalid @enderror" value="{{ old('action_url', $announcement->action_url) }}" placeholder="https://...">
                            @error('action_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="sa-label">Featured Image</label>
                        @if($announcement->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $announcement->image) }}" alt="" style="max-height:150px;border-radius:8px;">
                            </div>
                        @endif
                        <input type="file" name="image" class="sa-input @error('image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Max 2MB. Upload new image to replace current.</small>
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sa-card sa-card-body mb-3">
                    <h4 style="font-size:0.9375rem;margin-bottom:1rem;"><i class="bi bi-gear"></i> Settings</h4>

                    <div class="mb-3">
                        <label class="d-flex align-items-center gap-2 mb-3" style="cursor:pointer;">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $announcement->is_active) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--sa-red);">
                            <span><i class="bi bi-eye"></i> Active (visible to users)</span>
                        </label>
                    </div>

                    <div class="mb-3">
                        <label class="sa-label">Type <span class="text-danger">*</span></label>
                        <select name="type" class="sa-input @error('type') is-invalid @enderror" required>
                            @foreach($types as $type)
                                <option value="{{ $type }}" {{ old('type', $announcement->type) == $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="sa-label">Icon Class <small class="text-muted">(Bootstrap Icon)</small></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi {{ old('icon', $announcement->icon) ?: 'bi-circle' }}"></i></span>
                            <input type="text" name="icon" class="sa-input border-start-0 @error('icon') is-invalid @enderror" value="{{ old('icon', $announcement->icon) }}" placeholder="e.g., bi-info-circle">
                        </div>
                        <small class="text-muted">Leave empty for auto-selection based on type</small>
                        @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="sa-label">Color Theme <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach($colors as $color)
                                <label class="d-flex align-items-center gap-1" style="cursor:pointer;padding:0.5rem;border-radius:6px;border:2px solid {{ old('color', $announcement->color) == $color ? 'var(--bs-'.$color.')' : 'transparent' }};">
                                    <input type="radio" name="color" value="{{ $color }}" {{ old('color', $announcement->color) == $color ? 'checked' : '' }} required>
                                    <span class="badge bg-{{ $color }}">{{ ucfirst($color) }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                            <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $announcement->is_pinned) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--sa-red);">
                            <span><i class="bi bi-pin-angle"></i> Pin to top</span>
                        </label>
                        <small class="text-muted d-block">Pinned announcements appear first</small>
                    </div>
                </div>

                <div class="sa-card sa-card-body mb-3">
                    <h4 style="font-size:0.9375rem;margin-bottom:1rem;"><i class="bi bi-calendar"></i> Scheduling</h4>

                    <div class="mb-3">
                        <label class="sa-label">Publish Date</label>
                        <input type="datetime-local" name="published_at" class="sa-input @error('published_at') is-invalid @enderror" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}">
                        <small class="text-muted">Leave empty to publish immediately</small>
                        @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="sa-label">Expiry Date</label>
                        <input type="datetime-local" name="expires_at" class="sa-input @error('expires_at') is-invalid @enderror" value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d\TH:i')) }}">
                        <small class="text-muted">Optional - announcement will be hidden after this date</small>
                        @error('expires_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="sa-card sa-card-body mb-3" style="font-size:0.8125rem;">
                    <h4 style="font-size:0.9375rem;margin-bottom:1rem;"><i class="bi bi-info-circle"></i> Info</h4>
                    <div class="d-flex justify-content-between py-1" style="border-bottom:1px solid var(--sa-border-light);">
                        <span class="text-muted">Created:</span>
                        <span>{{ $announcement->created_at->format('M d, Y H:i') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1" style="border-bottom:1px solid var(--sa-border-light);">
                        <span class="text-muted">By:</span>
                        <span>{{ $announcement->user->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Last updated:</span>
                        <span>{{ $announcement->updated_at->format('M d, Y H:i') }}</span>
                    </div>
                </div>

                <button type="submit" class="sa-btn sa-btn-red w-100">
                    <i class="bi bi-save"></i> Save Changes
                </button>
            </div>
        </div>
    </form>

</div>
@endsection

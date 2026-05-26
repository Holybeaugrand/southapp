@php $g = $group ?? null; @endphp

{{-- Basic Info --}}
<div class="sa-card sa-card-body mb-3">
    <h3 class="sa-form-section-title"><i class="bi bi-people"></i> Basic Information</h3>

    <div class="sa-form-group mb-3">
        <label class="sa-label">Group Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="sa-input @error('title') is-invalid @enderror" value="{{ old('title', $g?->title) }}" required maxlength="120">
        @error('title') <div class="sa-form-error">{{ $message }}</div> @enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Category <span class="text-danger">*</span></label>
                <select name="group_category_id" class="sa-input @error('group_category_id') is-invalid @enderror" required>
                    <option value="">Select category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('group_category_id', $g?->group_category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('group_category_id') <div class="sa-form-error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Location</label>
                <input type="text" name="location" class="sa-input" value="{{ old('location', $g?->location) }}" placeholder="e.g. Johannesburg, Soweto">
            </div>
        </div>
    </div>

    <div class="sa-form-group mb-3">
        <label class="sa-label">Short Tagline <small class="text-secondary">(max 200 chars)</small></label>
        <input type="text" name="short_description" class="sa-input" value="{{ old('short_description', $g?->short_description) }}" maxlength="200" placeholder="One sentence describing the group">
    </div>

    <div class="sa-form-group">
        <label class="sa-label">Full Description <span class="text-danger">*</span></label>
        <textarea name="description" class="sa-input @error('description') is-invalid @enderror" rows="5" required maxlength="3000" placeholder="Describe the group, its purpose, activities, and who should join...">{{ old('description', $g?->description) }}</textarea>
        @error('description') <div class="sa-form-error">{{ $message }}</div> @enderror
    </div>
</div>

{{-- Cover Image --}}
<div class="sa-card sa-card-body mb-3">
    <h3 class="sa-form-section-title"><i class="bi bi-image"></i> Cover Image</h3>

    <div class="sa-form-group">
        @if($g?->cover_url)
            <div class="mb-2"><img src="{{ $g->cover_url }}" alt="" style="max-height:120px;border-radius:8px;"></div>
        @endif
        <input type="file" name="cover_image" class="sa-input" accept="image/*">
        <small class="text-secondary">Landscape format, recommended 1200×400, max 4MB</small>
        @error('cover_image') <div class="sa-form-error">{{ $message }}</div> @enderror
    </div>
</div>

{{-- Contact --}}
<div class="sa-card sa-card-body mb-3">
    <h3 class="sa-form-section-title"><i class="bi bi-whatsapp"></i> Contact (WhatsApp)</h3>

    <div class="row g-3">
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">WhatsApp Number</label>
                <input type="text" name="whatsapp" class="sa-input" value="{{ old('whatsapp', $g?->whatsapp) }}" placeholder="e.g. 081 234 5678">
                <small class="text-secondary">Users will click to message this number</small>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Contact Name</label>
                <input type="text" name="contact_name" class="sa-input" value="{{ old('contact_name', $g?->contact_name) }}" placeholder="Group admin name">
            </div>
        </div>
    </div>
</div>

{{-- Settings --}}
<div class="sa-card sa-card-body mb-3">
    <h3 class="sa-form-section-title"><i class="bi bi-sliders"></i> Settings</h3>

    <div class="row g-3">
        <div class="col-sm-4">
            <div class="sa-form-group">
                <label class="sa-label">Members Count</label>
                <input type="number" name="members_count" class="sa-input" value="{{ old('members_count', $g?->members_count ?? 0) }}" min="0">
            </div>
        </div>
        <div class="col-sm-4">
            <div class="sa-form-group">
                <label class="sa-label">Status</label>
                <select name="status" class="sa-input">
                    <option value="active" {{ old('status', $g?->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $g?->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="sa-form-group">
                <label class="sa-label">Sort Order</label>
                <input type="number" name="sort_order" class="sa-input" value="{{ old('sort_order', $g?->sort_order ?? 0) }}" min="0">
                <small class="text-secondary">Higher = shown first</small>
            </div>
        </div>
    </div>
</div>

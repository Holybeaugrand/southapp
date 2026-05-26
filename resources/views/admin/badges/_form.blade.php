@php $b = $badge ?? null; @endphp

<div class="sa-card sa-card-body mb-3">
    <h3 class="mb-3" style="font-size:0.9375rem;">Badge Identity</h3>
    <div class="row g-3">
        <div class="col-12 col-md-6">
            <div class="sa-form-group">
                <label class="sa-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="sa-input" id="badgeName" value="{{ old('name', $b?->name) }}" required placeholder="e.g. Verified Individual">
                @error('name') <div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="sa-form-group">
                <label class="sa-label">Public Label <span class="text-danger">*</span></label>
                <input type="text" name="label" class="sa-input" id="badgeLabel" value="{{ old('label', $b?->label) }}" required placeholder="e.g. Verified">
                @error('label') <div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-12">
            <div class="sa-form-group">
                <label class="sa-label">Description</label>
                <textarea name="description" class="sa-input" rows="2" placeholder="Admin-facing description...">{{ old('description', $b?->description) }}</textarea>
                @error('description') <div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<div class="sa-card sa-card-body mb-3">
    <h3 class="mb-3" style="font-size:0.9375rem;">Appearance</h3>
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="sa-form-group">
                <label class="sa-label">Bootstrap Icon <span class="text-danger">*</span></label>
                <input type="text" name="icon" class="sa-input" id="badgeIcon" value="{{ old('icon', $b?->icon ?? 'bi-patch-check-fill') }}" required placeholder="bi-patch-check-fill">
                <small class="text-secondary">e.g. bi-patch-check-fill, bi-shield-fill-check, bi-gem</small>
                @error('icon') <div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="sa-form-group">
                <label class="sa-label">Text / Icon Color <span class="text-danger">*</span></label>
                <div class="d-flex align-items-center gap-2">
                    <input type="color" name="color" id="badgeColor" value="{{ old('color', $b?->color ?? '#1D9BF0') }}" style="width:40px;height:36px;border:none;border-radius:6px;cursor:pointer;">
                    <input type="text" class="sa-input" id="badgeColorText" value="{{ old('color', $b?->color ?? '#1D9BF0') }}" style="max-width:110px;font-family:monospace;font-size:0.8125rem;" readonly>
                </div>
                @error('color') <div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="sa-form-group">
                <label class="sa-label">Background Color <span class="text-danger">*</span></label>
                <div class="d-flex align-items-center gap-2">
                    <input type="color" name="bg_color" id="badgeBgColor" value="{{ old('bg_color', $b?->bg_color ?? '#E8F5FD') }}" style="width:40px;height:36px;border:none;border-radius:6px;cursor:pointer;">
                    <input type="text" class="sa-input" id="badgeBgColorText" value="{{ old('bg_color', $b?->bg_color ?? '#E8F5FD') }}" style="max-width:110px;font-family:monospace;font-size:0.8125rem;" readonly>
                </div>
                @error('bg_color') <div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="sa-form-group">
                <label class="sa-label">Priority <span class="text-danger">*</span></label>
                <input type="number" name="priority" class="sa-input" value="{{ old('priority', $b?->priority ?? 10) }}" min="0" max="999" required>
                <small class="text-secondary">Higher = more prominent</small>
                @error('priority') <div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<div class="sa-card sa-card-body mb-3">
    <h3 class="mb-3" style="font-size:0.9375rem;">Visibility & Rules</h3>
    <div class="row g-3">
        @foreach([
            'is_active'         => ['Active', 'Badge type is enabled and can be assigned'],
            'is_public'         => ['Public', 'Visible to all users (not just admins)'],
            'requires_approval' => ['Requires Approval', 'Admin must approve before badge is active'],
            'show_on_profile'   => ['Show on Profile', 'Display on user profile and seller pages'],
            'show_on_listings'  => ['Show on Listings', 'Display on listing detail pages'],
            'show_on_card'      => ['Show on Cards', 'Display on listing cards in grid/scroll views'],
        ] as $field => [$title, $help])
            <div class="col-12 col-md-6">
                <label class="d-flex align-items-start gap-3 p-2" style="cursor:pointer;border:1px solid var(--sa-border-light);border-radius:var(--sa-radius);">
                    <input type="hidden" name="{{ $field }}" value="0">
                    <input type="checkbox" name="{{ $field }}" value="1" class="mt-1" style="accent-color:var(--sa-red);width:18px;height:18px;"
                        {{ old($field, $b ? $b->$field : ($field === 'requires_approval' || $field === 'is_active' || $field === 'is_public' || $field === 'show_on_profile' || $field === 'show_on_listings' ? true : false)) ? 'checked' : '' }}>
                    <div>
                        <strong style="font-size:0.875rem;">{{ $title }}</strong>
                        <div style="font-size:0.75rem;color:var(--sa-text-secondary);">{{ $help }}</div>
                    </div>
                </label>
            </div>
        @endforeach
    </div>
</div>

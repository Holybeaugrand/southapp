@php $edit = $edit ?? false; @endphp

<div class="row g-3">
    <div class="col-12">
        <div class="sa-form-group">
            <label class="sa-label">Slide Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="sa-input" required maxlength="120"
                   placeholder="e.g. Buy &amp; Sell in Your Community">
        </div>
    </div>
    <div class="col-12">
        <div class="sa-form-group">
            <label class="sa-label">Subtitle</label>
            <input type="text" name="subtitle" class="sa-input" maxlength="255"
                   placeholder="Optional supporting text below the title">
        </div>
    </div>
    <div class="col-sm-6">
        <div class="sa-form-group">
            <label class="sa-label">CTA Button Text</label>
            <input type="text" name="cta_text" class="sa-input" maxlength="60" placeholder="e.g. Shop Now">
        </div>
    </div>
    <div class="col-sm-6">
        <div class="sa-form-group">
            <label class="sa-label">CTA URL</label>
            <input type="text" name="cta_url" class="sa-input" placeholder="e.g. /listings">
        </div>
    </div>
    <div class="col-12">
        <div class="sa-form-group">
            <label class="sa-label">Background Image</label>
            <input type="file" name="image" class="sa-input" accept="image/jpeg,image/png,image/webp">
            <small class="text-secondary">Recommended: 1400×600px, max 4MB. Leave blank when editing to keep current image.</small>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="sa-form-group">
            <label class="sa-label">Overlay Opacity <small class="text-secondary">(0–100)</small></label>
            <input type="number" name="overlay_opacity" class="sa-input" min="0" max="100" value="40" placeholder="40">
        </div>
    </div>
    <div class="col-sm-4">
        <div class="sa-form-group">
            <label class="sa-label">Text Alignment</label>
            <select name="text_align" class="sa-input">
                <option value="center">Center</option>
                <option value="left">Left</option>
                <option value="right">Right</option>
            </select>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="sa-form-group">
            <label class="sa-label">Text Colour</label>
            <div class="d-flex gap-2 align-items-center">
                <input type="color" name="text_color" value="#ffffff" style="height:38px;width:52px;padding:2px;border-radius:8px;border:1px solid var(--sa-border);cursor:pointer;">
                <span class="text-secondary" style="font-size:0.75rem;">Default: white</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="sa-form-group">
            <label class="sa-label">Sort Order</label>
            <input type="number" name="sort_order" class="sa-input" min="0" value="0">
        </div>
    </div>
    <div class="col-sm-6 d-flex align-items-end pb-1">
        <div class="sa-form-group mb-0">
            <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" checked style="width:18px;height:18px;accent-color:var(--sa-red);">
                <span class="sa-label mb-0">Active (visible on homepage)</span>
            </label>
        </div>
    </div>
</div>

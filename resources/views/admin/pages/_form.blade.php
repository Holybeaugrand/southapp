@php $edit = $edit ?? false; $page = $page ?? null; @endphp

<div class="row g-4">

    {{-- Main content column --}}
    <div class="col-lg-8">
        <div class="sa-card sa-card-body mb-4">
            <div class="sa-form-section-title">Page Content</div>
            <div class="sa-form-group">
                <label class="sa-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="sa-input" required maxlength="200"
                       value="{{ old('title', $page->title ?? '') }}"
                       placeholder="Page title (also used as H1)"
                       id="pageTitle">
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Slug <small class="text-secondary">(auto-generated from title)</small></label>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-secondary" style="font-size:0.8125rem;white-space:nowrap;">/page/</span>
                    <input type="text" name="slug" class="sa-input" maxlength="200"
                           value="{{ old('slug', $page->slug ?? '') }}"
                           placeholder="my-page-slug" id="pageSlug">
                </div>
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Excerpt <small class="text-secondary">(optional short summary)</small></label>
                <textarea name="excerpt" class="sa-input" rows="2" maxlength="500"
                          placeholder="A brief summary of this page...">{{ old('excerpt', $page->excerpt ?? '') }}</textarea>
            </div>
            <div class="sa-form-group mb-0">
                <label class="sa-label">Page Content</label>
                <textarea name="content" id="pageContent" class="sa-input" rows="22"
                          style="font-family:monospace;font-size:0.8125rem;resize:vertical;"
                          placeholder="HTML content for this page…">{{ old('content', $page->content ?? '') }}</textarea>
                <small class="text-secondary">HTML is supported. Use headings, paragraphs, lists, etc.</small>
            </div>
        </div>

        <div class="sa-card sa-card-body">
            <div class="sa-form-section-title">SEO Settings</div>
            <div class="sa-form-group">
                <label class="sa-label">Meta Title <small class="text-secondary">(defaults to page title)</small></label>
                <input type="text" name="meta_title" class="sa-input" maxlength="200"
                       value="{{ old('meta_title', $page->meta_title ?? '') }}"
                       placeholder="SEO title for browser tab and search results">
            </div>
            <div class="sa-form-group mb-0">
                <label class="sa-label">Meta Description</label>
                <textarea name="meta_description" class="sa-input" rows="2" maxlength="300"
                          placeholder="Brief description for search engines (150–160 chars recommended)">{{ old('meta_description', $page->meta_description ?? '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Sidebar column --}}
    <div class="col-lg-4">

        {{-- Page Type --}}
        <div class="sa-card sa-card-body mb-4">
            <div class="sa-form-section-title">Page Type</div>
            <div class="sa-form-group mb-0">
                <label class="sa-label">Type</label>
                <select name="page_type" class="sa-input" id="pageTypeSelect">
                    @foreach(\App\Models\Page::TYPES as $val => $label)
                        <option value="{{ $val }}"
                                {{ old('page_type', $page->page_type ?? 'general') === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <small class="text-secondary d-block mt-1">
                    Legal page types (Privacy, Terms, FAQ, Help) are shown as links in the user profile settings area.
                </small>
            </div>
        </div>

        {{-- Publish --}}
        <div class="sa-card sa-card-body mb-4">
            <div class="sa-form-section-title">Publish</div>
            <div class="sa-form-group">
                <label class="sa-label">Status</label>
                <select name="status" class="sa-input">
                    <option value="draft"     {{ old('status', $page->status ?? 'draft') === 'draft'     ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $page->status ?? 'draft') === 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>
            <div class="sa-divider"></div>
            <div class="sa-form-group mb-0">
                <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                    <input type="checkbox" name="show_in_nav" value="1"
                           {{ old('show_in_nav', ($page->show_in_nav ?? false) ? '1' : '0') == '1' ? 'checked' : '' }}
                           style="width:18px;height:18px;accent-color:var(--sa-red);">
                    <span class="sa-label mb-0">Show in Navigation</span>
                </label>
                <small class="text-secondary d-block mt-1">Adds this page to the app footer/nav links.</small>
            </div>
            <div class="sa-form-group mb-0 mt-3" id="navOrderField"
                 style="{{ old('show_in_nav', ($page->show_in_nav ?? false) ? '1' : '0') == '1' ? '' : 'display:none;' }}">
                <label class="sa-label">Nav Order</label>
                <input type="number" name="nav_order" class="sa-input" min="0"
                       value="{{ old('nav_order', $page->nav_order ?? 0) }}">
            </div>
        </div>

        {{-- Featured Image --}}
        <div class="sa-card sa-card-body">
            <div class="sa-form-section-title">Featured Image</div>
            <div class="sa-form-group mb-0">
                @if(isset($page) && $page->featured_image)
                    <img src="{{ $page->featured_image_url }}" alt=""
                         style="width:100%;height:120px;object-fit:cover;border-radius:var(--sa-radius);margin-bottom:0.75rem;">
                @endif
                <input type="file" name="featured_image" class="sa-input"
                       accept="image/jpeg,image/png,image/webp">
                <small class="text-secondary">Recommended: 1200×630px for social sharing.</small>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Auto-slug from title
const titleEl = document.getElementById('pageTitle');
const slugEl  = document.getElementById('pageSlug');
if (titleEl && slugEl && !slugEl.value) {
    titleEl.addEventListener('input', function () {
        slugEl.value = this.value.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-');
    });
}

// Toggle nav order field
document.querySelector('[name="show_in_nav"]')?.addEventListener('change', function () {
    const field = document.getElementById('navOrderField');
    if (field) field.style.display = this.checked ? '' : 'none';
});
</script>
@endpush

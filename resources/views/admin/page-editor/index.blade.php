@extends('layouts.admin')
@section('title', 'Page Editor')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h1 class="mb-0">Page Editor</h1>
        <p class="text-secondary mb-0" style="font-size:0.8125rem;">Manage frontend content, branding &amp; media without touching code</p>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('admin.page-editor.seed') }}" method="POST">
            @csrf
            <button class="sa-btn sa-btn-outline sa-btn-sm"><i class="bi bi-magic"></i> Seed Defaults</button>
        </form>
        <button type="button" class="sa-btn sa-btn-outline sa-btn-sm" data-bs-toggle="modal" data-bs-target="#addBlockModal">
            <i class="bi bi-plus-lg"></i> Add Block
        </button>
    </div>
</div>

@if(empty($sections))
    <div class="sa-empty">
        <i class="bi bi-easel"></i>
        <h3>No content blocks yet</h3>
        <p>Click "Seed Defaults" to create the initial editable content, or add blocks manually.</p>
    </div>
@else
    {{-- Section tabs --}}
    <div class="sa-editor-tabs mb-4">
        @foreach($sections as $sec)
            @php $meta = $sectionMeta[$sec] ?? ['label' => ucfirst($sec), 'icon' => 'bi-grid', 'desc' => '']; @endphp
            <a href="{{ route('admin.page-editor.index', ['section' => $sec]) }}"
               class="sa-editor-tab {{ $activeSection === $sec ? 'active' : '' }}">
                <i class="bi {{ $meta['icon'] }}"></i>
                <span>{{ $meta['label'] }}</span>
            </a>
        @endforeach
    </div>

    @php $meta = $sectionMeta[$activeSection] ?? ['label' => ucfirst($activeSection), 'icon' => 'bi-grid', 'desc' => '']; @endphp
    <div class="sa-card sa-card-body mb-3" style="background:linear-gradient(135deg,var(--sa-red-light),#fff);border-left:4px solid var(--sa-red);">
        <div class="d-flex align-items-center gap-3">
            <i class="bi {{ $meta['icon'] }}" style="font-size:1.5rem;color:var(--sa-red);"></i>
            <div>
                <strong>{{ $meta['label'] }}</strong>
                @if($meta['desc'])
                    <div style="font-size:0.8125rem;color:var(--sa-text-secondary);">{{ $meta['desc'] }}</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Editor form --}}
    <form id="editorForm" method="POST">
        @csrf
        <div class="row g-3">
            {{-- LEFT: Edit fields --}}
            <div class="col-lg-8">
                @foreach($contents as $i => $c)
                    <div class="sa-card sa-card-body mb-3 sa-editor-block" data-key="{{ $c->key }}">
                        <input type="hidden" name="items[{{ $i }}][id]" value="{{ $c->id }}">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <div>
                                <label class="sa-label mb-0">{{ $c->label }}</label>
                                <div style="font-size:0.6875rem;color:var(--sa-text-muted);font-family:monospace;">{{ $c->key }}</div>
                            </div>
                            <div class="d-flex gap-1">
                                @if($c->hasDraft())
                                    <span class="sa-badge sa-badge-warning" style="font-size:0.625rem;">Draft</span>
                                @endif
                                <a href="{{ route('admin.page-editor.history', $c) }}" class="sa-btn sa-btn-ghost" style="font-size:0.6875rem;padding:0.15rem 0.4rem;" title="Version history">
                                    <i class="bi bi-clock-history"></i>
                                </a>
                                <form action="{{ route('admin.page-editor.reset', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Reset to default?');">
                                    @csrf
                                    <button class="sa-btn sa-btn-ghost" style="font-size:0.6875rem;padding:0.15rem 0.4rem;" title="Reset to default">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.page-editor.destroy-block', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this content block permanently?');">
                                    @csrf @method('DELETE')
                                    <button class="sa-btn sa-btn-ghost" style="font-size:0.6875rem;padding:0.15rem 0.4rem;color:var(--sa-danger);" title="Delete block">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        @if($c->type === 'text')
                            <input type="text" name="items[{{ $i }}][val]" class="sa-input sa-editor-input"
                                   value="{{ $c->draft_value ?? $c->value }}"
                                   placeholder="{{ $c->meta['placeholder'] ?? '' }}"
                                   data-key="{{ $c->key }}">
                        @elseif($c->type === 'textarea' || $c->type === 'html')
                            <textarea name="items[{{ $i }}][val]" class="sa-input sa-editor-input" rows="4"
                                      data-key="{{ $c->key }}"
                                      placeholder="{{ $c->meta['placeholder'] ?? '' }}">{{ $c->draft_value ?? $c->value }}</textarea>
                        @elseif($c->type === 'color')
                            <div class="d-flex align-items-center gap-2">
                                <input type="color" name="items[{{ $i }}][val]" class="sa-editor-input"
                                       value="{{ $c->draft_value ?? $c->value ?? '#000000' }}"
                                       data-key="{{ $c->key }}"
                                       style="width:48px;height:40px;border:none;border-radius:8px;cursor:pointer;">
                                <code class="sa-color-label">{{ $c->draft_value ?? $c->value }}</code>
                            </div>
                        @elseif($c->type === 'image')
                            <div class="sa-editor-image-field">
                                @if($c->value)
                                    <div class="sa-editor-image-preview mb-2">
                                        <img src="{{ $c->value }}" alt="{{ $c->label }}" style="max-height:100px;max-width:200px;border-radius:8px;object-fit:contain;">
                                    </div>
                                @endif
                                <div class="d-flex gap-2 align-items-center flex-wrap">
                                    <form action="{{ route('admin.page-editor.upload-image') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
                                        @csrf
                                        <input type="hidden" name="content_id" value="{{ $c->id }}">
                                        <input type="file" name="image" accept="image/*" class="sa-input" style="max-width:260px;font-size:0.8125rem;">
                                        <button class="sa-btn sa-btn-primary sa-btn-sm"><i class="bi bi-upload"></i> Upload</button>
                                    </form>
                                    @if($c->value)
                                        <form action="{{ route('admin.page-editor.remove-image') }}" method="POST" onsubmit="return confirm('Remove this image?');">
                                            @csrf
                                            <input type="hidden" name="content_id" value="{{ $c->id }}">
                                            <button class="sa-btn sa-btn-ghost sa-btn-sm" style="color:var(--sa-danger);"><i class="bi bi-trash"></i> Remove</button>
                                        </form>
                                    @endif
                                </div>
                                <input type="hidden" name="items[{{ $i }}][val]" value="{{ $c->draft_value ?? $c->value }}">
                            </div>
                        @elseif($c->type === 'url')
                            <input type="url" name="items[{{ $i }}][val]" class="sa-input sa-editor-input"
                                   value="{{ $c->draft_value ?? $c->value }}"
                                   placeholder="https://..." data-key="{{ $c->key }}">
                        @else
                            <textarea name="items[{{ $i }}][val]" class="sa-input sa-editor-input" rows="4"
                                      data-key="{{ $c->key }}">{{ $c->draft_value ?? $c->value }}</textarea>
                        @endif

                        @if($c->meta['help'] ?? false)
                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-top:0.25rem;">{{ $c->meta['help'] }}</div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- RIGHT: Preview + Actions --}}
            <div class="col-lg-4">
                <div class="sa-card sa-card-body mb-3" style="position:sticky;top:80px;">
                    <h3 class="mb-3" style="font-size:0.9375rem;"><i class="bi bi-eye"></i> Live Preview</h3>
                    <div id="livePreview" class="sa-live-preview mb-3">
                        @include('admin.page-editor._preview', ['contents' => $contents, 'activeSection' => $activeSection])
                    </div>

                    <div class="d-flex flex-column gap-2">
                        <button type="submit" formaction="{{ route('admin.page-editor.publish') }}" class="sa-btn sa-btn-primary sa-btn-block">
                            <i class="bi bi-cloud-arrow-up"></i> Publish Changes
                        </button>
                        <button type="submit" formaction="{{ route('admin.page-editor.save-draft') }}" class="sa-btn sa-btn-outline sa-btn-block">
                            <i class="bi bi-save"></i> Save Draft
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endif

{{-- Add Block Modal --}}
<div class="modal fade" id="addBlockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:var(--sa-radius);border:none;">
            <form action="{{ route('admin.page-editor.add-block') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title">Add Content Block</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="sa-form-group mb-3">
                        <label class="sa-label">Key <span class="text-danger">*</span></label>
                        <input type="text" name="key" class="sa-input" required placeholder="section.field_name">
                        <small class="text-secondary">Must be unique, e.g. "hero.badge_text"</small>
                    </div>
                    <div class="sa-form-group mb-3">
                        <label class="sa-label">Section <span class="text-danger">*</span></label>
                        <input type="text" name="section" class="sa-input" required placeholder="hero" value="{{ $activeSection ?? '' }}">
                    </div>
                    <div class="sa-form-group mb-3">
                        <label class="sa-label">Label <span class="text-danger">*</span></label>
                        <input type="text" name="label" class="sa-input" required placeholder="Human-readable name">
                    </div>
                    <div class="sa-form-group mb-3">
                        <label class="sa-label">Type <span class="text-danger">*</span></label>
                        <select name="type" class="sa-input" required>
                            <option value="text">Text (single line)</option>
                            <option value="textarea">Textarea (multi-line)</option>
                            <option value="html">HTML</option>
                            <option value="image">Image</option>
                            <option value="color">Color</option>
                            <option value="url">URL</option>
                            <option value="json">JSON</option>
                        </select>
                    </div>
                    <div class="sa-form-group">
                        <label class="sa-label">Default Value</label>
                        <input type="text" name="value" class="sa-input" placeholder="Optional">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="sa-btn sa-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="sa-btn sa-btn-primary"><i class="bi bi-plus-lg"></i> Add Block</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Live preview updater
document.querySelectorAll('.sa-editor-input').forEach(input => {
    input.addEventListener('input', function() {
        const key = this.dataset.key;
        const val = this.value;
        // Update preview elements matching this key
        document.querySelectorAll('[data-preview="' + key + '"]').forEach(el => {
            if (el.tagName === 'IMG') {
                el.src = val;
            } else if (el.hasAttribute('data-preview-style')) {
                el.style[el.dataset.previewStyle] = val;
            } else {
                el.textContent = val;
            }
        });
    });
});

// Color label sync
document.querySelectorAll('input[type="color"]').forEach(input => {
    input.addEventListener('input', function() {
        const label = this.closest('.d-flex')?.querySelector('.sa-color-label');
        if (label) label.textContent = this.value;
    });
});
</script>
@endpush
@endsection

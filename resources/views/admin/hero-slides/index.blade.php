@extends('layouts.admin')
@section('title', 'Hero Slides')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="sa-admin-page-title mb-0">Hero Slides</h1>
        <p class="text-secondary" style="font-size:0.8125rem;margin:0;">Manage the homepage hero carousel. Changes go live immediately.</p>
    </div>
    <button class="sa-btn sa-btn-primary sa-btn-sm" data-bs-toggle="modal" data-bs-target="#addSlideModal">
        <i class="bi bi-plus-lg"></i> Add Slide
    </button>
</div>

@if($slides->isEmpty())
    <div class="sa-empty">
        <i class="bi bi-images"></i>
        <h3>No slides yet</h3>
        <p>Add your first hero slide to enable the dynamic homepage carousel.</p>
        <button class="sa-btn sa-btn-primary sa-btn-sm" data-bs-toggle="modal" data-bs-target="#addSlideModal">
            <i class="bi bi-plus-lg"></i> Add First Slide
        </button>
    </div>
@else
    <div class="sa-card" style="overflow:hidden;">
        <table class="sa-table">
            <thead>
                <tr>
                    <th style="width:48px;">#</th>
                    <th style="width:80px;">Preview</th>
                    <th>Title</th>
                    <th>CTA</th>
                    <th style="width:80px;">Align</th>
                    <th style="width:80px;">Status</th>
                    <th style="width:110px;">Actions</th>
                </tr>
            </thead>
            <tbody id="slidesSortable">
                @foreach($slides as $slide)
                    <tr data-id="{{ $slide->id }}" style="cursor:grab;">
                        <td>
                            <i class="bi bi-grip-vertical text-secondary" style="font-size:1rem;"></i>
                        </td>
                        <td>
                            <img src="{{ $slide->image_url }}"
                                 alt="{{ $slide->title }}"
                                 style="width:64px;height:40px;object-fit:cover;border-radius:6px;border:1px solid var(--sa-border-light);">
                        </td>
                        <td>
                            <div style="font-weight:600;font-size:0.875rem;">{{ $slide->title }}</div>
                            @if($slide->subtitle)
                                <div class="text-secondary" style="font-size:0.75rem;">{{ Str::limit($slide->subtitle, 60) }}</div>
                            @endif
                        </td>
                        <td style="font-size:0.8125rem;">
                            @if($slide->cta_text)
                                <span class="sa-badge sa-badge-muted">{{ $slide->cta_text }}</span>
                            @else
                                <span class="text-secondary">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="sa-badge sa-badge-muted" style="text-transform:capitalize;">{{ $slide->text_align }}</span>
                        </td>
                        <td>
                            <span class="sa-badge {{ $slide->is_active ? 'sa-badge-green' : 'sa-badge-muted' }}">
                                {{ $slide->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="sa-btn sa-btn-ghost sa-btn-sm"
                                        onclick="openEditModal({{ $slide->toJson() }})"
                                        title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST"
                                      onsubmit="return confirm('Delete this slide?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="sa-btn sa-btn-ghost sa-btn-sm text-danger" title="Delete">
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
    <p class="text-secondary mt-2" style="font-size:0.75rem;">
        <i class="bi bi-info-circle"></i> Drag rows to reorder slides. Order saves automatically.
    </p>
@endif

{{-- ── Add Slide Modal ──────────────────────────── --}}
<div class="modal fade" id="addSlideModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:var(--sa-radius-lg);">
            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="mb-0" style="font-size:1.125rem;">Add Hero Slide</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.hero-slides._form')
                    <div class="d-flex gap-2 mt-4">
                        <button type="button" class="sa-btn sa-btn-outline flex-fill" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="sa-btn sa-btn-primary flex-fill">
                            <i class="bi bi-check-lg"></i> Create Slide
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ── Edit Slide Modal ─────────────────────────── --}}
<div class="modal fade" id="editSlideModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:var(--sa-radius-lg);">
            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="mb-0" style="font-size:1.125rem;">Edit Hero Slide</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editSlideForm" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    @include('admin.hero-slides._form', ['edit' => true])
                    <div class="d-flex gap-2 mt-4">
                        <button type="button" class="sa-btn sa-btn-outline flex-fill" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="sa-btn sa-btn-primary flex-fill">
                            <i class="bi bi-check-lg"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openEditModal(slide) {
    const form = document.getElementById('editSlideForm');
    form.action = '/admin/hero-slides/' + slide.id;
    form.querySelector('[name="title"]').value       = slide.title || '';
    form.querySelector('[name="subtitle"]').value    = slide.subtitle || '';
    form.querySelector('[name="cta_text"]').value    = slide.cta_text || '';
    form.querySelector('[name="cta_url"]').value     = slide.cta_url || '';
    form.querySelector('[name="overlay_opacity"]').value = slide.overlay_opacity ?? 40;
    form.querySelector('[name="text_align"]').value  = slide.text_align || 'center';
    form.querySelector('[name="text_color"]').value  = slide.text_color || '#ffffff';
    form.querySelector('[name="sort_order"]').value  = slide.sort_order ?? 0;
    form.querySelector('[name="is_active"]').checked = slide.is_active == 1;
    new bootstrap.Modal(document.getElementById('editSlideModal')).show();
}

// Drag-to-reorder
(function () {
    const tbody = document.getElementById('slidesSortable');
    if (!tbody) return;
    let dragging = null;
    tbody.querySelectorAll('tr').forEach(function (row) {
        row.setAttribute('draggable', 'true');
        row.addEventListener('dragstart', function () { dragging = row; row.style.opacity = '0.5'; });
        row.addEventListener('dragend',   function () { dragging = null; row.style.opacity = '1'; saveOrder(); });
        row.addEventListener('dragover',  function (e) {
            e.preventDefault();
            const after = getDragAfterElement(tbody, e.clientY);
            if (!after) tbody.appendChild(dragging);
            else tbody.insertBefore(dragging, after);
        });
    });

    function getDragAfterElement(container, y) {
        const els = [...container.querySelectorAll('tr:not([style*="opacity: 0.5"])')];
        return els.reduce(function (closest, child) {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            return offset < 0 && offset > closest.offset ? { offset, element: child } : closest;
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    function saveOrder() {
        const ids = [...tbody.querySelectorAll('tr')].map(function (r) { return r.dataset.id; });
        fetch('{{ route('admin.hero-slides.reorder') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ order: ids })
        });
    }
})();
</script>
@endpush
@endsection

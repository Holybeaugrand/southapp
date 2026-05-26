@extends('layouts.admin')
@section('title', 'Logo Management')

@push('styles')
<style>
.lm-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.25rem;
}
.lm-card {
    background: var(--sa-card);
    border: 1px solid var(--sa-border-light);
    border-radius: var(--sa-radius-lg);
    overflow: hidden;
    transition: box-shadow 0.18s ease, transform 0.18s ease;
}
.lm-card:hover { box-shadow: 0 4px 24px rgba(0,0,0,0.08); transform: translateY(-1px); }
.lm-card-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.125rem 0.75rem;
    border-bottom: 1px solid var(--sa-border-light);
}
.lm-card-icon {
    width: 36px; height: 36px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1rem; flex-shrink: 0;
}
.lm-card-title { font-size: 0.9375rem; font-weight: 700; color: var(--sa-text); }
.lm-card-desc  { font-size: 0.75rem; color: var(--sa-text-muted); margin-top: 0.125rem; }
.lm-card-body  { padding: 1.125rem; }
.lm-preview-zone {
    width: 100%;
    border: 2px dashed var(--sa-border);
    border-radius: var(--sa-radius);
    background: var(--sa-bg);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: border-color 0.2s, background 0.2s;
    min-height: 100px;
}
.lm-preview-zone.dragging { border-color: var(--sa-red); background: rgba(166,44,44,0.04); }
.lm-preview-zone.square   { aspect-ratio: 1/1; max-width: 140px; margin: 0 auto; }
.lm-preview-zone.wide     { aspect-ratio: 3/1; max-height: 80px; }
.lm-preview-zone input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
.lm-preview-zone img {
    max-width: 100%; max-height: 100%; object-fit: contain;
    position: absolute; inset: 0; width: 100%; height: 100%;
    padding: 8px;
}
.lm-preview-placeholder {
    display: flex; flex-direction: column; align-items: center;
    gap: 0.375rem; padding: 1rem; color: var(--sa-text-muted);
    pointer-events: none;
}
.lm-preview-placeholder i { font-size: 1.75rem; opacity: 0.4; }
.lm-preview-placeholder span { font-size: 0.7rem; text-align: center; }
.lm-upload-overlay {
    position: absolute; inset: 0;
    background: rgba(0,0,0,0.55);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 0.75rem; font-weight: 600;
    gap: 0.375rem; border-radius: inherit; display: none;
}
.lm-card-footer {
    padding: 0.75rem 1.125rem;
    border-top: 1px solid var(--sa-border-light);
    display: flex; align-items: center; justify-content: space-between;
    gap: 0.5rem;
}
.lm-hint { font-size: 0.6875rem; color: var(--sa-text-muted); }
.lm-status {
    font-size: 0.6875rem; font-weight: 600;
    display: flex; align-items: center; gap: 0.3rem;
}
.lm-status.ok  { color: var(--sa-success, #16a34a); }
.lm-status.none { color: var(--sa-text-muted); }
.lm-actions { display: flex; gap: 0.5rem; }
.lm-toast {
    position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 9999;
    background: #1a1a1a; color: #fff; border-radius: 10px;
    padding: 0.75rem 1.125rem; font-size: 0.8125rem; font-weight: 500;
    box-shadow: 0 8px 32px rgba(0,0,0,0.28);
    display: flex; align-items: center; gap: 0.5rem;
    transform: translateY(8px); opacity: 0;
    transition: transform 0.22s ease, opacity 0.22s ease;
    pointer-events: none;
}
.lm-toast.show { transform: translateY(0); opacity: 1; }
.lm-toast.success { border-left: 4px solid #22c55e; }
.lm-toast.error   { border-left: 4px solid #ef4444; }
</style>
@endpush

@section('content')
<div class="sa-admin-page-header mb-4">
    <div>
        <h1 class="sa-admin-page-title"><i class="bi bi-image-fill me-2" style="color:var(--sa-red);"></i>Logo Management</h1>
        <p class="sa-admin-page-subtitle">Upload and manage all logos, icons, and brand assets across the platform.</p>
    </div>
</div>

{{-- Info banner --}}
<div class="sa-alert mb-4" style="background:rgba(99,102,241,0.07);border:1px solid rgba(99,102,241,0.2);color:var(--sa-text);">
    <i class="bi bi-info-circle-fill" style="color:#6366F1;"></i>
    <span>Drag-and-drop or click any zone to upload. Changes to PWA icons automatically regenerate <code>manifest.webmanifest</code>. Logo changes take effect immediately on the frontend.</span>
</div>

<div class="lm-grid">
    @foreach($slots as $slotKey => $meta)
    @php
        $currentUrl = $current[$slotKey] ?? '';
        $hasImage   = !empty($currentUrl);
        $isSquare   = $meta['aspect'] === '1/1';
    @endphp
    <div class="lm-card" id="lm-card-{{ $slotKey }}">

        <div class="lm-card-header">
            <div class="lm-card-icon" style="background:{{ $meta['color'] }};">
                <i class="bi {{ $meta['icon'] }}"></i>
            </div>
            <div>
                <div class="lm-card-title">{{ $meta['label'] }}</div>
                <div class="lm-card-desc">{{ $meta['desc'] }}</div>
            </div>
        </div>

        <div class="lm-card-body">
            <div class="lm-preview-zone {{ $isSquare ? 'square' : 'wide' }}"
                 id="zone-{{ $slotKey }}"
                 data-slot="{{ $slotKey }}"
                 title="Click or drag to upload">
                <input type="file"
                       id="input-{{ $slotKey }}"
                       accept="image/png,image/jpeg,image/webp,image/svg+xml,image/x-icon,image/gif"
                       data-slot="{{ $slotKey }}">
                <img id="img-{{ $slotKey }}"
                     src="{{ $hasImage ? $currentUrl : '' }}"
                     alt="{{ $meta['label'] }}"
                     style="{{ $hasImage ? '' : 'display:none;' }}">
                <div class="lm-preview-placeholder" id="ph-{{ $slotKey }}" style="{{ $hasImage ? 'display:none;' : '' }}">
                    <i class="bi bi-cloud-upload"></i>
                    <span>Click to upload<br>or drag & drop</span>
                </div>
                <div class="lm-upload-overlay" id="overlay-{{ $slotKey }}">
                    <i class="bi bi-hourglass-split"></i> Uploading…
                </div>
            </div>
        </div>

        <div class="lm-card-footer">
            <div>
                <div class="lm-hint">{{ $meta['hint'] }}</div>
                <div class="lm-status {{ $hasImage ? 'ok' : 'none' }}" id="status-{{ $slotKey }}">
                    @if($hasImage)
                        <i class="bi bi-check-circle-fill"></i> Uploaded
                    @else
                        <i class="bi bi-dash-circle"></i> Not set
                    @endif
                </div>
            </div>
            <div class="lm-actions">
                <button type="button"
                        class="sa-btn sa-btn-ghost sa-btn-sm lm-remove-btn"
                        id="remove-{{ $slotKey }}"
                        data-slot="{{ $slotKey }}"
                        style="{{ $hasImage ? '' : 'display:none;' }}"
                        title="Remove / reset to default">
                    <i class="bi bi-trash3"></i>
                </button>
                <label for="input-{{ $slotKey }}" class="sa-btn sa-btn-sm sa-btn-outline" style="cursor:pointer;margin:0;">
                    <i class="bi bi-upload"></i> Upload
                </label>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Usage reference --}}
<div class="sa-card sa-card-body mt-4">
    <h3 style="font-size:0.9375rem;font-weight:700;margin-bottom:0.75rem;"><i class="bi bi-map me-2" style="color:var(--sa-red);"></i>Where Each Asset Is Used</h3>
    <div class="table-responsive">
        <table class="table table-sm" style="font-size:0.8125rem;">
            <thead><tr style="color:var(--sa-text-muted);">
                <th>Asset</th><th>Header</th><th>Footer</th><th>PWA Manifest</th><th>iOS</th><th>Android</th><th>Browser Tab</th>
            </tr></thead>
            <tbody>
                <tr><td>Main Logo</td>          <td><i class="bi bi-check text-success"></i></td><td>—</td><td>—</td><td>—</td><td>—</td><td>—</td></tr>
                <tr><td>Footer Logo</td>         <td>—</td><td><i class="bi bi-check text-success"></i></td><td>—</td><td>—</td><td>—</td><td>—</td></tr>
                <tr><td>App Icon 192×192</td>    <td>—</td><td>—</td><td><i class="bi bi-check text-success"></i></td><td>—</td><td><i class="bi bi-check text-success"></i></td><td>—</td></tr>
                <tr><td>App Icon 512×512</td>    <td>—</td><td>—</td><td><i class="bi bi-check text-success"></i></td><td>—</td><td><i class="bi bi-check text-success"></i></td><td>—</td></tr>
                <tr><td>Apple Touch Icon</td>    <td>—</td><td>—</td><td>—</td><td><i class="bi bi-check text-success"></i></td><td>—</td><td>—</td></tr>
                <tr><td>Favicon</td>             <td>—</td><td>—</td><td>—</td><td>—</td><td>—</td><td><i class="bi bi-check text-success"></i></td></tr>
            </tbody>
        </table>
    </div>
    <p style="font-size:0.75rem;color:var(--sa-text-muted);margin:0;">After uploading PWA icons, the manifest and service worker are regenerated automatically. Hard-refresh the browser or clear PWA cache to see icon changes on installed apps.</p>
</div>

<div class="lm-toast" id="lmToast"></div>
@endsection

@push('scripts')
<script>
(function() {
'use strict';

const CSRF        = '{{ csrf_token() }}';
const UPLOAD_URL  = '{{ route("admin.logo.upload") }}';
const REMOVE_URL  = '{{ route("admin.logo.remove") }}';

function showToast(msg, type) {
    const el = document.getElementById('lmToast');
    el.className = 'lm-toast ' + (type || 'success');
    el.innerHTML = '<i class="bi bi-' + (type === 'error' ? 'x-circle' : 'check-circle') + '-fill"></i> ' + msg;
    el.classList.add('show');
    clearTimeout(el._t);
    el._t = setTimeout(function(){ el.classList.remove('show'); }, 3500);
}

function setCardState(slot, uploading) {
    const overlay = document.getElementById('overlay-' + slot);
    const zone    = document.getElementById('zone-' + slot);
    if (overlay) overlay.style.display = uploading ? 'flex' : 'none';
    if (zone)    zone.style.pointerEvents = uploading ? 'none' : '';
}

function updateCard(slot, url) {
    const img      = document.getElementById('img-' + slot);
    const ph       = document.getElementById('ph-' + slot);
    const status   = document.getElementById('status-' + slot);
    const removeBtn = document.getElementById('remove-' + slot);
    if (url) {
        if (img) { img.src = url + '?v=' + Date.now(); img.style.display = ''; }
        if (ph)  ph.style.display = 'none';
        if (status) status.innerHTML = '<i class="bi bi-check-circle-fill"></i> Uploaded';
        if (status) status.className = 'lm-status ok';
        if (removeBtn) removeBtn.style.display = '';
    } else {
        if (img) img.style.display = 'none';
        if (ph)  ph.style.display = '';
        if (status) status.innerHTML = '<i class="bi bi-dash-circle"></i> Not set';
        if (status) status.className = 'lm-status none';
        if (removeBtn) removeBtn.style.display = 'none';
    }
}

document.querySelectorAll('input[type=file][data-slot]').forEach(function(input) {
    input.addEventListener('change', function() {
        const file = this.files[0];
        if (!file) return;
        const slot = this.dataset.slot;
        setCardState(slot, true);

        const fd = new FormData();
        fd.append('image', file);
        fd.append('slot', slot);
        fd.append('_token', CSRF);

        fetch(UPLOAD_URL, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: fd,
        })
        .then(function(r){ return r.json().then(function(d){ return { ok: r.ok, data: d }; }); })
        .then(function(res) {
            setCardState(slot, false);
            if (!res.ok || !res.data.success) {
                showToast(res.data.error || 'Upload failed.', 'error');
                return;
            }
            updateCard(slot, res.data.url);
            showToast(res.data.label + ' uploaded successfully.');
        })
        .catch(function() {
            setCardState(slot, false);
            showToast('Network error — please try again.', 'error');
        });

        this.value = '';
    });
});

document.querySelectorAll('.lm-remove-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const slot = this.dataset.slot;
        if (!confirm('Reset this logo to default?')) return;

        const fd = new FormData();
        fd.append('slot', slot);
        fd.append('_token', CSRF);

        fetch(REMOVE_URL, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: fd,
        })
        .then(function(r){ return r.json(); })
        .then(function(data) {
            if (data.success) {
                updateCard(slot, null);
                showToast('Reset to default.');
            }
        })
        .catch(console.error);
    });
});

document.querySelectorAll('.lm-preview-zone').forEach(function(zone) {
    zone.addEventListener('dragover', function(e) { e.preventDefault(); zone.classList.add('dragging'); });
    zone.addEventListener('dragleave', function() { zone.classList.remove('dragging'); });
    zone.addEventListener('drop', function(e) {
        e.preventDefault();
        zone.classList.remove('dragging');
        const file = e.dataTransfer.files[0];
        if (!file) return;
        const input = zone.querySelector('input[type=file]');
        if (!input) return;
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        input.dispatchEvent(new Event('change'));
    });
});

})();
</script>
@endpush

@extends('layouts.admin')
@section('title', 'Data Import / Export')

@push('styles')
<style>
/* ── Layout ── */
.da-tabs { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; border-bottom: 2px solid var(--sa-border-light); padding-bottom: 0; }
.da-tab {
    padding: 0.625rem 1.25rem; font-size: 0.875rem; font-weight: 600;
    border: none; background: none; cursor: pointer; color: var(--sa-text-muted);
    border-bottom: 3px solid transparent; margin-bottom: -2px;
    display: flex; align-items: center; gap: 0.4rem; border-radius: 0;
    transition: color 0.15s;
}
.da-tab.active { color: var(--sa-red); border-bottom-color: var(--sa-red); }
.da-panel { display: none; }
.da-panel.active { display: block; }

/* ── Group cards ── */
.da-group-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.da-group-card {
    border: 2px solid var(--sa-border-light);
    border-radius: var(--sa-radius-lg);
    background: var(--sa-card);
    padding: 1rem 1.125rem;
    cursor: pointer;
    transition: border-color 0.15s, box-shadow 0.15s;
    user-select: none;
    position: relative;
}
.da-group-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.07); }
.da-group-card.selected { border-color: var(--da-color, var(--sa-red)); box-shadow: 0 0 0 3px rgba(var(--da-rgb, 166,44,44), 0.12); }
.da-group-card input[type=checkbox] { position: absolute; top: 1rem; right: 1rem; width: 18px; height: 18px; cursor: pointer; accent-color: var(--da-color, var(--sa-red)); }
.da-group-icon { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.1rem; margin-bottom: 0.625rem; }
.da-group-label { font-size: 0.9rem; font-weight: 700; color: var(--sa-text); }
.da-group-tables { font-size: 0.7rem; color: var(--sa-text-muted); margin-top: 0.25rem; line-height: 1.5; }
.da-group-row-count { font-size: 0.75rem; font-weight: 700; color: var(--da-color, var(--sa-red)); margin-top: 0.4rem; }

/* ── File drop zone ── */
.da-drop-zone {
    border: 2px dashed var(--sa-border);
    border-radius: 14px;
    background: var(--sa-bg);
    padding: 3rem 1.5rem;
    text-align: center;
    cursor: pointer;
    position: relative;
    transition: border-color 0.2s, background 0.2s;
    margin-bottom: 1.25rem;
}
.da-drop-zone.dragging { border-color: var(--sa-red); background: rgba(166,44,44,0.04); }
.da-drop-zone input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
.da-drop-zone i.big { font-size: 2.5rem; color: var(--sa-text-muted); opacity: 0.45; display: block; margin-bottom: 0.5rem; }

/* ── Preview table ── */
.da-preview-table th { font-size: 0.75rem; font-weight: 700; color: var(--sa-text-muted); text-transform: uppercase; letter-spacing: 0.05em; padding: 0.5rem 0.75rem; }
.da-preview-table td { font-size: 0.8125rem; padding: 0.5rem 0.75rem; vertical-align: middle; }
.da-badge { display: inline-block; padding: 0.15rem 0.5rem; border-radius: 100px; font-size: 0.6875rem; font-weight: 700; }
.da-badge-ok { background: rgba(22,163,74,0.1); color: #16a34a; }
.da-badge-warn { background: rgba(245,158,11,0.12); color: #d97706; }
.da-badge-err { background: rgba(220,38,38,0.1); color: #dc2626; }

/* ── Mode toggle ── */
.da-mode-toggle { display: flex; gap: 0; border: 1px solid var(--sa-border-light); border-radius: 8px; overflow: hidden; margin-bottom: 1.25rem; }
.da-mode-btn { flex: 1; padding: 0.5rem 0.875rem; font-size: 0.8125rem; font-weight: 600; border: none; background: var(--sa-bg); color: var(--sa-text-muted); cursor: pointer; transition: background 0.15s, color 0.15s; }
.da-mode-btn.active { background: var(--sa-red); color: #fff; }

/* ── Result box ── */
.da-result { border-radius: 10px; padding: 0.875rem 1rem; font-size: 0.8125rem; display: none; }
.da-result.ok  { background: rgba(22,163,74,0.07); border: 1px solid rgba(22,163,74,0.2); }
.da-result.err { background: rgba(220,38,38,0.07); border: 1px solid rgba(220,38,38,0.2); }

/* ── Progress bar ── */
.da-progress { display: none; margin-bottom: 1rem; }
.da-progress-bar-wrap { height: 5px; background: var(--sa-border-light); border-radius: 5px; overflow: hidden; margin-top: 0.5rem; }
.da-progress-bar { height: 100%; background: linear-gradient(90deg, var(--sa-red), #b91c1c); border-radius: 5px; width: 0%; transition: width 0.3s; }

/* ── Select-all row ── */
.da-select-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.875rem; }
</style>
@endpush

@section('content')
<div class="sa-admin-page-header mb-4">
    <div>
        <h1 class="sa-admin-page-title"><i class="bi bi-arrow-left-right me-2" style="color:var(--sa-red);"></i>Data Import / Export</h1>
        <p class="sa-admin-page-subtitle">Export application data as JSON or import a previous export to restore records.</p>
    </div>
</div>

{{-- Tabs --}}
<div class="da-tabs">
    <button class="da-tab active" data-tab="export"><i class="bi bi-download"></i> Export Data</button>
    <button class="da-tab"        data-tab="import"><i class="bi bi-upload"></i> Import Data</button>
</div>

{{-- ═══ EXPORT PANEL ═══════════════════════════════════════════════════ --}}
<div class="da-panel active" id="da-panel-export">
    <div class="sa-card sa-card-body mb-4">
        <div class="da-select-row">
            <div>
                <div style="font-size:0.9375rem;font-weight:700;color:var(--sa-text);">Select entity groups to export</div>
                <div style="font-size:0.75rem;color:var(--sa-text-muted);">Each group bundles related database tables. The file will be a portable JSON you can import on any SouthApp instance.</div>
            </div>
            <div style="display:flex;gap:0.5rem;">
                <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" id="daSelectAll">Select all</button>
                <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" id="daSelectNone">Clear</button>
            </div>
        </div>

        <div class="da-group-grid">
            @foreach($groups as $key => $meta)
            @php
                $total = 0;
                foreach($meta['tables'] as $t) $total += ($counts[$t] ?? 0);
                $tablesList = implode(', ', $meta['tables']);
            @endphp
            <label class="da-group-card" id="da-card-{{ $key }}" style="--da-color:{{ $meta['color'] }};">
                <input type="checkbox" class="da-group-cb" value="{{ $key }}" checked>
                <div class="da-group-icon" style="background:{{ $meta['color'] }};"><i class="bi {{ $meta['icon'] }}"></i></div>
                <div class="da-group-label">{{ $meta['label'] }}</div>
                <div class="da-group-tables">{{ $tablesList }}</div>
                <div class="da-group-row-count"><i class="bi bi-database"></i> {{ number_format($total) }} rows</div>
            </label>
            @endforeach
        </div>

        <div id="daExportWarning" class="da-result err mb-3" style="display:none;">
            <i class="bi bi-exclamation-circle-fill" style="color:#dc2626;"></i> Please select at least one group to export.
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.75rem;">
            <span id="daExportSummary" style="font-size:0.8125rem;color:var(--sa-text-muted);"></span>
            <button type="button" id="daExportBtn" class="sa-btn sa-btn-red">
                <i class="bi bi-download"></i> Download JSON Export
            </button>
        </div>
    </div>
</div>

{{-- ═══ IMPORT PANEL ═══════════════════════════════════════════════════ --}}
<div class="da-panel" id="da-panel-import">
    <div class="sa-card sa-card-body">
        {{-- Danger warning --}}
        <div style="background:rgba(220,38,38,0.07);border:1px solid rgba(220,38,38,0.22);border-radius:10px;padding:0.875rem 1rem;margin-bottom:1.5rem;display:flex;gap:0.625rem;">
            <i class="bi bi-exclamation-triangle-fill" style="color:#dc2626;flex-shrink:0;margin-top:0.1rem;"></i>
            <div style="font-size:0.8125rem;color:var(--sa-text);">
                <strong>Caution.</strong> Importing data will modify live records in the <strong>{{ config('database.connections.mysql.database') }}</strong> database.
                Use <em>Upsert</em> to add/update without deleting, or <em>Truncate &amp; Replace</em> to fully reset a table.
                Always <strong>export a backup first</strong>.
            </div>
        </div>

        {{-- Step 1: Upload file --}}
        <div style="font-size:0.8125rem;font-weight:700;color:var(--sa-text);margin-bottom:0.75rem;display:flex;align-items:center;gap:0.4rem;">
            <span style="width:22px;height:22px;border-radius:50%;background:var(--sa-red);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:0.6875rem;font-weight:700;flex-shrink:0;">1</span>
            Upload JSON export file
        </div>
        <div class="da-drop-zone" id="daDropZone">
            <input type="file" id="daImportFile" accept=".json">
            <i class="bi bi-file-earmark-code big"></i>
            <div style="font-size:0.9rem;font-weight:600;color:var(--sa-text);">Drop JSON file here or <span style="color:var(--sa-red);">browse</span></div>
            <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Accepts .json export files up to 128 MB</div>
            <div id="daImportFileName" style="display:none;margin-top:0.875rem;">
                <span style="background:var(--sa-card);border:1px solid var(--sa-border-light);border-radius:8px;padding:0.35rem 0.75rem;font-size:0.8125rem;font-weight:600;display:inline-flex;align-items:center;gap:0.35rem;color:var(--sa-text);">
                    <i class="bi bi-file-earmark-check" style="color:#16a34a;"></i>
                    <span id="daImportFileNameText"></span>
                </span>
            </div>
        </div>

        {{-- Preview section (hidden until file loaded) --}}
        <div id="daImportPreviewSection" style="display:none;">
            {{-- File meta --}}
            <div style="background:var(--sa-bg);border:1px solid var(--sa-border-light);border-radius:10px;padding:0.875rem 1rem;margin-bottom:1.25rem;display:flex;flex-wrap:wrap;gap:0.875rem 2rem;">
                <div><span style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--sa-text-muted);">Source App</span><div style="font-size:0.875rem;font-weight:700;color:var(--sa-text);" id="daMeta_app">—</div></div>
                <div><span style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--sa-text-muted);">Format Version</span><div style="font-size:0.875rem;font-weight:700;color:var(--sa-text);" id="daMeta_version">—</div></div>
                <div><span style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--sa-text-muted);">Exported At</span><div style="font-size:0.875rem;font-weight:700;color:var(--sa-text);" id="daMeta_exported_at">—</div></div>
                <div><span style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--sa-text-muted);">Total Rows</span><div style="font-size:0.875rem;font-weight:700;color:var(--sa-text);" id="daMeta_total_rows">—</div></div>
            </div>

            {{-- Step 2: Mode --}}
            <div style="font-size:0.8125rem;font-weight:700;color:var(--sa-text);margin-bottom:0.625rem;display:flex;align-items:center;gap:0.4rem;">
                <span style="width:22px;height:22px;border-radius:50%;background:var(--sa-red);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:0.6875rem;font-weight:700;flex-shrink:0;">2</span>
                Choose import mode
            </div>
            <div class="da-mode-toggle" style="max-width:400px;">
                <button type="button" class="da-mode-btn active" data-mode="upsert">
                    <i class="bi bi-arrow-repeat"></i> Upsert (safe)
                </button>
                <button type="button" class="da-mode-btn" data-mode="truncate">
                    <i class="bi bi-trash3"></i> Truncate &amp; Replace
                </button>
            </div>
            <div id="daModeDescription" style="font-size:0.75rem;color:var(--sa-text-muted);margin-bottom:1.25rem;">
                <strong>Upsert:</strong> Adds new rows and updates existing ones by primary key. Existing rows not in the file are kept.
            </div>

            {{-- Step 3: Select tables --}}
            <div style="font-size:0.8125rem;font-weight:700;color:var(--sa-text);margin-bottom:0.625rem;display:flex;align-items:center;gap:0.4rem;">
                <span style="width:22px;height:22px;border-radius:50%;background:var(--sa-red);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:0.6875rem;font-weight:700;flex-shrink:0;">3</span>
                Review and select tables to import
            </div>
            <div style="display:flex;gap:0.5rem;margin-bottom:0.75rem;">
                <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" id="daImportSelectAll">Select all</button>
                <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" id="daImportSelectNone">Clear</button>
            </div>
            <div style="border:1px solid var(--sa-border-light);border-radius:10px;overflow:hidden;margin-bottom:1.25rem;">
                <table class="table da-preview-table mb-0">
                    <thead style="background:var(--sa-bg);">
                        <tr>
                            <th style="width:32px;"></th>
                            <th>Table</th>
                            <th>Group</th>
                            <th>Rows in file</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="daPreviewTableBody"></tbody>
                </table>
            </div>

            {{-- Progress --}}
            <div class="da-progress" id="daImportProgress">
                <div style="font-size:0.8125rem;color:var(--sa-text-muted);" id="daImportProgressLabel"><i class="bi bi-hourglass-split"></i> Uploading…</div>
                <div class="da-progress-bar-wrap"><div class="da-progress-bar" id="daImportProgressBar"></div></div>
            </div>

            {{-- Result --}}
            <div class="da-result" id="daImportResult"></div>

            {{-- Action bar --}}
            <div style="display:flex;gap:0.625rem;justify-content:flex-end;margin-top:1rem;">
                <button type="button" class="sa-btn sa-btn-ghost" id="daImportReset">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
                <button type="button" class="sa-btn sa-btn-red" id="daImportConfirmBtn">
                    <i class="bi bi-upload"></i> Import Selected Tables
                </button>
            </div>
        </div>

        {{-- Pre-load result area --}}
        <div class="da-result" id="daPreviewError"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
'use strict';

const CSRF         = '{{ csrf_token() }}';
const EXPORT_URL   = '{{ route("admin.data.export") }}';
const PREVIEW_URL  = '{{ route("admin.data.preview") }}';
const IMPORT_URL   = '{{ route("admin.data.import") }}';

/* ── Tabs ─────────────────────────────────────────────────────────── */
document.querySelectorAll('.da-tab').forEach(function(tab) {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.da-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.da-panel').forEach(p => p.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('da-panel-' + this.dataset.tab).classList.add('active');
    });
});

/* ══════════════════════════════════════════════════════════════════
   EXPORT
══════════════════════════════════════════════════════════════════ */
const checkboxes = document.querySelectorAll('.da-group-cb');
function refreshCards() {
    let total = 0;
    checkboxes.forEach(function(cb) {
        const card = document.getElementById('da-card-' + cb.value);
        if (cb.checked) { card.classList.add('selected'); total++; }
        else            { card.classList.remove('selected'); }
    });
    const summary = document.getElementById('daExportSummary');
    if (summary) summary.textContent = total + ' group' + (total !== 1 ? 's' : '') + ' selected';
}
checkboxes.forEach(function(cb) { cb.addEventListener('change', refreshCards); });
document.getElementById('daSelectAll').addEventListener('click', function() {
    checkboxes.forEach(cb => cb.checked = true); refreshCards();
});
document.getElementById('daSelectNone').addEventListener('click', function() {
    checkboxes.forEach(cb => cb.checked = false); refreshCards();
});
refreshCards();

document.getElementById('daExportBtn').addEventListener('click', function() {
    const selected = Array.from(checkboxes).filter(cb => cb.checked).map(cb => cb.value);
    const warn = document.getElementById('daExportWarning');
    if (selected.length === 0) { warn.style.display = ''; return; }
    warn.style.display = 'none';

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = EXPORT_URL;
    form.style.display = 'none';
    const csrf = document.createElement('input');
    csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = CSRF;
    form.appendChild(csrf);
    selected.forEach(function(g) {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'groups[]'; inp.value = g;
        form.appendChild(inp);
    });
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
});

/* ══════════════════════════════════════════════════════════════════
   IMPORT
══════════════════════════════════════════════════════════════════ */
const dropZone       = document.getElementById('daDropZone');
const fileInput      = document.getElementById('daImportFile');
const fileNameEl     = document.getElementById('daImportFileName');
const fileNameTx     = document.getElementById('daImportFileNameText');
const previewSection = document.getElementById('daImportPreviewSection');
const previewError   = document.getElementById('daPreviewError');
const previewBody    = document.getElementById('daPreviewTableBody');
const importProgress = document.getElementById('daImportProgress');
const importProgBar  = document.getElementById('daImportProgressBar');
const importProgLbl  = document.getElementById('daImportProgressLabel');
const importResult   = document.getElementById('daImportResult');
const confirmBtn     = document.getElementById('daImportConfirmBtn');
const modeButtons    = document.querySelectorAll('.da-mode-btn');
let   currentMode    = 'upsert';
let   currentFile    = null;

const modeDescriptions = {
    upsert:   '<strong>Upsert:</strong> Adds new rows and updates existing ones by primary key. Existing rows not in the file are kept.',
    truncate: '<strong>Truncate &amp; Replace:</strong> Deletes ALL rows in each selected table, then inserts the file\'s data. Use with caution.',
};

modeButtons.forEach(function(btn) {
    btn.addEventListener('click', function() {
        modeButtons.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        currentMode = this.dataset.mode;
        document.getElementById('daModeDescription').innerHTML = modeDescriptions[currentMode];
    });
});

function showResult(el, msg, ok) {
    el.className = 'da-result ' + (ok ? 'ok' : 'err');
    el.style.display = '';
    el.innerHTML = '<i class="bi bi-' + (ok ? 'check-circle-fill" style="color:#16a34a' : 'x-circle-fill" style="color:#dc2626') + ';"></i> ' + msg;
}

function resetImport() {
    previewSection.style.display = 'none';
    previewError.style.display = 'none';
    importResult.style.display = 'none';
    importProgress.style.display = 'none';
    fileNameEl.style.display = 'none';
    fileInput.value = '';
    previewBody.innerHTML = '';
    currentFile = null;
    confirmBtn.disabled = false;
}

document.getElementById('daImportReset').addEventListener('click', resetImport);

dropZone.addEventListener('dragover',  function(e){ e.preventDefault(); dropZone.classList.add('dragging'); });
dropZone.addEventListener('dragleave', function()  { dropZone.classList.remove('dragging'); });
dropZone.addEventListener('drop', function(e){
    e.preventDefault(); dropZone.classList.remove('dragging');
    const f = e.dataTransfer.files[0];
    if (f) { const dt = new DataTransfer(); dt.items.add(f); fileInput.files = dt.files; fileInput.dispatchEvent(new Event('change')); }
});

fileInput.addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    if (!file.name.match(/\.json$/i)) {
        showResult(previewError, 'Only .json export files are accepted.', false);
        return;
    }
    currentFile = file;
    previewError.style.display = 'none';
    previewSection.style.display = 'none';
    importResult.style.display = 'none';
    fileNameEl.style.display = '';
    fileNameTx.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
    sendPreview(file);
});

function sendPreview(file) {
    const fd = new FormData();
    fd.append('json_file', file);
    fd.append('_token', CSRF);

    importProgress.style.display = '';
    importProgBar.style.width = '60%';
    importProgLbl.innerHTML = '<i class="bi bi-search"></i> Analysing file…';

    fetch(PREVIEW_URL, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        body: fd,
    })
    .then(function(r){ return r.json().then(function(d){ return {ok:r.ok, data:d}; }); })
    .then(function(res){
        importProgress.style.display = 'none';
        if (!res.ok || !res.data.success) {
            showResult(previewError, res.data.error || 'Could not parse file.', false);
            return;
        }
        renderPreview(res.data);
    })
    .catch(function(){ importProgress.style.display = 'none'; showResult(previewError, 'Network error.', false); });
}

function renderPreview(data) {
    document.getElementById('daMeta_app').textContent         = data.app || '?';
    document.getElementById('daMeta_version').textContent     = data.version || '?';
    document.getElementById('daMeta_exported_at').textContent = data.exported_at || '?';
    document.getElementById('daMeta_total_rows').textContent  = (data.total_rows || 0).toLocaleString() + ' rows';

    previewBody.innerHTML = '';
    (data.summary || []).forEach(function(row) {
        const badgeClass = !row.exists_db ? 'da-badge-err' : (row.rows > 0 ? 'da-badge-ok' : 'da-badge-warn');
        const badgeText  = !row.exists_db ? 'Table missing' : (row.rows > 0 ? 'Ready' : 'Empty');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="checkbox" class="da-import-table-cb" value="${row.table}" ${row.exists_db && row.rows > 0 ? 'checked' : ''} ${!row.exists_db ? 'disabled' : ''} style="width:16px;height:16px;"></td>
            <td style="font-family:monospace;font-weight:600;">${row.table}</td>
            <td style="color:var(--sa-text-muted);">${row.group}</td>
            <td style="font-weight:600;">${row.rows.toLocaleString()}</td>
            <td><span class="da-badge ${badgeClass}">${badgeText}</span></td>
        `;
        previewBody.appendChild(tr);
    });

    previewSection.style.display = '';
}

document.getElementById('daImportSelectAll').addEventListener('click', function() {
    document.querySelectorAll('.da-import-table-cb:not(:disabled)').forEach(cb => cb.checked = true);
});
document.getElementById('daImportSelectNone').addEventListener('click', function() {
    document.querySelectorAll('.da-import-table-cb').forEach(cb => cb.checked = false);
});

confirmBtn.addEventListener('click', function() {
    if (!currentFile) return;
    const tables = Array.from(document.querySelectorAll('.da-import-table-cb:checked')).map(cb => cb.value);
    if (tables.length === 0) { showResult(importResult, 'Select at least one table to import.', false); return; }

    const modeLabel = currentMode === 'truncate' ? 'TRUNCATE & REPLACE' : 'upsert';
    if (!confirm('⚠️ Import ' + tables.length + ' table(s) using ' + modeLabel + ' mode?\n\nTables:\n' + tables.join(', ') + '\n\nThis modifies live data. Continue?')) return;

    confirmBtn.disabled = true;
    importResult.style.display = 'none';
    importProgress.style.display = '';
    importProgBar.style.width = '30%';
    importProgLbl.innerHTML = '<i class="bi bi-cloud-upload"></i> Uploading…';

    const fd = new FormData();
    fd.append('json_file', currentFile);
    fd.append('mode', currentMode);
    fd.append('_token', CSRF);
    tables.forEach(t => fd.append('tables[]', t));

    const xhr = new XMLHttpRequest();
    xhr.open('POST', IMPORT_URL);
    xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
    xhr.setRequestHeader('Accept', 'application/json');

    xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
            const pct = Math.round((e.loaded / e.total) * 60);
            importProgBar.style.width = pct + '%';
            importProgLbl.innerHTML = '<i class="bi bi-cloud-upload"></i> Uploading… ' + pct + '%';
        }
    });

    xhr.addEventListener('load', function() {
        importProgBar.style.width = '100%';
        importProgress.style.display = 'none';
        confirmBtn.disabled = false;
        let d;
        try { d = JSON.parse(xhr.responseText); } catch(e) { d = { success: false, error: 'Invalid server response.' }; }
        if (d.success) {
            const tableLines = Object.entries(d.imported).map(([t, n]) => t + ': ' + n + ' rows').join(' · ');
            const skippedMsg = d.skipped && d.skipped.length ? ' <br><small style="opacity:0.7;">Skipped: ' + d.skipped.join(', ') + '</small>' : '';
            showResult(importResult, 'Import complete (' + d.mode + ') — ' + tableLines + skippedMsg, true);
        } else {
            showResult(importResult, 'Import failed: ' + (d.error || 'Unknown error'), false);
        }
    });

    xhr.addEventListener('error', function() {
        importProgress.style.display = 'none';
        confirmBtn.disabled = false;
        showResult(importResult, 'Network error — import failed.', false);
    });

    importProgLbl.innerHTML = '<i class="bi bi-cloud-upload"></i> Uploading…';
    xhr.send(fd);
});

})();
</script>
@endpush

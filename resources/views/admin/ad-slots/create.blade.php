@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('admin.ad-slots.index') }}" class="sa-btn sa-btn-ghost sa-btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1 class="mb-0">Create Ad Slot</h1>
            <p class="text-secondary mb-0" style="font-size:0.875rem;">Define a placement location and configure its display behaviour</p>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.ad-slots.store') }}" id="slotForm">
    @csrf

    <div class="row g-4">

        {{-- ── Left column: identity + display settings ── --}}
        <div class="col-lg-8">

            {{-- Identity --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-info-circle"></i> Slot Identity</h3>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">Slot Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="sa-input @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" required placeholder="e.g. Home Hero Banner">
                        @error('name')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Slot Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="slotCode"
                               class="sa-input @error('code') is-invalid @enderror"
                               value="{{ old('code') }}" required placeholder="home-hero-banner"
                               style="font-family:monospace;">
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Used in templates: <code>@include('components.community-ad', ['slot' => 'code'])</code></div>
                        @error('code')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Page</label>
                        <input type="text" name="page" class="sa-input @error('page') is-invalid @enderror"
                               value="{{ old('page') }}" placeholder="home, listings, show…">
                        @error('page')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Position</label>
                        <input type="text" name="position" class="sa-input @error('position') is-invalid @enderror"
                               value="{{ old('position') }}" placeholder="after_hero, sidebar_top…">
                        @error('position')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="sa-label">Description</label>
                        <textarea name="description" class="sa-input @error('description') is-invalid @enderror"
                                  rows="2" placeholder="Internal description of this ad placement…">{{ old('description') }}</textarea>
                        @error('description')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- ── Advanced Display Settings ── --}}
            <div class="sa-card sa-card-body mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="mb-0"><i class="bi bi-rulers"></i> Display Size & Layout</h3>
                    <span style="font-size:0.75rem;color:var(--sa-text-muted);">Configure per-device rendering</span>
                </div>

                {{-- Device Tabs --}}
                <div style="display:flex;gap:0;border:1px solid var(--sa-border);border-radius:var(--sa-radius-sm);overflow:hidden;margin-bottom:1.5rem;">
                    @foreach(['desktop' => ['bi-display','Desktop'], 'tablet' => ['bi-tablet','Tablet'], 'mobile' => ['bi-phone','Mobile']] as $dev => [$icon, $label])
                    <button type="button"
                            onclick="switchDeviceTab('{{$dev}}')"
                            id="devTab{{$dev}}"
                            class="adslot-dev-tab"
                            style="flex:1;padding:0.625rem 0.5rem;border:none;background:{{ $dev === 'desktop' ? 'var(--sa-red)' : 'var(--sa-card)' }};color:{{ $dev === 'desktop' ? '#fff' : 'var(--sa-text-muted)' }};font-size:0.8125rem;font-weight:600;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;justify-content:center;gap:0.375rem;">
                        <i class="bi {{ $icon }}"></i> {{ $label }}
                    </button>
                    @endforeach
                </div>

                @foreach(['desktop' => 'Desktop (≥992px)', 'tablet' => 'Tablet (576px–991px)', 'mobile' => 'Mobile (<576px)'] as $dev => $devLabel)
                <div id="devPanel{{$dev}}" class="adslot-dev-panel" style="{{ $dev !== 'desktop' ? 'display:none;' : '' }}">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
                        <span style="font-size:0.8125rem;font-weight:600;color:var(--sa-text-muted);">{{ $devLabel }}</span>
                        <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.8125rem;cursor:pointer;">
                            <input type="hidden" name="ds_{{$dev}}_visible" value="0">
                            <input type="checkbox" name="ds_{{$dev}}_visible" value="1" checked
                                   onchange="toggleDeviceVisible('{{$dev}}', this.checked)">
                            Show on this device
                        </label>
                    </div>

                    <div id="devControls{{$dev}}">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="sa-label" style="font-size:0.75rem;">Max Width</label>
                                <input type="text" name="ds_{{$dev}}_max_width" class="sa-input"
                                       value="{{ old("ds_{$dev}_max_width", $defaults[$dev]['max_width']) }}"
                                       placeholder="100%, 800px, none"
                                       oninput="updateSlotPreview()">
                                <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-top:0.2rem;">e.g. 100%, 800px</div>
                            </div>
                            <div class="col-md-4">
                                <label class="sa-label" style="font-size:0.75rem;">Image / Banner Height</label>
                                <input type="text" name="ds_{{$dev}}_image_height" class="sa-input"
                                       value="{{ old("ds_{$dev}_image_height", $defaults[$dev]['image_height']) }}"
                                       placeholder="auto, 200px, 180px"
                                       oninput="updateSlotPreview()">
                                <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-top:0.2rem;">Banner/card image height</div>
                            </div>
                            <div class="col-md-4">
                                <label class="sa-label" style="font-size:0.75rem;">Max Height</label>
                                <input type="text" name="ds_{{$dev}}_max_height" class="sa-input"
                                       value="{{ old("ds_{$dev}_max_height", $defaults[$dev]['max_height']) }}"
                                       placeholder="none, 400px">
                            </div>
                            <div class="col-md-4">
                                <label class="sa-label" style="font-size:0.75rem;">Aspect Ratio</label>
                                <input type="text" name="ds_{{$dev}}_aspect_ratio" class="sa-input"
                                       value="{{ old("ds_{$dev}_aspect_ratio", $defaults[$dev]['aspect_ratio']) }}"
                                       placeholder="16/5, 4/1, 3/1">
                                <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-top:0.2rem;">Overrides height when set</div>
                            </div>
                            <div class="col-md-4">
                                <label class="sa-label" style="font-size:0.75rem;">Margin Top</label>
                                <input type="text" name="ds_{{$dev}}_margin_top" class="sa-input"
                                       value="{{ old("ds_{$dev}_margin_top", $defaults[$dev]['margin_top']) }}"
                                       placeholder="1.5rem, 24px, 0"
                                       oninput="updateSlotPreview()">
                            </div>
                            <div class="col-md-4">
                                <label class="sa-label" style="font-size:0.75rem;">Margin Bottom</label>
                                <input type="text" name="ds_{{$dev}}_margin_bottom" class="sa-input"
                                       value="{{ old("ds_{$dev}_margin_bottom", $defaults[$dev]['margin_bottom']) }}"
                                       placeholder="1.5rem, 24px, 0"
                                       oninput="updateSlotPreview()">
                            </div>
                            <div class="col-md-4">
                                <label class="sa-label" style="font-size:0.75rem;">Border Radius</label>
                                <input type="text" name="ds_{{$dev}}_border_radius" class="sa-input"
                                       value="{{ old("ds_{$dev}_border_radius", $defaults[$dev]['border_radius']) }}"
                                       placeholder="20px, 12px, 0"
                                       oninput="updateSlotPreview()">
                            </div>
                        </div>

                        {{-- Quick presets --}}
                        <div style="margin-top:1rem;padding-top:0.875rem;border-top:1px solid var(--sa-border-light);">
                            <span style="font-size:0.75rem;color:var(--sa-text-muted);font-weight:600;margin-right:0.5rem;">Quick presets:</span>
                            <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.7rem;" onclick="applyPreset('{{$dev}}','leaderboard')">Leaderboard</button>
                            <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.7rem;" onclick="applyPreset('{{$dev}}','banner')">Banner</button>
                            <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.7rem;" onclick="applyPreset('{{$dev}}','card')">Card</button>
                            <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.7rem;" onclick="applyPreset('{{$dev}}','sidebar')">Sidebar</button>
                        </div>
                    </div>

                    <div id="devHidden{{$dev}}" style="display:none;padding:1rem;background:var(--sa-bg);border-radius:var(--sa-radius-sm);text-align:center;color:var(--sa-text-muted);font-size:0.8125rem;">
                        <i class="bi bi-eye-slash"></i> Hidden on {{ $devLabel }}
                    </div>
                </div>
                @endforeach
            </div>

        </div>

        {{-- ── Right sidebar: slot settings + preview ── --}}
        <div class="col-lg-4">

            {{-- Slot Settings --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-gear"></i> Slot Settings</h3>

                <div class="mb-3">
                    <label class="sa-label">Ad Type <span class="text-danger">*</span></label>
                    <select name="type" id="slotType" class="sa-input @error('type') is-invalid @enderror"
                            required onchange="updateSlotPreview()">
                        @php $selType = old('type', 'banner'); @endphp
                        <option value="banner"    {{ $selType === 'banner'    ? 'selected':'' }}>Banner</option>
                        <option value="hero"      {{ $selType === 'hero'      ? 'selected':'' }}>Hero</option>
                        <option value="card"      {{ $selType === 'card'      ? 'selected':'' }}>Card</option>
                        <option value="sponsored" {{ $selType === 'sponsored' ? 'selected':'' }}>Sponsored Listing</option>
                        <option value="inline"    {{ $selType === 'inline'    ? 'selected':'' }}>Inline</option>
                        <option value="sidebar"   {{ $selType === 'sidebar'   ? 'selected':'' }}>Sidebar</option>
                        <option value="footer"    {{ $selType === 'footer'    ? 'selected':'' }}>Footer</option>
                    </select>
                    @error('type')<div class="sa-error">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="sa-label">Max Ads to Show <span class="text-danger">*</span></label>
                    <input type="number" name="max_ads" class="sa-input @error('max_ads') is-invalid @enderror"
                           value="{{ old('max_ads', 1) }}" min="1" max="10" required>
                    <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Limit simultaneous ad display</div>
                    @error('max_ads')<div class="sa-error">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label style="display:flex;align-items:center;gap:0.625rem;cursor:pointer;">
                        <input type="hidden" name="allow_rotation" value="0">
                        <input type="checkbox" name="allow_rotation" value="1"
                               {{ old('allow_rotation') ? 'checked' : '' }}
                               style="width:16px;height:16px;accent-color:var(--sa-red);">
                        <span class="sa-label mb-0">Enable ad rotation</span>
                    </label>
                    <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;margin-left:1.5rem;">Randomly selects from eligible ads</div>
                </div>

                <div class="mb-0">
                    <label class="sa-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="sa-input @error('status') is-invalid @enderror" required>
                        <option value="active"   {{ old('status', 'active') === 'active'   ? 'selected':'' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected':'' }}>Inactive</option>
                    </select>
                    @error('status')<div class="sa-error">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Live Layout Preview --}}
            <div class="sa-card sa-card-body mb-4" style="position:sticky;top:80px;">
                <h3 class="mb-3" style="font-size:0.8125rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--sa-text-muted);">
                    <i class="bi bi-eye"></i> Layout Preview
                </h3>

                {{-- Device switcher --}}
                <div style="display:flex;gap:0.375rem;margin-bottom:0.75rem;">
                    @foreach(['desktop' => 'bi-display', 'tablet' => 'bi-tablet', 'mobile' => 'bi-phone'] as $d => $icon)
                    <button type="button" id="pvDevice{{$d}}"
                            onclick="switchPreviewDevice('{{$d}}')"
                            class="sa-btn sa-btn-ghost sa-btn-sm flex-fill"
                            style="font-size:0.75rem;{{ $d === 'desktop' ? 'background:var(--sa-bg);font-weight:700;' : '' }}">
                        <i class="bi {{ $icon }}"></i>
                    </button>
                    @endforeach
                </div>

                {{-- Preview canvas --}}
                <div id="slotPreviewCanvas" style="background:var(--sa-bg);border-radius:var(--sa-radius-sm);padding:0.75rem;min-height:80px;display:flex;align-items:center;justify-content:center;">
                    <div id="slotPreviewInner" style="width:100%;transition:all 0.3s ease;">
                        <div id="previewAdMock" style="border-radius:16px;overflow:hidden;background:linear-gradient(135deg,#A62C2C,#c94040);height:80px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.8);font-size:0.75rem;font-weight:600;gap:0.375rem;">
                            <i class="bi bi-image"></i>
                            <span id="previewAdTypeLabel">Banner Ad</span>
                        </div>
                        <div style="margin-top:0.375rem;text-align:center;">
                            <span style="font-size:0.625rem;color:var(--sa-text-muted);background:rgba(0,0,0,0.06);padding:0.2rem 0.5rem;border-radius:4px;">Sponsored</span>
                        </div>
                    </div>
                </div>

                <div style="margin-top:0.75rem;padding:0.625rem;background:var(--sa-bg);border-radius:var(--sa-radius-sm);">
                    <div style="font-size:0.6875rem;color:var(--sa-text-muted);font-weight:600;margin-bottom:0.375rem;">Active settings:</div>
                    <div id="previewSettingsSummary" style="font-size:0.6875rem;color:var(--sa-text-secondary);line-height:1.6;"></div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="d-grid gap-2">
                <button type="submit" class="sa-btn sa-btn-red">
                    <i class="bi bi-check-circle"></i> Create Ad Slot
                </button>
                <a href="{{ route('admin.ad-slots.index') }}" class="sa-btn sa-btn-muted">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
// ── Preset definitions ───────────────────────────────────
const AD_PRESETS = {
    leaderboard: { max_width:'100%', image_height:'90px',  max_height:'90px',  aspect_ratio:'', margin_top:'1rem',    margin_bottom:'1rem',    border_radius:'8px'  },
    banner:      { max_width:'100%', image_height:'160px', max_height:'',      aspect_ratio:'', margin_top:'1.5rem',  margin_bottom:'1.5rem',  border_radius:'16px' },
    card:        { max_width:'320px',image_height:'200px', max_height:'',      aspect_ratio:'', margin_top:'1rem',    margin_bottom:'1rem',    border_radius:'20px' },
    sidebar:     { max_width:'300px',image_height:'250px', max_height:'600px', aspect_ratio:'', margin_top:'0',       margin_bottom:'1rem',    border_radius:'14px' },
};

function applyPreset(device, preset) {
    const p = AD_PRESETS[preset];
    if (!p) return;
    const pfx = `ds_${device}_`;
    Object.entries(p).forEach(([k, v]) => {
        const el = document.querySelector(`[name="${pfx}${k}"]`);
        if (el) el.value = v;
    });
    updateSlotPreview();
}

// ── Device tab switching ──────────────────────────────────
function switchDeviceTab(dev) {
    document.querySelectorAll('.adslot-dev-panel').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.adslot-dev-tab').forEach(b => {
        b.style.background = 'var(--sa-card)';
        b.style.color = 'var(--sa-text-muted)';
    });
    document.getElementById('devPanel' + dev).style.display = '';
    const tab = document.getElementById('devTab' + dev);
    if (tab) { tab.style.background = 'var(--sa-red)'; tab.style.color = '#fff'; }
}

// ── Toggle device visibility ──────────────────────────────
function toggleDeviceVisible(dev, visible) {
    const ctrl = document.getElementById('devControls' + dev);
    const hidden = document.getElementById('devHidden' + dev);
    if (ctrl) ctrl.style.display = visible ? '' : 'none';
    if (hidden) hidden.style.display = visible ? 'none' : '';
}

// ── Preview device switching ──────────────────────────────
let currentPreviewDevice = 'desktop';
function switchPreviewDevice(dev) {
    currentPreviewDevice = dev;
    document.querySelectorAll('[id^=pvDevice]').forEach(b => {
        b.style.background = '';
        b.style.fontWeight = '';
    });
    const btn = document.getElementById('pvDevice' + dev);
    if (btn) { btn.style.background = 'var(--sa-bg)'; btn.style.fontWeight = '700'; }
    updateSlotPreview();
}

// ── Live preview update ───────────────────────────────────
function updateSlotPreview() {
    const dev = currentPreviewDevice;
    const pfx = `ds_${dev}_`;
    const get  = k => document.querySelector(`[name="${pfx}${k}"]`)?.value || '';

    const maxW   = get('max_width')     || '100%';
    const imgH   = get('image_height')  || '80px';
    const radius = get('border_radius') || '16px';
    const mTop   = get('margin_top')    || '0';
    const mBot   = get('margin_bottom') || '0';
    const type   = document.getElementById('slotType')?.value || 'banner';

    const inner = document.getElementById('slotPreviewInner');
    const mock  = document.getElementById('previewAdMock');
    const label = document.getElementById('previewAdTypeLabel');
    const summary = document.getElementById('previewSettingsSummary');

    if (inner) inner.style.maxWidth = maxW;
    if (inner) { inner.style.marginTop = mTop; inner.style.marginBottom = mBot; }

    if (mock) {
        mock.style.borderRadius = radius;
        mock.style.height = imgH;
    }

    if (label) label.textContent = type.charAt(0).toUpperCase() + type.slice(1) + ' Ad';

    if (summary) {
        summary.innerHTML = [
            `<span style="color:var(--sa-text-muted)">device:</span> ${dev}`,
            `<span style="color:var(--sa-text-muted)">max-width:</span> ${maxW}`,
            `<span style="color:var(--sa-text-muted)">img-height:</span> ${imgH || 'auto'}`,
            `<span style="color:var(--sa-text-muted)">border-radius:</span> ${radius}`,
            `<span style="color:var(--sa-text-muted)">margin:</span> ${mTop} / ${mBot}`,
        ].join('<br>');
    }
}

// ── Auto-slug code from name ──────────────────────────────
document.querySelector('[name="name"]')?.addEventListener('input', function () {
    const codeEl = document.getElementById('slotCode');
    if (codeEl && !codeEl.dataset.manual) {
        codeEl.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    }
});
document.getElementById('slotCode')?.addEventListener('input', function () {
    this.dataset.manual = '1';
});

updateSlotPreview();
</script>
@endpush
@endsection

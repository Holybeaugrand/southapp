@extends('layouts.admin')
@section('title', 'Theme & Colours')

@section('content')
@php
    $d = \App\Models\ThemeSetting::defaults();
    $derived = fn(string $hex) => \App\Models\ThemeSetting::cssVars();
@endphp

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="mb-1">Theme & Colours</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">
            Customise the platform's colour system, brand identity, and visual style.
            Changes apply instantly across all pages.
        </p>
    </div>
    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('admin.theme.reset') }}" onsubmit="return confirm('Reset to SouthApp defaults?')">
            @csrf
            <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">
                <i class="bi bi-arrow-counterclockwise"></i> Reset Defaults
            </button>
        </form>
        <button form="themeForm" type="submit" class="sa-btn sa-btn-red">
            <i class="bi bi-check-circle"></i> Save Theme
        </button>
    </div>
</div>

{{-- Preset strip --}}
<div class="sa-card sa-card-body mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h3 class="mb-0" style="font-size:0.9375rem;"><i class="bi bi-palette" style="color:var(--sa-red);"></i> Quick Presets</h3>
        <span style="font-size:0.75rem;color:var(--sa-text-muted);">Click to apply instantly</span>
    </div>
    <div style="display:flex;gap:0.75rem;overflow-x:auto;padding-bottom:0.5rem;scrollbar-width:thin;">
        @foreach($presets as $key => $preset)
        @php $derived = \App\Models\ThemeSetting::cssVars(); @endphp
        <form method="POST" action="{{ route('admin.theme.preset') }}" style="flex-shrink:0;">
            @csrf
            <input type="hidden" name="preset" value="{{ $key }}">
            <button type="submit" class="theme-preset-card" title="{{ $preset['name'] }}">
                <div class="theme-preset-swatch" style="background:{{ $preset['primary'] }};"></div>
                <div class="theme-preset-swatch theme-preset-swatch--sm" style="background:{{ $preset['bg'] }};border:1px solid #ddd;"></div>
                <div class="theme-preset-name">{{ $preset['name'] }}</div>
            </button>
        </form>
        @endforeach
    </div>
</div>

<form method="POST" action="{{ route('admin.theme.update') }}" id="themeForm">
    @csrf
    @method('PUT')

    <div class="row g-4">

        {{-- ── Left: Controls ──────────────────────────────────────── --}}
        <div class="col-lg-7">

            {{-- Brand / Primary colour --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-1" style="font-size:1rem;"><i class="bi bi-droplet-fill" style="color:var(--sa-red);font-size:0.9rem;"></i> Brand Colour</h3>
                <p class="text-secondary mb-3" style="font-size:0.8125rem;">The primary colour drives buttons, links, badges, and all interactive elements.</p>

                <div class="row g-3 align-items-center">
                    <div class="col-auto">
                        <input type="color" name="primary" id="inp_primary"
                               value="{{ $settings['primary'] }}"
                               class="theme-color-picker theme-color-picker--lg"
                               oninput="liveUpdate()">
                    </div>
                    <div class="col">
                        <label class="sa-label">Hex value</label>
                        <input type="text" id="txt_primary" class="sa-input" style="font-family:monospace;max-width:140px;"
                               value="{{ $settings['primary'] }}"
                               maxlength="7"
                               oninput="syncFromText('txt_primary','inp_primary')">
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.375rem;">
                            Derived shades are computed automatically.
                        </div>
                    </div>
                    {{-- Derived preview chips --}}
                    <div class="col-12">
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach(['primary' => 'Primary', 'hover' => 'Hover', 'light' => 'Light', 'border_tint' => 'Border', 'subtle' => 'Subtle'] as $shade => $label)
                            <div class="theme-derived-chip" id="chip_{{ $shade }}">
                                <div class="theme-derived-swatch" id="swatch_{{ $shade }}" style="background:{{ $cssVars['--sa-red'] ?? $settings['primary'] }};"></div>
                                <span>{{ $label }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Surface colours --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-1" style="font-size:1rem;"><i class="bi bi-layers" style="color:var(--sa-red);font-size:0.9rem;"></i> Surfaces</h3>
                <p class="text-secondary mb-3" style="font-size:0.8125rem;">Page background, card surfaces, text, and border colours.</p>

                <div class="row g-3">
                    @foreach([
                        ['key'=>'bg',           'label'=>'Page Background',  'hint'=>'Main page/body background'],
                        ['key'=>'card',          'label'=>'Card Background',  'hint'=>'Cards, modals, dropdowns'],
                        ['key'=>'text_primary',  'label'=>'Primary Text',     'hint'=>'Headings and body text'],
                        ['key'=>'border',        'label'=>'Border',           'hint'=>'Dividers, input borders, separators'],
                    ] as $c)
                    <div class="col-md-6">
                        <div class="theme-field">
                            <div class="theme-field-header">
                                <input type="color" name="{{ $c['key'] }}" id="inp_{{ $c['key'] }}"
                                       value="{{ $settings[$c['key']] }}"
                                       class="theme-color-picker"
                                       oninput="liveUpdate()">
                                <div>
                                    <label class="sa-label mb-0">{{ $c['label'] }}</label>
                                    <div style="font-size:0.7rem;color:var(--sa-text-muted);">{{ $c['hint'] }}</div>
                                </div>
                            </div>
                            <input type="text" id="txt_{{ $c['key'] }}" class="sa-input" style="font-family:monospace;"
                                   value="{{ $settings[$c['key']] }}" maxlength="7"
                                   oninput="syncFromText('txt_{{ $c['key'] }}','inp_{{ $c['key'] }}')">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Status colours --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-1" style="font-size:1rem;"><i class="bi bi-circle-fill" style="color:var(--sa-success);font-size:0.9rem;"></i> Status Colours</h3>
                <p class="text-secondary mb-3" style="font-size:0.8125rem;">Used for alerts, badges, and feedback states.</p>

                <div class="row g-3">
                    @foreach([
                        ['key'=>'success', 'label'=>'Success', 'hint'=>'Confirmations, verified states'],
                        ['key'=>'warning', 'label'=>'Warning', 'hint'=>'Cautions and pending states'],
                        ['key'=>'danger',  'label'=>'Danger',  'hint'=>'Errors and destructive actions'],
                    ] as $c)
                    <div class="col-md-4">
                        <div class="theme-field">
                            <div class="theme-field-header">
                                <input type="color" name="{{ $c['key'] }}" id="inp_{{ $c['key'] }}"
                                       value="{{ $settings[$c['key']] }}"
                                       class="theme-color-picker"
                                       oninput="liveUpdate()">
                                <div>
                                    <label class="sa-label mb-0">{{ $c['label'] }}</label>
                                    <div style="font-size:0.7rem;color:var(--sa-text-muted);">{{ $c['hint'] }}</div>
                                </div>
                            </div>
                            <input type="text" id="txt_{{ $c['key'] }}" class="sa-input" style="font-family:monospace;"
                                   value="{{ $settings[$c['key']] }}" maxlength="7"
                                   oninput="syncFromText('txt_{{ $c['key'] }}','inp_{{ $c['key'] }}')">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Radius --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-1" style="font-size:1rem;"><i class="bi bi-square-rounded" style="color:var(--sa-red);font-size:0.9rem;"></i> Border Radius</h3>
                <p class="text-secondary mb-3" style="font-size:0.8125rem;">Controls the roundness of cards, buttons, and UI elements.</p>

                <div class="d-flex align-items-center gap-3">
                    <input type="range" name="radius" id="inp_radius"
                           min="0" max="30" value="{{ $settings['radius'] }}"
                           style="flex:1;accent-color:var(--sa-red);"
                           oninput="document.getElementById('txt_radius').textContent=this.value+'px';liveUpdate()">
                    <span id="txt_radius" style="font-size:0.9375rem;font-weight:700;min-width:52px;color:var(--sa-text);">
                        {{ $settings['radius'] }}px
                    </span>
                </div>
                <div class="d-flex gap-3 mt-3">
                    @foreach([0=>'Square',8=>'Soft',14=>'Default',20=>'Rounded',30=>'Pill'] as $val=>$name)
                    <button type="button"
                            onclick="document.getElementById('inp_radius').value={{ $val }};document.getElementById('txt_radius').textContent='{{ $val }}px';liveUpdate()"
                            class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;">
                        {{ $name }}
                    </button>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- ── Right: Live preview ──────────────────────────────────── --}}
        <div class="col-lg-5">
            <div style="position:sticky;top:80px;">

                <div class="sa-card sa-card-body mb-3">
                    <h3 class="mb-3" style="font-size:0.8125rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--sa-text-muted);">
                        <i class="bi bi-eye"></i> Live Preview
                    </h3>

                    {{-- Phone mockup --}}
                    <div class="theme-preview-phone">
                        <div class="theme-preview-screen" id="themePreview">

                            {{-- Top bar --}}
                            <div class="tp-topbar">
                                <div class="tp-topbar-logo">South<span>App</span></div>
                                <div class="tp-topbar-actions">
                                    <div class="tp-icon-btn"><i class="bi bi-bell"></i></div>
                                    <div class="tp-avatar"></div>
                                </div>
                            </div>

                            {{-- Hero banner --}}
                            <div class="tp-hero">
                                <div class="tp-hero-label">Sponsored</div>
                                <div class="tp-hero-title">Community Marketplace</div>
                                <div class="tp-hero-sub">Buy, sell, connect.</div>
                            </div>

                            {{-- Cards --}}
                            <div class="tp-cards">
                                <div class="tp-card">
                                    <div class="tp-card-img"></div>
                                    <div class="tp-card-body">
                                        <div class="tp-badge">New</div>
                                        <div class="tp-card-title">Listing Title</div>
                                        <div class="tp-card-price">R 450</div>
                                        <button class="tp-btn">View</button>
                                    </div>
                                </div>
                                <div class="tp-card">
                                    <div class="tp-card-img tp-card-img--2"></div>
                                    <div class="tp-card-body">
                                        <div class="tp-badge tp-badge--success">Verified</div>
                                        <div class="tp-card-title">Another Item</div>
                                        <div class="tp-card-price">R 1 200</div>
                                        <button class="tp-btn">View</button>
                                    </div>
                                </div>
                            </div>

                            {{-- Alert --}}
                            <div class="tp-alert">
                                <i class="bi bi-check-circle-fill tp-alert-icon"></i>
                                <span>Item saved successfully</span>
                            </div>

                            {{-- Bottom nav --}}
                            <div class="tp-bottomnav">
                                <div class="tp-nav-item tp-nav-item--active"><i class="bi bi-house-fill"></i><span>Home</span></div>
                                <div class="tp-nav-item"><i class="bi bi-search"></i><span>Search</span></div>
                                <div class="tp-nav-sell"><i class="bi bi-plus-lg"></i></div>
                                <div class="tp-nav-item"><i class="bi bi-bell"></i><span>Alerts</span></div>
                                <div class="tp-nav-item"><i class="bi bi-person"></i><span>Account</span></div>
                            </div>
                        </div>
                    </div>

                    <p style="font-size:0.7rem;color:var(--sa-text-muted);text-align:center;margin-top:0.75rem;margin-bottom:0;">
                        Updates live as you adjust colours
                    </p>
                </div>

                {{-- Current values summary --}}
                <div class="sa-card sa-card-body">
                    <div style="font-size:0.75rem;font-weight:700;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.625rem;">Active Variables</div>
                    <div id="varSummary" style="display:flex;flex-direction:column;gap:0.25rem;"></div>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
/* ─────────────────────────────────────────────────────────────
   Theme Editor — live CSS variable updates
──────────────────────────────────────────────────────────────── */
(function () {
'use strict';

const root = document.documentElement;

// All controllable variables
const controls = [
    { id:'primary',     var:'--sa-red',     label:'Brand (Primary)' },
    { id:'bg',          var:'--sa-bg',      label:'Page Background' },
    { id:'card',        var:'--sa-card',    label:'Card Background' },
    { id:'text_primary',var:'--sa-text',    label:'Primary Text' },
    { id:'border',      var:'--sa-border',  label:'Border' },
    { id:'success',     var:'--sa-success', label:'Success' },
    { id:'warning',     var:'--sa-warning', label:'Warning' },
    { id:'danger',      var:'--sa-danger',  label:'Danger' },
];

/* ── Colour math (mirrors PHP) ─────────────────────────────── */
function hexToRgb(hex) {
    const r = parseInt(hex.slice(1,3),16);
    const g = parseInt(hex.slice(3,5),16);
    const b = parseInt(hex.slice(5,7),16);
    return [r,g,b];
}

function mix(r,g,b, tr,tg,tb, amount) {
    const nr = Math.round(r*amount + tr*(1-amount));
    const ng = Math.round(g*amount + tg*(1-amount));
    const nb = Math.round(b*amount + tb*(1-amount));
    const clamp = v => Math.max(0, Math.min(255,v));
    return '#' + [clamp(nr),clamp(ng),clamp(nb)].map(v=>v.toString(16).padStart(2,'0')).join('');
}

function derivePrimary(hex) {
    const [r,g,b] = hexToRgb(hex);
    return {
        primary:    hex,
        hover:      mix(r,g,b, 0,0,0,      0.82),
        light:      mix(r,g,b, 255,255,255, 0.08),
        border_tint:mix(r,g,b, 255,255,255, 0.30),
        subtle:     mix(r,g,b, 255,255,255, 0.18),
    };
}

function lightTint(hex, strength) {
    const [r,g,b] = hexToRgb(hex);
    return mix(r,g,b, 255,255,255, strength);
}

/* ── Live update ───────────────────────────────────────────── */
window.liveUpdate = function () {
    // Primary and derived
    const primary  = document.getElementById('inp_primary')?.value || '#A62C2C';
    const d        = derivePrimary(primary);
    root.style.setProperty('--sa-red',        d.primary);
    root.style.setProperty('--sa-red-hover',  d.hover);
    root.style.setProperty('--sa-red-light',  d.light);
    root.style.setProperty('--sa-red-border', d.border_tint);
    root.style.setProperty('--sa-red-subtle', d.subtle);

    // Update derived chips
    const chipMap = {primary:d.primary, hover:d.hover, light:d.light, border_tint:d.border_tint, subtle:d.subtle};
    Object.entries(chipMap).forEach(function([k,v]) {
        const sw = document.getElementById('swatch_'+k);
        if (sw) sw.style.background = v;
    });

    // Sync hex text field for primary
    const ptxt = document.getElementById('txt_primary');
    if (ptxt && document.activeElement !== ptxt) ptxt.value = primary;

    // Surface + status colors
    controls.slice(1).forEach(function(c) {
        const inp = document.getElementById('inp_'+c.id);
        if (!inp) return;
        const val = inp.value;
        root.style.setProperty(c.var, val);
        // Sync text field
        const txt = document.getElementById('txt_'+c.id);
        if (txt && document.activeElement !== txt) txt.value = val;
        // Derived lights for status
        if (c.id === 'success') root.style.setProperty('--sa-success-light', lightTint(val, 0.12));
        if (c.id === 'warning') root.style.setProperty('--sa-warning-light', lightTint(val, 0.10));
    });

    // Radius
    const rad = parseInt(document.getElementById('inp_radius')?.value || '14');
    root.style.setProperty('--sa-radius-sm', Math.max(0, rad-4)+'px');
    root.style.setProperty('--sa-radius',    rad+'px');
    root.style.setProperty('--sa-radius-lg', (rad+6)+'px');
    root.style.setProperty('--sa-radius-xl', (rad+14)+'px');

    updatePreview();
    updateSummary();
};

/* ── Text → picker sync ───────────────────────────────────── */
window.syncFromText = function (txtId, pickerId) {
    const txt   = document.getElementById(txtId);
    const picker= document.getElementById(pickerId);
    if (!txt || !picker) return;
    const val = txt.value.trim();
    if (/^#[0-9a-f]{6}$/i.test(val)) {
        picker.value = val;
        liveUpdate();
    }
};

/* ── Preview UI ───────────────────────────────────────────── */
function updatePreview() {
    // The preview uses the actual CSS variables so it updates automatically.
    // We just need to force the preview elements to repaint.
    const preview = document.getElementById('themePreview');
    if (preview) preview.style.color = getComputedStyle(root).getPropertyValue('--sa-text');
}

/* ── Variable summary ─────────────────────────────────────── */
function updateSummary() {
    const el = document.getElementById('varSummary');
    if (!el) return;
    const vars = [
        '--sa-red','--sa-bg','--sa-card','--sa-text','--sa-border',
        '--sa-success','--sa-warning','--sa-danger','--sa-radius'
    ];
    el.innerHTML = vars.map(function(v) {
        const val = getComputedStyle(root).getPropertyValue(v).trim();
        const isColor = val.startsWith('#') || val.startsWith('rgb');
        return '<div style="display:flex;align-items:center;gap:0.5rem;">' +
            (isColor ? '<span style="width:12px;height:12px;border-radius:3px;background:'+val+';border:1px solid var(--sa-border-light);flex-shrink:0;"></span>' : '<span style="width:12px;"></span>') +
            '<span style="font-size:0.6875rem;color:var(--sa-text-muted);font-family:monospace;min-width:120px;">'+v+'</span>' +
            '<span style="font-size:0.6875rem;font-family:monospace;color:var(--sa-text);">'+val+'</span>' +
            '</div>';
    }).join('');
}

// Initialise
liveUpdate();
updateSummary();

})();
</script>
@endpush
@endsection

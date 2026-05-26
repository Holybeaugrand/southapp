@extends('layouts.admin')

@section('content')
@php
    $editCfg = $editing?->config ?? null;
    $editId  = $editing?->id;
@endphp

{{-- Page header --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <h1 class="mb-0">Splash Builder</h1>
        <p class="text-secondary mb-0" style="font-size:0.875rem;">Design native-quality PWA startup screens</p>
    </div>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        @if($active)
        <span class="sa-badge sa-badge-success"><i class="bi bi-circle-fill" style="font-size:0.45rem;"></i> Active: {{ $active->name }}</span>
        @else
        <span class="sa-badge sa-badge-muted">No active splash</span>
        @endif
        <button class="sa-btn sa-btn-outline sa-btn-sm" id="btnTemplates"><i class="bi bi-grid-3x3-gap"></i> Templates</button>
        <button class="sa-btn sa-btn-outline sa-btn-sm" id="btnNew"><i class="bi bi-plus-circle"></i> New</button>
        <button class="sa-btn sa-btn-red" id="btnSave"><i class="bi bi-check-circle"></i> Save</button>
    </div>
</div>

<div class="sa-builder-wrap">

    {{-- ① Screen list ──────────────────────────────────────────────────────── --}}
    <aside class="sa-builder-screens">
        <div class="sa-builder-screens-header">
            <span style="font-size:0.75rem;font-weight:700;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;">Screens</span>
            <button class="sa-builder-add-screen" id="btnAddScreen" title="Add screen"><i class="bi bi-plus-lg"></i></button>
        </div>
        <div id="sbScreenList" class="sa-builder-screen-list"></div>

        {{-- Saved configs list --}}
        <div style="padding:0.75rem;border-top:1px solid var(--sa-border-light);">
            <div style="font-size:0.6875rem;font-weight:700;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem;">Saved Configs</div>
            <div style="display:flex;flex-direction:column;gap:0.25rem;max-height:160px;overflow-y:auto;">
                @foreach($configs as $cfg)
                <div class="sa-builder-cfg-row {{ $editId === $cfg->id ? 'active' : '' }}"
                     onclick="window.location.href='/admin/splash?id={{ $cfg->id }}'">
                    <span class="sa-builder-cfg-name">{{ $cfg->name }}</span>
                    @if($cfg->is_active)<i class="bi bi-circle-fill" style="font-size:0.4rem;color:var(--sa-success);flex-shrink:0;"></i>@endif
                    <form method="POST" action="/admin/splash/{{ $cfg->id }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="sa-builder-cfg-del"><i class="bi bi-x"></i></button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </aside>

    {{-- ② Live preview ──────────────────────────────────────────────────────── --}}
    <div class="sa-builder-preview-wrap">
        <div class="sa-builder-device-bar">
            <button class="sa-builder-dev-btn active" data-device="mobile"  title="390×844"><i class="bi bi-phone"></i> Mobile</button>
            <button class="sa-builder-dev-btn"        data-device="tablet"  title="768×1024"><i class="bi bi-tablet"></i> Tablet</button>
            <button class="sa-builder-dev-btn"        data-device="desktop" title="1280×800"><i class="bi bi-display"></i> Desktop</button>
        </div>

        <div class="sa-builder-phone-frame" id="sbFrame">
            <div class="sa-builder-phone-screen" id="sbPreview">
                <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:var(--sa-text-muted);">
                    <i class="bi bi-layers" style="font-size:2rem;"></i>
                    <p style="font-size:0.75rem;margin-top:0.5rem;">Select a screen</p>
                </div>
            </div>
        </div>

        <div style="text-align:center;margin-top:0.75rem;display:flex;gap:0.5rem;justify-content:center;">
            @if($editing)
            <button id="btnActivate"
                    class="sa-btn sa-btn-sm {{ $editing->is_active ? 'sa-btn-muted' : 'sa-btn-red' }}"
                    data-id="{{ $editId }}"
                    data-active="{{ $editing->is_active ? '1' : '0' }}">
                <i class="bi bi-{{ $editing->is_active ? 'stop-circle' : 'play-circle' }}"></i>
                {{ $editing->is_active ? 'Deactivate' : 'Set Active' }}
            </button>
            @endif
        </div>
    </div>

    {{-- ③ Properties panel ─────────────────────────────────────────────────── --}}
    <aside class="sa-builder-props">
        <div class="sa-builder-props-header">
            <span style="font-size:0.75rem;font-weight:700;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;">Properties</span>
            <span id="sbScreenLabel" style="font-size:0.75rem;color:var(--sa-text-secondary);">—</span>
        </div>

        {{-- Screen property controls — ALL use data-* attributes, NO inline JS ─ --}}
        <div id="sbPropsInner" style="flex:1;overflow-y:auto;">

            {{-- BACKGROUND --}}
            <div class="sb-section">
                <div class="sb-section-title">Background</div>
                <div class="sb-row">
                    <span class="sb-label">Type</span>
                    <select class="sa-input sa-input-sm sb-ctrl" data-prop="bg_type">
                        <option value="gradient">Gradient</option>
                        <option value="solid">Solid colour</option>
                    </select>
                </div>
                <div class="sb-row">
                    <span class="sb-label">From / Solid</span>
                    <input type="color" class="sb-color sb-ctrl" data-prop="bg_gradient_from">
                </div>
                <div class="sb-row sb-row--gradient">
                    <span class="sb-label">To</span>
                    <input type="color" class="sb-color sb-ctrl" data-prop="bg_gradient_to">
                </div>
                <div class="sb-row sb-row--gradient">
                    <span class="sb-label">Angle</span>
                    <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                        <input type="range" min="0" max="360" class="sb-ctrl sb-range" data-prop="bg_gradient_angle" style="flex:1;accent-color:var(--sa-red);">
                        <span class="sb-range-val">135°</span>
                    </div>
                </div>
            </div>

            {{-- LOGO --}}
            <div class="sb-section">
                <div class="sb-section-title">Logo</div>
                <div class="sb-row">
                    <span class="sb-label">Show</span>
                    <label class="sa-builder-toggle"><input type="checkbox" class="sb-ctrl sb-nested" data-nested="logo" data-prop="show"><span class="sa-builder-toggle-slider"></span></label>
                </div>
                <div class="sb-row">
                    <span class="sb-label">Size</span>
                    <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                        <input type="range" min="40" max="160" class="sb-ctrl sb-nested sb-range" data-nested="logo" data-prop="size" style="flex:1;accent-color:var(--sa-red);">
                        <span class="sb-range-val">80px</span>
                    </div>
                </div>
                <div class="sb-row">
                    <span class="sb-label">Radius</span>
                    <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                        <input type="range" min="0" max="60" class="sb-ctrl sb-nested sb-range" data-nested="logo" data-prop="radius" style="flex:1;accent-color:var(--sa-red);">
                        <span class="sb-range-val">20px</span>
                    </div>
                </div>
                <div class="sb-row">
                    <span class="sb-label">Entrance</span>
                    <select class="sa-input sa-input-sm sb-ctrl sb-nested" data-nested="logo" data-prop="animation">
                        <option value="zoomIn">Zoom In</option>
                        <option value="fadeIn">Fade In</option>
                        <option value="fadeInUp">Fade Up</option>
                    </select>
                </div>
            </div>

            {{-- HEADLINE --}}
            <div class="sb-section">
                <div class="sb-section-title">Headline</div>
                <div class="sb-row">
                    <span class="sb-label">Show</span>
                    <label class="sa-builder-toggle"><input type="checkbox" class="sb-ctrl sb-nested" data-nested="headline" data-prop="show"><span class="sa-builder-toggle-slider"></span></label>
                </div>
                <div class="sb-row">
                    <span class="sb-label">Text</span>
                    <input type="text" class="sa-input sa-input-sm sb-ctrl sb-nested" data-nested="headline" data-prop="text" placeholder="App name">
                </div>
                <div class="sb-row">
                    <span class="sb-label">Colour</span>
                    <input type="color" class="sb-color sb-ctrl sb-nested" data-nested="headline" data-prop="color">
                </div>
                <div class="sb-row">
                    <span class="sb-label">Size</span>
                    <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                        <input type="range" min="14" max="64" class="sb-ctrl sb-nested sb-range" data-nested="headline" data-prop="size" style="flex:1;accent-color:var(--sa-red);">
                        <span class="sb-range-val">32px</span>
                    </div>
                </div>
                <div class="sb-row">
                    <span class="sb-label">Weight</span>
                    <select class="sa-input sa-input-sm sb-ctrl sb-nested" data-nested="headline" data-prop="weight">
                        <option value="400">Regular</option>
                        <option value="600">Semi-bold</option>
                        <option value="700">Bold</option>
                        <option value="800" selected>Extra-bold</option>
                        <option value="900">Black</option>
                    </select>
                </div>
                <div class="sb-row">
                    <span class="sb-label">Entrance</span>
                    <select class="sa-input sa-input-sm sb-ctrl sb-nested" data-nested="headline" data-prop="animation">
                        <option value="fadeInUp">Fade Up</option>
                        <option value="fadeIn">Fade In</option>
                        <option value="zoomIn">Zoom In</option>
                        <option value="slideInLeft">Slide Left</option>
                    </select>
                </div>
            </div>

            {{-- SUBHEADLINE --}}
            <div class="sb-section">
                <div class="sb-section-title">Subheadline</div>
                <div class="sb-row">
                    <span class="sb-label">Show</span>
                    <label class="sa-builder-toggle"><input type="checkbox" class="sb-ctrl sb-nested" data-nested="subheadline" data-prop="show"><span class="sa-builder-toggle-slider"></span></label>
                </div>
                <div class="sb-row">
                    <span class="sb-label">Text</span>
                    <input type="text" class="sa-input sa-input-sm sb-ctrl sb-nested" data-nested="subheadline" data-prop="text" placeholder="Tagline">
                </div>
                <div class="sb-row">
                    <span class="sb-label">Colour</span>
                    <input type="color" class="sb-color sb-ctrl sb-nested" data-nested="subheadline" data-prop="color">
                </div>
                <div class="sb-row">
                    <span class="sb-label">Size</span>
                    <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                        <input type="range" min="12" max="28" class="sb-ctrl sb-nested sb-range" data-nested="subheadline" data-prop="size" style="flex:1;accent-color:var(--sa-red);">
                        <span class="sb-range-val">16px</span>
                    </div>
                </div>
            </div>

            {{-- BADGE --}}
            <div class="sb-section">
                <div class="sb-section-title">Badge / Tag</div>
                <div class="sb-row">
                    <span class="sb-label">Show</span>
                    <label class="sa-builder-toggle"><input type="checkbox" class="sb-ctrl sb-nested" data-nested="badge" data-prop="show"><span class="sa-builder-toggle-slider"></span></label>
                </div>
                <div class="sb-row">
                    <span class="sb-label">Text</span>
                    <input type="text" class="sa-input sa-input-sm sb-ctrl sb-nested" data-nested="badge" data-prop="text" placeholder="e.g. Beta">
                </div>
            </div>

            {{-- CTA --}}
            <div class="sb-section">
                <div class="sb-section-title">CTA Button</div>
                <div class="sb-row">
                    <span class="sb-label">Show</span>
                    <label class="sa-builder-toggle"><input type="checkbox" class="sb-ctrl sb-nested" data-nested="cta" data-prop="show"><span class="sa-builder-toggle-slider"></span></label>
                </div>
                <div class="sb-row">
                    <span class="sb-label">Label</span>
                    <input type="text" class="sa-input sa-input-sm sb-ctrl sb-nested" data-nested="cta" data-prop="text" placeholder="Get Started">
                </div>
                <div class="sb-row">
                    <span class="sb-label">Style</span>
                    <select class="sa-input sa-input-sm sb-ctrl sb-nested" data-nested="cta" data-prop="style">
                        <option value="white">White</option>
                        <option value="primary">Primary (red)</option>
                        <option value="outline">Outline</option>
                    </select>
                </div>
            </div>

            {{-- TIMING --}}
            <div class="sb-section">
                <div class="sb-section-title">Timing</div>
                <div class="sb-row">
                    <span class="sb-label">Duration</span>
                    <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                        <input type="range" min="1000" max="8000" step="500" class="sb-ctrl sb-range" data-prop="duration" style="flex:1;accent-color:var(--sa-red);">
                        <span class="sb-range-val">2800ms</span>
                    </div>
                </div>
                <div class="sb-row">
                    <span class="sb-label">Transition</span>
                    <select class="sa-input sa-input-sm sb-ctrl" data-prop="transition_in">
                        <option value="fade">Fade</option>
                        <option value="zoom">Zoom</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- GLOBAL SETTINGS at bottom ──────────────────────────────────────── --}}
        <div style="padding:0.875rem;border-top:1px solid var(--sa-border-light);flex-shrink:0;">
            <div style="font-size:0.6875rem;font-weight:700;color:var(--sa-text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.625rem;">Global</div>
            <div class="sb-row" style="margin-bottom:0.375rem;">
                <span class="sb-label">Config name</span>
                <input type="text" id="sbConfigName" class="sa-input sa-input-sm" placeholder="My Splash…">
            </div>
            <div class="sb-row" style="margin-bottom:0.25rem;">
                <span class="sb-label" style="font-size:0.7rem;">PWA only</span>
                <label class="sa-builder-toggle"><input type="checkbox" id="gOnlyPwa"><span class="sa-builder-toggle-slider"></span></label>
            </div>
            <div class="sb-row" style="margin-bottom:0.25rem;">
                <span class="sb-label" style="font-size:0.7rem;">Once/session</span>
                <label class="sa-builder-toggle"><input type="checkbox" id="gOnceSession" checked><span class="sa-builder-toggle-slider"></span></label>
            </div>
            <div class="sb-row" style="margin-bottom:0.25rem;">
                <span class="sb-label" style="font-size:0.7rem;">Progress dots</span>
                <label class="sa-builder-toggle"><input type="checkbox" id="gDots"><span class="sa-builder-toggle-slider"></span></label>
            </div>
            <div class="sb-row">
                <span class="sb-label" style="font-size:0.7rem;">Skip button</span>
                <label class="sa-builder-toggle"><input type="checkbox" id="gSkip"><span class="sa-builder-toggle-slider"></span></label>
            </div>
        </div>
    </aside>
</div>

{{-- Template modal ────────────────────────────────────────────────────────── --}}
<div id="sbTemplateModal" class="sb-modal-backdrop" style="display:none;">
    <div class="sb-modal-box">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">Choose a Template</h3>
            <button id="btnCloseTemplates" style="border:none;background:none;font-size:1.25rem;cursor:pointer;color:var(--sa-text-muted);"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="row g-3">
            @foreach($templates as $key => $tpl)
            <div class="col-6">
                <div class="sa-builder-template-card" data-template="{{ $key }}">
                    <div class="sa-builder-template-icon"><i class="bi {{ $tpl['icon'] }}"></i></div>
                    <div class="sa-builder-template-name">{{ $tpl['name'] }}</div>
                    <div class="sa-builder-template-label">{{ $tpl['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
/* ─────────────────────────────────────────────────────────────────────────────
   Splash Builder — single-file reactive JS
   No inline event handlers. All controls use data-* attributes + delegation.
──────────────────────────────────────────────────────────────────────────── */
(function () {
'use strict';

const CSRF = '{{ csrf_token() }}';

/* ── State ─────────────────────────────────────────────────────────────── */
const state = {
    configId:    @json($editId),
    name:        @json($editing?->name ?? 'My Splash'),
    selectedIdx: 0,
    screens:     [],
    global: {
        show_only_on_pwa:           false,
        show_only_once_per_session: true,
        progress_dots:              false,
        show_skip:                  false,
        safe_area:                  true,
        font:                       'Inter',
    },
};

/* ── Load editing config ────────────────────────────────────────────────── */
@if($editCfg)
(function () {
    const ec = @json($editCfg);
    if (ec) {
        state.screens = ec.screens || [];
        Object.assign(state.global, ec.global || {});
    }
})();
@endif

if (!state.screens.length) state.screens = [makeScreen()];

/* ── Default screen factory ─────────────────────────────────────────────── */
function makeScreen(ov) {
    return Object.assign({
        id: 's' + Date.now(),
        duration: 2800, transition_in: 'fade', transition_out: 'fade',
        bg_type: 'gradient', bg_color: '#A62C2C',
        bg_gradient_from: '#A62C2C', bg_gradient_to: '#1F1F1F', bg_gradient_angle: 135,
        bg_image: null,
        logo:        { show: true,  src: null, size: 80, radius: 20, animation: 'zoomIn' },
        headline:    { show: true,  text: 'SouthApp',           color: '#ffffff', size: 32, weight: '800', animation: 'fadeInUp' },
        subheadline: { show: true,  text: 'Community Marketplace', color: '#b0b0b0', size: 16, weight: '400', animation: 'fadeInUp' },
        badge:       { show: false, text: '', color: '#fff', bg: 'rgba(255,255,255,0.15)' },
        cta:         { show: false, text: 'Get Started', style: 'white', animation: 'fadeInUp' },
    }, ov || {});
}

/* ── DOM refs ───────────────────────────────────────────────────────────── */
const $screenList   = document.getElementById('sbScreenList');
const $preview      = document.getElementById('sbPreview');
const $frame        = document.getElementById('sbFrame');
const $propsInner   = document.getElementById('sbPropsInner');
const $screenLabel  = document.getElementById('sbScreenLabel');
const $configName   = document.getElementById('sbConfigName');
const $templateModal= document.getElementById('sbTemplateModal');

/* ── Initialise ─────────────────────────────────────────────────────────── */
$configName.value = state.name;
syncGlobalToggles();
renderScreenList();
selectScreen(0);

/* ── Screen list rendering ──────────────────────────────────────────────── */
function renderScreenList() {
    $screenList.innerHTML = '';
    state.screens.forEach(function (sc, i) {
        const item = document.createElement('div');
        item.className = 'sa-builder-screen-item' + (i === state.selectedIdx ? ' active' : '');
        item.innerHTML =
            '<div class="sa-builder-screen-thumb" style="' + bgStr(sc) + '"></div>' +
            '<span class="sa-builder-screen-num">Screen ' + (i + 1) + '</span>' +
            (state.screens.length > 1
                ? '<button class="sa-builder-screen-del" data-del="' + i + '" title="Remove"><i class="bi bi-trash3"></i></button>'
                : '');
        item.addEventListener('click', function (e) {
            if (e.target.closest('[data-del]')) return;
            selectScreen(i);
        });
        const delBtn = item.querySelector('[data-del]');
        if (delBtn) delBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (state.screens.length <= 1) return;
            state.screens.splice(i, 1);
            selectScreen(Math.max(0, Math.min(i, state.screens.length - 1)));
        });
        $screenList.appendChild(item);
    });
}

function bgStr(sc) {
    if (sc.bg_type === 'solid')
        return 'background:' + (sc.bg_color || '#A62C2C');
    if (sc.bg_type === 'image' && sc.bg_image)
        return 'background:url(' + sc.bg_image + ') center/cover no-repeat';
    return 'background:linear-gradient(' + (sc.bg_gradient_angle || 135) + 'deg,' +
           (sc.bg_gradient_from || '#A62C2C') + ',' + (sc.bg_gradient_to || '#1F1F1F') + ')';
}

/* ── Screen selection ───────────────────────────────────────────────────── */
function selectScreen(idx) {
    state.selectedIdx = idx;
    renderScreenList();
    if ($screenLabel) $screenLabel.textContent = 'Screen ' + (idx + 1);
    populateProps(state.screens[idx]);
    renderPreview(state.screens[idx]);
}

/* ── Populate property controls from screen data ────────────────────────── */
function populateProps(sc) {
    if (!sc) return;
    $propsInner.querySelectorAll('.sb-ctrl').forEach(function (el) {
        const prop   = el.dataset.prop;
        const nested = el.dataset.nested;
        if (!prop) return;

        const src = nested ? (sc[nested] || {}) : sc;
        let val = src[prop];

        // Show/hide gradient rows based on bg_type
        if (prop === 'bg_type') {
            toggleGradientRows(val);
        }

        if (el.type === 'checkbox') {
            el.checked = !!val;
        } else if (el.type === 'color') {
            // Colour inputs can't handle rgba — convert to nearest hex
            el.value = toHex(val) || '#ffffff';
        } else if (el.type === 'range') {
            el.value = val || el.min;
            updateRangeLabel(el);
        } else {
            el.value = val !== undefined ? val : '';
        }
    });
}

function toggleGradientRows(type) {
    $propsInner.querySelectorAll('.sb-row--gradient').forEach(function (r) {
        r.style.display = (type === 'gradient') ? '' : 'none';
    });
}

function toHex(val) {
    if (!val) return null;
    if (/^#[0-9a-f]{6}$/i.test(val)) return val;
    // For rgba values, just return a default
    const m = val.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
    if (m) {
        return '#' + [m[1],m[2],m[3]].map(n => (+n).toString(16).padStart(2,'0')).join('');
    }
    return null;
}

function updateRangeLabel(el) {
    const next = el.parentElement.querySelector('.sb-range-val');
    if (!next) return;
    const prop = el.dataset.prop;
    const val  = el.value;
    next.textContent = (prop === 'duration') ? val + 'ms' : val + 'px';
}

/* ── Property control → state (event delegation) ───────────────────────── */
$propsInner.addEventListener('input',  onPropChange);
$propsInner.addEventListener('change', onPropChange);

function onPropChange(e) {
    const el     = e.target;
    if (!el.classList.contains('sb-ctrl')) return;

    const prop   = el.dataset.prop;
    const nested = el.dataset.nested;
    if (!prop) return;

    const sc  = state.screens[state.selectedIdx];
    if (!sc) return;

    let val = el.type === 'checkbox' ? el.checked : el.value;
    if (el.type === 'range') {
        val = +val;
        updateRangeLabel(el);
    } else if (el.type === 'number') {
        val = +val;
    }

    if (nested) {
        if (!sc[nested]) sc[nested] = {};
        sc[nested][prop] = val;
    } else {
        sc[prop] = val;
        if (prop === 'bg_type') toggleGradientRows(val);
        // Keep bg_color in sync with bg_gradient_from for solid type
        if (prop === 'bg_gradient_from') sc.bg_color = val;
    }

    renderPreview(sc);
    // Refresh thumbnail
    const thumbs = $screenList.querySelectorAll('.sa-builder-screen-thumb');
    if (thumbs[state.selectedIdx]) thumbs[state.selectedIdx].style = bgStr(sc);
}

/* ── Live preview renderer ──────────────────────────────────────────────── */
function renderPreview(sc) {
    if (!sc) return;
    $preview.setAttribute('style', bgStr(sc) + ';display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:32px 20px;position:relative;font-family:Inter,-apple-system,sans-serif;height:100%;overflow:hidden;');

    let h = '';

    // Logo
    const lg = sc.logo;
    if (lg && lg.show) {
        const sz = lg.size || 80;
        const r  = lg.radius !== undefined ? lg.radius : 20;
        h += '<img src="' + (lg.src || '/icons/icon-192.png') + '" ' +
             'style="width:' + Math.round(sz * 0.72) + 'px;height:' + Math.round(sz * 0.72) + 'px;' +
             'border-radius:' + r + 'px;object-fit:cover;box-shadow:0 6px 24px rgba(0,0,0,0.22);margin-bottom:10px;" ' +
             'onerror="this.style.display=\'none\'" alt="">';
    }

    // Headline
    const hl = sc.headline;
    if (hl && hl.show && hl.text) {
        h += '<div style="color:' + (hl.color || '#fff') + ';' +
             'font-size:' + Math.round((hl.size || 32) * 0.72) + 'px;' +
             'font-weight:' + (hl.weight || '800') + ';line-height:1.2;margin-top:4px;">' +
             escHtml(hl.text) + '</div>';
    }

    // Subheadline
    const sl = sc.subheadline;
    if (sl && sl.show && sl.text) {
        h += '<div style="color:' + (sl.color || '#ccc') + ';' +
             'font-size:' + Math.round((sl.size || 16) * 0.72) + 'px;' +
             'font-weight:' + (sl.weight || '400') + ';margin-top:6px;line-height:1.5;max-width:210px;">' +
             escHtml(sl.text) + '</div>';
    }

    // Badge
    const bd = sc.badge;
    if (bd && bd.show && bd.text) {
        h += '<span style="margin-top:10px;display:inline-block;padding:3px 11px;border-radius:100px;font-size:10px;font-weight:600;' +
             'color:' + (bd.color || '#fff') + ';background:' + (bd.bg || 'rgba(255,255,255,0.2)') + ';">' +
             escHtml(bd.text) + '</span>';
    }

    // CTA
    const ct = sc.cta;
    if (ct && ct.show && ct.text) {
        const bg = ct.style === 'primary' ? '#A62C2C' : (ct.style === 'outline' ? 'transparent' : '#fff');
        const c  = ct.style === 'white' ? '#A62C2C' : '#fff';
        const bo = ct.style === 'outline' ? '2px solid rgba(255,255,255,0.7)' : 'none';
        h += '<button style="margin-top:20px;padding:9px 26px;border-radius:100px;border:' + bo + ';background:' + bg + ';color:' + c + ';font-size:12px;font-weight:700;cursor:default;">' +
             escHtml(ct.text) + '</button>';
    }

    // Progress dots
    if (state.global.progress_dots && state.screens.length > 1) {
        h += '<div style="position:absolute;bottom:18px;left:50%;transform:translateX(-50%);display:flex;gap:5px;">';
        state.screens.forEach(function (_, di) {
            const active = di === state.selectedIdx;
            h += '<span style="display:inline-block;width:' + (active ? '18px' : '6px') + ';height:6px;border-radius:3px;' +
                 'background:rgba(255,255,255,' + (active ? '0.9' : '0.35') + ');transition:all 0.25s;"></span>';
        });
        h += '</div>';
    }

    $preview.innerHTML = h;
}

function escHtml(s) {
    return String(s || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

/* ── Button wiring ──────────────────────────────────────────────────────── */
document.getElementById('btnAddScreen').addEventListener('click', function () {
    state.screens.push(makeScreen());
    selectScreen(state.screens.length - 1);
});

document.getElementById('btnTemplates').addEventListener('click', function () {
    $templateModal.style.display = 'flex';
});

document.getElementById('btnCloseTemplates').addEventListener('click', function () {
    $templateModal.style.display = 'none';
});

$templateModal.addEventListener('click', function (e) {
    const card = e.target.closest('[data-template]');
    if (!card) return;
    applyTemplate(card.dataset.template);
});

document.querySelectorAll('.sa-builder-dev-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.sa-builder-dev-btn').forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        const d = btn.dataset.device;
        if (d === 'tablet')        { $frame.style.width = '320px'; $frame.style.height = '440px'; }
        else if (d === 'desktop')  { $frame.style.width = '480px'; $frame.style.height = '280px'; }
        else                       { $frame.style.width = '240px'; $frame.style.height = '480px'; }
    });
});

document.getElementById('btnNew').addEventListener('click', function () {
    const n = prompt('Config name:', 'My Splash ' + new Date().toLocaleDateString('en-ZA'));
    if (!n) return;
    state.configId   = null;
    state.name       = n;
    $configName.value = n;
    state.screens    = [makeScreen()];
    selectScreen(0);
});

document.getElementById('btnSave').addEventListener('click', saveConfig);

const activateBtn = document.getElementById('btnActivate');
if (activateBtn) {
    activateBtn.addEventListener('click', function () {
        const id     = activateBtn.dataset.id;
        const active = activateBtn.dataset.active === '1';
        const url    = active ? '/admin/splash/deactivate' : '/admin/splash/' + id + '/activate';
        fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF } })
            .then(function () { window.location.reload(); });
    });
}

/* ── Template application ────────────────────────────────────────────────── */
function applyTemplate(key) {
    fetch('/admin/splash/template', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ template: key }),
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        if (!data.success) return;
        state.configId = data.id;
        state.name     = data.config.screens ? (key.charAt(0).toUpperCase() + key.slice(1)) : state.name;
        $configName.value = state.name;
        state.screens  = data.config.screens || [makeScreen()];
        Object.assign(state.global, data.config.global || {});
        syncGlobalToggles();
        $templateModal.style.display = 'none';
        selectScreen(0);
    })
    .catch(function (e) { console.error('Template error:', e); });
}

/* ── Save ───────────────────────────────────────────────────────────────── */
function saveConfig() {
    const name = $configName.value.trim() || 'My Splash';
    const cfg = {
        screens: state.screens,
        global: {
            show_only_on_pwa:           document.getElementById('gOnlyPwa').checked,
            show_only_once_per_session: document.getElementById('gOnceSession').checked,
            progress_dots:              document.getElementById('gDots').checked,
            show_skip:                  document.getElementById('gSkip').checked,
            safe_area: true, font: 'Inter',
        },
    };

    const url    = state.configId ? '/admin/splash/' + state.configId : '/admin/splash';
    const method = state.configId ? 'PUT' : 'POST';

    fetch(url, {
        method:  method,
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body:    JSON.stringify({ name: name, config: cfg }),
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        if (!data.success) { alert('Save failed.'); return; }
        if (!state.configId && data.id) state.configId = data.id;
        // Brief visual feedback
        const btn = document.getElementById('btnSave');
        btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Saved';
        setTimeout(function () {
            btn.innerHTML = '<i class="bi bi-check-circle"></i> Save';
            window.location.href = '/admin/splash?id=' + state.configId;
        }, 1200);
    })
    .catch(function (e) { alert('Error: ' + e.message); });
}

/* ── Sync global toggles → state ────────────────────────────────────────── */
function syncGlobalToggles() {
    document.getElementById('gOnlyPwa').checked    = !!state.global.show_only_on_pwa;
    document.getElementById('gOnceSession').checked = state.global.show_only_once_per_session !== false;
    document.getElementById('gDots').checked        = !!state.global.progress_dots;
    document.getElementById('gSkip').checked        = !!state.global.show_skip;
}

['gDots','gSkip'].forEach(function (id) {
    document.getElementById(id).addEventListener('change', function () {
        state.global.progress_dots = document.getElementById('gDots').checked;
        state.global.show_skip     = document.getElementById('gSkip').checked;
        renderPreview(state.screens[state.selectedIdx]);
    });
});

})(); // end IIFE
</script>
@endpush
@endsection

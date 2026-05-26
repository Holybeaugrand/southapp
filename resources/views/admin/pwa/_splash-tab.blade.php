@php
    $splashActive    = \App\Models\SplashConfig::active();
    $splashConfigs   = \App\Models\SplashConfig::latest()->get();
    $splashTemplates = \App\Models\SplashConfig::templates();
    $editingSplash   = $splashActive ?? $splashConfigs->first();
@endphp

{{-- ═══════════════════════════════════════════════════════════════════════
     SPLASH BUILDER — embedded in PWA Manager tab
     All API calls use existing /admin/splash/* routes via fetch().
     No form fields overlap with the main PWA form.
════════════════════════════════════════════════════════════════════════ --}}

{{-- ── Status bar ───────────────────────────────────────────────────── --}}
<div class="sa-card sa-card-body mb-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,var(--sa-red),#8F2323);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
                <i class="bi bi-layers"></i>
            </div>
            <div>
                <h3 class="mb-0" style="font-size:1.0625rem;">Startup Splash Builder</h3>
                <p class="mb-0 text-secondary" style="font-size:0.75rem;">
                    @if($splashActive)
                        Active: <strong>{{ $splashActive->name }}</strong> — {{ count($splashActive->config['screens'] ?? []) }} screen(s)
                    @else
                        No active splash — select a template to get started
                    @endif
                </p>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <span id="sbSaveStatus" style="font-size:0.8125rem;color:var(--sa-text-muted);align-self:center;display:none;"></span>
            <button class="sa-btn sa-btn-outline sa-btn-sm" id="sbBtnNew"><i class="bi bi-plus-circle"></i> New</button>
            <button class="sa-btn sa-btn-red sa-btn-sm" id="sbBtnSave"><i class="bi bi-check-circle"></i> Save</button>
            @if($splashActive)
            <button class="sa-btn sa-btn-outline sa-btn-sm" id="sbBtnDeactivate" style="border-color:var(--sa-danger);color:var(--sa-danger);">
                <i class="bi bi-stop-circle"></i> Deactivate
            </button>
            @endif
        </div>
    </div>
</div>

{{-- ── Template picker ──────────────────────────────────────────────── --}}
<div class="sa-card sa-card-body mb-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="mb-0" style="font-size:0.9375rem;font-weight:700;">
            <i class="bi bi-grid-3x3-gap" style="color:var(--sa-red);"></i> Templates
        </h4>
        <span style="font-size:0.75rem;color:var(--sa-text-muted);">Click to load into builder</span>
    </div>
    <div style="display:flex;gap:0.75rem;overflow-x:auto;padding-bottom:0.5rem;scrollbar-width:thin;">
        @foreach($splashTemplates as $tKey => $tpl)
        <div class="sb-tpl-card" data-template="{{ $tKey }}" title="{{ $tpl['label'] }}">
            <div class="sb-tpl-preview" style="background:linear-gradient(145deg,{{ $tpl['preview_from'] }},{{ $tpl['preview_to'] }});">
                <i class="bi {{ $tpl['icon'] }}" style="font-size:1.375rem;color:rgba(255,255,255,0.85);"></i>
            </div>
            <div class="sb-tpl-name">{{ $tpl['name'] }}</div>
            <div class="sb-tpl-label">{{ $tpl['label'] }}</div>
        </div>
        @endforeach
    </div>
</div>

{{-- ── Builder ──────────────────────────────────────────────────────── --}}
<div class="sa-card p-0 mb-3" style="overflow:hidden;">
    <div class="sb-embedded-wrap">

        {{-- Left: screen list + config list ─────────────────────────── --}}
        <div class="sb-embedded-left">
            <div class="sb-embedded-section-header">
                <span>Screens</span>
                <button class="sb-icon-btn" id="sbBtnAddScreen" title="Add screen"><i class="bi bi-plus-lg"></i></button>
            </div>
            <div id="sbScreenList2" class="sb-screen-list"></div>

            <div class="sb-embedded-section-header" style="margin-top:auto;border-top:1px solid var(--sa-border-light);">
                <span>Saved</span>
            </div>
            <div id="sbConfigList" class="sb-config-list">
                @foreach($splashConfigs as $cfg)
                <div class="sb-config-item {{ $editingSplash?->id === $cfg->id ? 'active' : '' }}"
                     data-cfg-id="{{ $cfg->id }}" title="{{ $cfg->name }}">
                    <span class="sb-config-name">{{ $cfg->name }}</span>
                    @if($cfg->is_active)<i class="bi bi-circle-fill" style="font-size:0.4rem;color:var(--sa-success);flex-shrink:0;"></i>@endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Center: device preview ────────────────────────────────── --}}
        <div class="sb-embedded-center">
            {{-- Device switcher --}}
            <div class="sb-device-switcher">
                <button class="sb-dev-btn active" data-dev="iphone" title="iPhone">
                    <i class="bi bi-phone"></i><span>iPhone</span>
                </button>
                <button class="sb-dev-btn" data-dev="android" title="Android">
                    <i class="bi bi-phone-fill"></i><span>Android</span>
                </button>
                <button class="sb-dev-btn" data-dev="tablet" title="Tablet">
                    <i class="bi bi-tablet"></i><span>Tablet</span>
                </button>
            </div>

            {{-- Preview frame --}}
            <div class="sb-device-frame sb-device-iphone" id="sbDeviceFrame">
                {{-- Dynamic Island / notch --}}
                <div class="sb-device-island" id="sbDeviceIsland"></div>
                {{-- Screen --}}
                <div class="sb-device-screen" id="sbPreview2">
                    <div class="sb-preview-placeholder">
                        <i class="bi bi-layers" style="font-size:2rem;color:rgba(255,255,255,0.4);"></i>
                        <p style="color:rgba(255,255,255,0.5);font-size:0.75rem;margin-top:0.5rem;">Select or add a screen</p>
                    </div>
                </div>
                {{-- Home indicator --}}
                <div class="sb-device-home" id="sbDeviceHome"></div>
            </div>

            {{-- Activate button --}}
            <div style="text-align:center;margin-top:0.75rem;">
                <button class="sa-btn sa-btn-sm sa-btn-red" id="sbBtnActivate" style="display:none;">
                    <i class="bi bi-play-circle"></i> Activate This Splash
                </button>
            </div>
        </div>

        {{-- Right: property controls ─────────────────────────────── --}}
        <div class="sb-embedded-right">
            <div class="sb-embedded-section-header">
                <span>Properties</span>
                <span id="sbScreenLabel2" style="font-size:0.7rem;color:var(--sa-text-muted);">—</span>
            </div>

            <div id="sbPropsInner2" style="flex:1;overflow-y:auto;">

                {{-- BACKGROUND --}}
                <div class="sb-section">
                    <div class="sb-section-title">Background</div>
                    <div class="sb-row">
                        <span class="sb-label">Type</span>
                        <select class="sa-input sa-input-sm sb-ctrl2" data-prop="bg_type">
                            <option value="gradient">Gradient</option>
                            <option value="solid">Solid</option>
                            <option value="image">Image</option>
                        </select>
                    </div>
                    <div class="sb-row sb2-gradient-row">
                        <span class="sb-label">From</span>
                        <input type="color" class="sb-color sb-ctrl2" data-prop="bg_gradient_from">
                    </div>
                    <div class="sb-row sb2-gradient-row">
                        <span class="sb-label">To</span>
                        <input type="color" class="sb-color sb-ctrl2" data-prop="bg_gradient_to">
                    </div>
                    <div class="sb-row sb2-solid-row" style="display:none;">
                        <span class="sb-label">Colour</span>
                        <input type="color" class="sb-color sb-ctrl2" data-prop="bg_color">
                    </div>
                    <div class="sb-row sb2-gradient-row">
                        <span class="sb-label">Angle</span>
                        <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                            <input type="range" min="0" max="360" class="sb-ctrl2 sb-range2" data-prop="bg_gradient_angle" style="flex:1;accent-color:var(--sa-red);">
                            <span class="sb-range-val">135°</span>
                        </div>
                    </div>
                    {{-- Image upload --}}
                    <div class="sb-row sb2-image-row" style="display:none;">
                        <span class="sb-label">Image</span>
                        <div style="flex:1;">
                            <label class="sb-upload-btn">
                                <input type="file" id="sbBgImageInput" accept="image/*" style="display:none;">
                                <i class="bi bi-upload"></i> Upload
                            </label>
                            <div id="sbBgImagePreview" style="display:none;margin-top:0.375rem;font-size:0.7rem;color:var(--sa-text-muted);"></div>
                        </div>
                    </div>
                </div>

                {{-- LOGO --}}
                <div class="sb-section">
                    <div class="sb-section-title">Logo / Icon</div>
                    <div class="sb-row">
                        <span class="sb-label">Show</span>
                        <label class="sa-builder-toggle"><input type="checkbox" class="sb-ctrl2 sb-nested2" data-nested="logo" data-prop="show"><span class="sa-builder-toggle-slider"></span></label>
                    </div>

                    {{-- Logo image upload --}}
                    <div class="sb-row" style="align-items:flex-start;gap:0.5rem;">
                        <span class="sb-label" style="padding-top:0.25rem;">Image</span>
                        <div style="flex:1;min-width:0;">
                            {{-- Current logo preview --}}
                            <div id="sbLogoPreviewWrap" style="margin-bottom:0.5rem;display:flex;align-items:center;gap:0.5rem;">
                                <img id="sbLogoPreviewImg"
                                     src="/icons/icon-192.png"
                                     alt="Logo preview"
                                     style="width:40px;height:40px;border-radius:10px;object-fit:cover;border:1px solid var(--sa-border-light);background:var(--sa-bg);"
                                     onerror="this.style.opacity='0.3'">
                                <div style="min-width:0;">
                                    <div id="sbLogoFileName" style="font-size:0.6875rem;color:var(--sa-text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:120px;">App icon (default)</div>
                                    <button type="button" id="sbLogoClearBtn"
                                            style="display:none;border:none;background:none;padding:0;font-size:0.6875rem;color:var(--sa-danger);cursor:pointer;margin-top:1px;">
                                        ✕ Remove custom logo
                                    </button>
                                </div>
                            </div>
                            {{-- Upload button --}}
                            <label class="sb-upload-btn" style="display:inline-flex;cursor:pointer;" id="sbLogoUploadLabel">
                                <input type="file" id="sbLogoInput" accept="image/png,image/jpeg,image/webp,image/svg+xml" style="display:none;">
                                <i class="bi bi-upload"></i> Upload logo
                            </label>
                            <div id="sbLogoUploadProgress" style="display:none;margin-top:0.375rem;font-size:0.6875rem;color:var(--sa-text-muted);">
                                <i class="bi bi-hourglass-split"></i> Uploading…
                            </div>
                        </div>
                    </div>

                    <div class="sb-row">
                        <span class="sb-label">Size</span>
                        <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                            <input type="range" min="40" max="160" class="sb-ctrl2 sb-nested2 sb-range2" data-nested="logo" data-prop="size" style="flex:1;accent-color:var(--sa-red);">
                            <span class="sb-range-val">80px</span>
                        </div>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Radius</span>
                        <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                            <input type="range" min="0" max="60" class="sb-ctrl2 sb-nested2 sb-range2" data-nested="logo" data-prop="radius" style="flex:1;accent-color:var(--sa-red);">
                            <span class="sb-range-val">20px</span>
                        </div>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Entrance</span>
                        <select class="sa-input sa-input-sm sb-ctrl2 sb-nested2" data-nested="logo" data-prop="animation">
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
                        <label class="sa-builder-toggle"><input type="checkbox" class="sb-ctrl2 sb-nested2" data-nested="headline" data-prop="show"><span class="sa-builder-toggle-slider"></span></label>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Text</span>
                        <input type="text" class="sa-input sa-input-sm sb-ctrl2 sb-nested2" data-nested="headline" data-prop="text" placeholder="App name">
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Colour</span>
                        <input type="color" class="sb-color sb-ctrl2 sb-nested2" data-nested="headline" data-prop="color">
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Size</span>
                        <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                            <input type="range" min="14" max="64" class="sb-ctrl2 sb-nested2 sb-range2" data-nested="headline" data-prop="size" style="flex:1;accent-color:var(--sa-red);">
                            <span class="sb-range-val">32px</span>
                        </div>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Weight</span>
                        <select class="sa-input sa-input-sm sb-ctrl2 sb-nested2" data-nested="headline" data-prop="weight">
                            <option value="400">Regular</option>
                            <option value="600">Semi-bold</option>
                            <option value="700">Bold</option>
                            <option value="800">Extra-bold</option>
                            <option value="900">Black</option>
                        </select>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Entrance</span>
                        <select class="sa-input sa-input-sm sb-ctrl2 sb-nested2" data-nested="headline" data-prop="animation">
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
                        <label class="sa-builder-toggle"><input type="checkbox" class="sb-ctrl2 sb-nested2" data-nested="subheadline" data-prop="show"><span class="sa-builder-toggle-slider"></span></label>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Text</span>
                        <input type="text" class="sa-input sa-input-sm sb-ctrl2 sb-nested2" data-nested="subheadline" data-prop="text" placeholder="Tagline">
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Colour</span>
                        <input type="color" class="sb-color sb-ctrl2 sb-nested2" data-nested="subheadline" data-prop="color">
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Size</span>
                        <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                            <input type="range" min="12" max="28" class="sb-ctrl2 sb-nested2 sb-range2" data-nested="subheadline" data-prop="size" style="flex:1;accent-color:var(--sa-red);">
                            <span class="sb-range-val">16px</span>
                        </div>
                    </div>
                </div>

                {{-- BADGE --}}
                <div class="sb-section">
                    <div class="sb-section-title">Badge / Tag</div>
                    <div class="sb-row">
                        <span class="sb-label">Show</span>
                        <label class="sa-builder-toggle"><input type="checkbox" class="sb-ctrl2 sb-nested2" data-nested="badge" data-prop="show"><span class="sa-builder-toggle-slider"></span></label>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Text</span>
                        <input type="text" class="sa-input sa-input-sm sb-ctrl2 sb-nested2" data-nested="badge" data-prop="text" placeholder="Beta, v2.0…">
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Text colour</span>
                        <input type="color" class="sb-color sb-ctrl2 sb-nested2" data-nested="badge" data-prop="color">
                    </div>
                </div>

                {{-- CTA --}}
                <div class="sb-section">
                    <div class="sb-section-title">CTA Button</div>
                    <div class="sb-row">
                        <span class="sb-label">Show</span>
                        <label class="sa-builder-toggle"><input type="checkbox" class="sb-ctrl2 sb-nested2" data-nested="cta" data-prop="show"><span class="sa-builder-toggle-slider"></span></label>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Label</span>
                        <input type="text" class="sa-input sa-input-sm sb-ctrl2 sb-nested2" data-nested="cta" data-prop="text" placeholder="Get Started">
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Style</span>
                        <select class="sa-input sa-input-sm sb-ctrl2 sb-nested2" data-nested="cta" data-prop="style">
                            <option value="white">White</option>
                            <option value="primary">Primary</option>
                            <option value="outline">Outline</option>
                        </select>
                    </div>
                </div>

                {{-- TIMING --}}
                <div class="sb-section">
                    <div class="sb-section-title">Timing & Motion</div>
                    <div class="sb-row">
                        <span class="sb-label">Duration</span>
                        <div style="display:flex;gap:0.375rem;align-items:center;flex:1;">
                            <input type="range" min="1000" max="8000" step="250" class="sb-ctrl2 sb-range2" data-prop="duration" style="flex:1;accent-color:var(--sa-red);">
                            <span class="sb-range-val">2800ms</span>
                        </div>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label">Transition</span>
                        <select class="sa-input sa-input-sm sb-ctrl2" data-prop="transition_in">
                            <option value="fade">Fade</option>
                            <option value="zoom">Zoom</option>
                            <option value="slide">Slide</option>
                        </select>
                    </div>
                </div>

                {{-- GLOBAL --}}
                <div class="sb-section">
                    <div class="sb-section-title">Global Settings</div>
                    <div class="sb-row">
                        <span class="sb-label">Config name</span>
                        <input type="text" id="sbConfigName2" class="sa-input sa-input-sm" placeholder="My Splash…">
                    </div>
                    <div class="sb-row">
                        <span class="sb-label" style="font-size:0.7rem;">PWA only</span>
                        <label class="sa-builder-toggle"><input type="checkbox" id="sbGOnlyPwa"><span class="sa-builder-toggle-slider"></span></label>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label" style="font-size:0.7rem;">Once/session</span>
                        <label class="sa-builder-toggle"><input type="checkbox" id="sbGOnce" checked><span class="sa-builder-toggle-slider"></span></label>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label" style="font-size:0.7rem;">Progress dots</span>
                        <label class="sa-builder-toggle"><input type="checkbox" id="sbGDots"><span class="sa-builder-toggle-slider"></span></label>
                    </div>
                    <div class="sb-row">
                        <span class="sb-label" style="font-size:0.7rem;">Skip button</span>
                        <label class="sa-builder-toggle"><input type="checkbox" id="sbGSkip"><span class="sa-builder-toggle-slider"></span></label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Embedded builder JavaScript --}}
<script>
(function () {
'use strict';

const CSRF          = '{{ csrf_token() }}';
const UPLOAD_URL    = '{{ route("admin.splash.upload-asset") }}';
const TPL_URL       = '{{ route("admin.splash.template") }}';
const STORE_URL     = '{{ route("admin.splash.store") }}';
const ACTIVATE_URL  = id => '/admin/splash/' + id + '/activate';
const UPDATE_URL    = id => '/admin/splash/' + id;
const DEACTIVATE_URL= '{{ route("admin.splash.deactivate") }}';

/* ── State ─────────────────────────────────────────────────────────── */
const state = {
    configId:    @json($editingSplash?->id),
    name:        @json($editingSplash?->name ?? 'My Splash'),
    selectedIdx: 0,
    screens:     [],
    isActive:    @json($editingSplash?->is_active ?? false),
    global: { show_only_on_pwa: false, show_only_once_per_session: true, progress_dots: false, show_skip: false, safe_area: true, font: 'Inter' },
};

@if($editingSplash?->config)
(function () {
    const ec = @json($editingSplash->config);
    if (ec) {
        state.screens = (ec.screens || []).map(function(s){ return Object.assign(makeScreen(), s); });
        Object.assign(state.global, ec.global || {});
    }
})();
@endif

if (!state.screens.length) state.screens = [makeScreen()];

/* ── Screen factory ────────────────────────────────────────────────── */
function makeScreen(ov) {
    return Object.assign({
        id:'s'+Date.now(), duration:2800, transition_in:'fade', transition_out:'fade',
        bg_type:'gradient', bg_color:'#A62C2C',
        bg_gradient_from:'#A62C2C', bg_gradient_to:'#1F1F1F', bg_gradient_angle:135, bg_image:null,
        logo:        { show:true,  src:null, size:80, radius:20, animation:'zoomIn' },
        headline:    { show:true,  text:'SouthApp', color:'#ffffff', size:32, weight:'800', animation:'fadeInUp' },
        subheadline: { show:true,  text:'Community Marketplace', color:'#aaaaaa', size:16, weight:'400', animation:'fadeInUp' },
        badge:       { show:false, text:'', color:'#fff', bg:'rgba(255,255,255,0.15)' },
        cta:         { show:false, text:'Get Started', style:'white', animation:'fadeInUp' },
    }, ov || {});
}

/* ── DOM refs ──────────────────────────────────────────────────────── */
const $list     = document.getElementById('sbScreenList2');
const $preview  = document.getElementById('sbPreview2');
const $frame    = document.getElementById('sbDeviceFrame');
const $island   = document.getElementById('sbDeviceIsland');
const $home     = document.getElementById('sbDeviceHome');
const $props    = document.getElementById('sbPropsInner2');
const $label    = document.getElementById('sbScreenLabel2');
const $cfgName  = document.getElementById('sbConfigName2');
const $actBtn   = document.getElementById('sbBtnActivate');
const $status   = document.getElementById('sbSaveStatus');

/* ── Boot ──────────────────────────────────────────────────────────── */
$cfgName.value = state.name;
syncGlobals();
renderList();
selectScreen(0);
updateActivateBtn();

/* ── Screen list ───────────────────────────────────────────────────── */
function renderList() {
    $list.innerHTML = '';
    state.screens.forEach(function (sc, i) {
        const el = document.createElement('div');
        el.className = 'sb-screen-item' + (i === state.selectedIdx ? ' active' : '');
        el.innerHTML = '<div class="sb-screen-thumb" style="' + bgStr(sc) + '"></div>' +
            '<span class="sb-screen-num">Screen ' + (i+1) + '</span>' +
            (state.screens.length > 1 ? '<button class="sb-screen-del" data-i="'+i+'" title="Remove"><i class="bi bi-trash3"></i></button>' : '');
        el.addEventListener('click', function(e){
            if (e.target.closest('[data-i]')) return;
            selectScreen(i);
        });
        const del = el.querySelector('[data-i]');
        if (del) del.addEventListener('click', function(e){
            e.stopPropagation();
            if (state.screens.length <= 1) return;
            state.screens.splice(i, 1);
            selectScreen(Math.max(0, Math.min(i, state.screens.length-1)));
        });
        $list.appendChild(el);
    });
}

function bgStr(sc) {
    if (sc.bg_type === 'solid') return 'background:' + (sc.bg_color||'#A62C2C');
    if (sc.bg_type === 'image' && sc.bg_image) return 'background:url('+sc.bg_image+') center/cover no-repeat';
    return 'background:linear-gradient('+(sc.bg_gradient_angle||135)+'deg,'+(sc.bg_gradient_from||'#A62C2C')+','+(sc.bg_gradient_to||'#1F1F1F')+')';
}

/* ── Select screen ─────────────────────────────────────────────────── */
function selectScreen(idx) {
    state.selectedIdx = idx;
    renderList();
    if ($label) $label.textContent = 'Screen ' + (idx+1) + ' / ' + state.screens.length;
    populateProps(state.screens[idx]);
    renderPreview(state.screens[idx]);
}

/* ── Populate controls ─────────────────────────────────────────────── */
function populateProps(sc) {
    if (!sc) return;
    $props.querySelectorAll('.sb-ctrl2').forEach(function(el){
        const prop = el.dataset.prop, nested = el.dataset.nested;
        if (!prop) return;
        const src = nested ? (sc[nested]||{}) : sc;
        const val = src[prop];
        if (el.type==='checkbox') { el.checked = !!val; }
        else if (el.type==='color') { el.value = toHex(val)||'#ffffff'; }
        else if (el.type==='range') { el.value = val||el.min; updateRangeLabel(el); }
        else { el.value = val!==undefined ? val : ''; }
    });
    // Show/hide type-specific rows
    toggleBgRows(sc.bg_type || 'gradient');
    // Sync logo preview UI
    const logoSrc = sc.logo?.src || null;
    updateLogoPreviewUI(logoSrc, logoSrc ? 'Custom logo' : null);
}

function toggleBgRows(type) {
    $props.querySelectorAll('.sb2-gradient-row').forEach(r => r.style.display = type==='gradient' ? '' : 'none');
    $props.querySelectorAll('.sb2-solid-row').forEach(r => r.style.display = type==='solid' ? '' : 'none');
    $props.querySelectorAll('.sb2-image-row').forEach(r => r.style.display = type==='image' ? '' : 'none');
}

function toHex(val) {
    if (!val) return null;
    if (/^#[0-9a-f]{6}$/i.test(val)) return val;
    const m = val.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
    if (m) return '#'+[m[1],m[2],m[3]].map(n=>(+n).toString(16).padStart(2,'0')).join('');
    return null;
}

function updateRangeLabel(el) {
    const sib = el.parentElement.querySelector('.sb-range-val');
    if (!sib) return;
    const v = el.value;
    sib.textContent = (el.dataset.prop==='duration') ? v+'ms' : v+'px';
}

/* ── Event delegation for controls ─────────────────────────────────── */
$props.addEventListener('input',  onCtrl);
$props.addEventListener('change', onCtrl);

function onCtrl(e) {
    const el = e.target;
    if (!el.classList.contains('sb-ctrl2')) return;
    const prop = el.dataset.prop, nested = el.dataset.nested;
    if (!prop) return;
    const sc = state.screens[state.selectedIdx];
    if (!sc) return;
    let val = el.type==='checkbox' ? el.checked : el.value;
    if (el.type==='range' || el.type==='number') { val = +val; updateRangeLabel(el); }
    if (nested) { if (!sc[nested]) sc[nested]={}; sc[nested][prop]=val; }
    else {
        sc[prop] = val;
        if (prop==='bg_type') toggleBgRows(val);
        if (prop==='bg_gradient_from') sc.bg_color = val;
    }
    renderPreview(sc);
    const t = $list.querySelectorAll('.sb-screen-thumb')[state.selectedIdx];
    if (t) t.setAttribute('style', bgStr(sc));
}

/* ── Preview renderer ──────────────────────────────────────────────── */
function renderPreview(sc) {
    if (!sc) { $preview.innerHTML = ''; return; }
    $preview.setAttribute('style',
        bgStr(sc)+';display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;' +
        'padding:env(safe-area-inset-top,32px) 20px env(safe-area-inset-bottom,24px);position:relative;font-family:Inter,-apple-system,sans-serif;height:100%;overflow:hidden;');

    let h = '';
    const lg=sc.logo, hl=sc.headline, sl=sc.subheadline, bd=sc.badge, ct=sc.cta;

    if (lg&&lg.show) {
        const sz=Math.round((lg.size||80)*0.68), r=lg.radius!==undefined?lg.radius:20;
        h+='<img src="'+(lg.src||'/icons/icon-192.png')+'" style="width:'+sz+'px;height:'+sz+'px;border-radius:'+r+'px;object-fit:cover;box-shadow:0 6px 24px rgba(0,0,0,0.22);margin-bottom:8px;" onerror="this.style.display=\'none\'" alt="">';
    }
    if (hl&&hl.show&&hl.text) {
        h+='<div style="color:'+(hl.color||'#fff')+';font-size:'+Math.round((hl.size||32)*0.68)+'px;font-weight:'+(hl.weight||'800')+';line-height:1.2;margin-top:6px;">'+e(hl.text)+'</div>';
    }
    if (sl&&sl.show&&sl.text) {
        h+='<div style="color:'+(sl.color||'#ccc')+';font-size:'+Math.round((sl.size||16)*0.68)+'px;font-weight:'+(sl.weight||'400')+';margin-top:5px;line-height:1.5;max-width:200px;">'+e(sl.text)+'</div>';
    }
    if (bd&&bd.show&&bd.text) {
        h+='<span style="margin-top:8px;display:inline-block;padding:3px 11px;border-radius:100px;font-size:9px;font-weight:600;color:'+(bd.color||'#fff')+';background:'+(bd.bg||'rgba(255,255,255,0.2)')+';">'+e(bd.text)+'</span>';
    }
    if (ct&&ct.show&&ct.text) {
        const cbg=ct.style==='primary'?'#A62C2C':(ct.style==='outline'?'transparent':'#fff');
        const cc=ct.style==='white'?'#A62C2C':'#fff';
        const cbo=ct.style==='outline'?'2px solid rgba(255,255,255,0.7)':'none';
        h+='<button style="margin-top:18px;padding:8px 22px;border-radius:100px;border:'+cbo+';background:'+cbg+';color:'+cc+';font-size:11px;font-weight:700;cursor:default;">'+e(ct.text)+'</button>';
    }
    if (state.global.progress_dots && state.screens.length>1) {
        h+='<div style="position:absolute;bottom:14px;left:50%;transform:translateX(-50%);display:flex;gap:4px;">';
        state.screens.forEach(function(_,di){
            const a=di===state.selectedIdx;
            h+='<span style="display:inline-block;width:'+(a?'16px':'5px')+';height:5px;border-radius:3px;background:rgba(255,255,255,'+(a?'.9':'.3')+');"></span>';
        });
        h+='</div>';
    }
    $preview.innerHTML = h;
}

function e(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

/* ── Device switching ──────────────────────────────────────────────── */
document.querySelectorAll('.sb-dev-btn').forEach(function(btn){
    btn.addEventListener('click', function(){
        document.querySelectorAll('.sb-dev-btn').forEach(b=>b.classList.remove('active'));
        btn.classList.add('active');
        const dev = btn.dataset.dev;
        $frame.className = 'sb-device-frame sb-device-' + dev;
        if ($island) $island.style.display = dev==='iphone' ? '' : 'none';
        if ($home)   $home.style.display   = dev==='tablet' ? 'none' : '';
        if (dev==='tablet') { $frame.style.width='280px'; $frame.style.height='380px'; }
        else { $frame.style.width=''; $frame.style.height=''; }
    });
});

/* ── Template picker ───────────────────────────────────────────────── */
document.querySelectorAll('.sb-tpl-card').forEach(function(card){
    card.addEventListener('click', function(){
        const key = card.dataset.template;
        fetch(TPL_URL, {
            method:'POST',
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
            body:JSON.stringify({template:key}),
        })
        .then(r=>r.json())
        .then(function(data){
            if (!data.success) return;
            state.configId = data.id;
            state.screens  = (data.config.screens||[]).map(s=>Object.assign(makeScreen(),s));
            Object.assign(state.global, data.config.global||{});
            $cfgName.value = card.querySelector('.sb-tpl-name').textContent + ' — ' + new Date().toLocaleDateString('en-ZA');
            state.name = $cfgName.value;
            syncGlobals();
            renderList();
            selectScreen(0);
            updateActivateBtn();
            showStatus('Template loaded');
        })
        .catch(console.error);
    });
});

/* ── Config list ───────────────────────────────────────────────────── */
document.querySelectorAll('.sb-config-item').forEach(function(item){
    item.addEventListener('click', function(){
        const id = +item.dataset.cfgId;
        fetch('/admin/splash/'+id+'/load', {headers:{'X-CSRF-TOKEN':CSRF}})
        .catch(function(){
            // Fallback: reload page with the config ID
            window.location.href = '/admin/pwa?splash_id=' + id + '#tab-splash';
        });
    });
});

/* ── Background image upload ───────────────────────────────────────── */
function showBgError(msg) {
    const el = document.getElementById('sbBgImagePreview');
    if (!el) return;
    el.style.display = '';
    el.style.color = 'var(--sa-danger, #dc3545)';
    el.textContent = msg || '';
}
const $bgInput = document.getElementById('sbBgImageInput');
if ($bgInput) {
    $bgInput.addEventListener('change', function(){
        const file = this.files[0];
        if (!file) return;
        const targetIdx = state.selectedIdx;
        const preview = document.getElementById('sbBgImagePreview');
        if (preview) { preview.style.display=''; preview.style.color='var(--sa-text-muted)'; preview.textContent='Uploading…'; }
        const fd = new FormData();
        fd.append('asset', file);
        fd.append('_token', CSRF);
        fetch(UPLOAD_URL, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: fd,
        })
        .then(function(r){ return r.json().then(function(d){ return {ok:r.ok, status:r.status, data:d}; }); })
        .then(function(res){
            if (!res.ok || !res.data.success) {
                showBgError(res.data?.error || ('Upload failed (' + res.status + ')'));
                return;
            }
            const sc = state.screens[targetIdx];
            if (!sc) return;
            sc.bg_image = res.data.url;
            if (preview) { preview.style.color='var(--sa-text-muted)'; preview.textContent=res.data.name; }
            if (state.selectedIdx === targetIdx) renderPreview(sc);
        })
        .catch(function(err){
            showBgError('Network error — please try again.');
            console.error(err);
        });
    });
}

/* ── Logo image upload ─────────────────────────────────────────────── */
function updateLogoPreviewUI(src, filename) {
    const img      = document.getElementById('sbLogoPreviewImg');
    const nameEl   = document.getElementById('sbLogoFileName');
    const clearBtn = document.getElementById('sbLogoClearBtn');
    if (img)      img.src     = src || '/icons/icon-192.png';
    if (nameEl)   nameEl.textContent = filename || 'App icon (default)';
    if (clearBtn) clearBtn.style.display = src ? '' : 'none';
}

const $logoInput = document.getElementById('sbLogoInput');
if ($logoInput) {
    $logoInput.addEventListener('change', function(){
        const file = this.files[0];
        if (!file) return;

        // Lock the target screen index at upload time to avoid race conditions
        const targetIdx = state.selectedIdx;

        // Validate client-side before uploading
        const allowed = ['image/png','image/jpeg','image/webp','image/gif','image/svg+xml'];
        if (!allowed.includes(file.type)) {
            showLogoError('Unsupported file type. Use PNG, JPG, WebP, GIF or SVG.');
            this.value = '';
            return;
        }
        if (file.size > 8 * 1024 * 1024) {
            showLogoError('File too large. Maximum size is 8 MB.');
            this.value = '';
            return;
        }

        // Instant local preview
        const localUrl = URL.createObjectURL(file);
        updateLogoPreviewUI(localUrl, file.name);
        showLogoError('');

        const progress = document.getElementById('sbLogoUploadProgress');
        if (progress) { progress.style.display = ''; progress.innerHTML = '<i class="bi bi-hourglass-split"></i> Uploading…'; }

        const fd = new FormData();
        fd.append('asset', file);
        fd.append('_token', CSRF);

        fetch(UPLOAD_URL, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: fd,
        })
        .then(function(r) {
            // Always parse JSON — the Accept header guarantees it from Laravel
            return r.json().then(function(data) {
                return { ok: r.ok, status: r.status, data: data };
            });
        })
        .then(function(res) {
            if (progress) progress.style.display = 'none';
            URL.revokeObjectURL(localUrl);

            if (!res.ok || !res.data.success) {
                const msg = res.data.error || ('Upload failed (' + res.status + ')');
                showLogoError(msg);
                updateLogoPreviewUI(null, null);
                return;
            }

            // Save URL to the screen that was selected when upload began
            const sc = state.screens[targetIdx];
            if (!sc) return;
            if (!sc.logo) sc.logo = {};
            sc.logo.src = res.data.url;

            // If user is still on the same screen, update the UI
            if (state.selectedIdx === targetIdx) {
                updateLogoPreviewUI(res.data.url, res.data.name);
                renderPreview(sc);
            }
        })
        .catch(function(err) {
            if (progress) progress.style.display = 'none';
            URL.revokeObjectURL(localUrl);
            updateLogoPreviewUI(null, null);
            showLogoError('Upload failed. Check your connection and try again.');
            console.error('Logo upload error:', err);
        });
    });
}

function showLogoError(msg) {
    var el = document.getElementById('sbLogoError');
    if (!el) {
        el = document.createElement('div');
        el.id = 'sbLogoError';
        el.style.cssText = 'font-size:0.7rem;color:var(--sa-danger);margin-top:0.375rem;';
        var wrap = document.getElementById('sbLogoUploadProgress');
        if (wrap) wrap.parentNode.insertBefore(el, wrap.nextSibling);
    }
    el.textContent = msg;
    el.style.display = msg ? '' : 'none';
}

const $logoClearBtn = document.getElementById('sbLogoClearBtn');
if ($logoClearBtn) {
    $logoClearBtn.addEventListener('click', function(){
        const sc = state.screens[state.selectedIdx];
        if (!sc.logo) sc.logo = {};
        sc.logo.src = null;
        updateLogoPreviewUI(null, null);
        // Reset the file input so the same file can be re-uploaded if needed
        const inp = document.getElementById('sbLogoInput');
        if (inp) inp.value = '';
        renderPreview(sc);
    });
}

/* ── Buttons ───────────────────────────────────────────────────────── */
document.getElementById('sbBtnAddScreen').addEventListener('click', function(){
    state.screens.push(makeScreen());
    selectScreen(state.screens.length-1);
});

document.getElementById('sbBtnNew').addEventListener('click', function(){
    const n = prompt('Config name:', 'My Splash');
    if (!n) return;
    state.configId=null; state.name=n; $cfgName.value=n;
    state.screens=[makeScreen()];
    selectScreen(0);
    updateActivateBtn();
});

document.getElementById('sbBtnSave').addEventListener('click', saveConfig);

const deactivateBtn = document.getElementById('sbBtnDeactivate');
if (deactivateBtn) {
    deactivateBtn.addEventListener('click', function(){
        if (!confirm('Deactivate the current splash screen?')) return;
        fetch(DEACTIVATE_URL, {method:'POST', headers:{'X-CSRF-TOKEN':CSRF}})
        .then(()=>window.location.reload());
    });
}

if ($actBtn) {
    $actBtn.addEventListener('click', function(){
        if (!state.configId) { alert('Save this config first.'); return; }
        fetch(ACTIVATE_URL(state.configId), {method:'POST', headers:{'X-CSRF-TOKEN':CSRF}})
        .then(()=>window.location.reload());
    });
}

/* ── Save ──────────────────────────────────────────────────────────── */
function saveConfig() {
    const name = $cfgName.value.trim() || 'My Splash';
    const cfg = {
        screens: state.screens,
        global: {
            show_only_on_pwa:           document.getElementById('sbGOnlyPwa').checked,
            show_only_once_per_session: document.getElementById('sbGOnce').checked,
            progress_dots:              document.getElementById('sbGDots').checked,
            show_skip:                  document.getElementById('sbGSkip').checked,
            safe_area: true, font:'Inter',
        },
    };
    const url    = state.configId ? UPDATE_URL(state.configId) : STORE_URL;
    const method = state.configId ? 'PUT' : 'POST';
    document.getElementById('sbBtnSave').disabled = true;
    fetch(url, {
        method:method,
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body:JSON.stringify({name:name, config:cfg}),
    })
    .then(r=>r.json())
    .then(function(data){
        document.getElementById('sbBtnSave').disabled = false;
        if (!data.success) { alert('Save failed.'); return; }
        if (!state.configId && data.id) state.configId = data.id;
        state.name = name;
        updateActivateBtn();
        showStatus('Saved ' + new Date().toLocaleTimeString('en-ZA',{hour:'2-digit',minute:'2-digit'}));
    })
    .catch(function(){ document.getElementById('sbBtnSave').disabled=false; });
}

function updateActivateBtn() {
    if (!$actBtn) return;
    $actBtn.style.display = (state.configId && !state.isActive) ? '' : 'none';
}

function showStatus(msg) {
    if (!$status) return;
    $status.textContent = msg;
    $status.style.display = '';
    clearTimeout($status._t);
    $status._t = setTimeout(()=>{ $status.style.display='none'; }, 3000);
}

/* ── Global toggles → preview ──────────────────────────────────────── */
function syncGlobals() {
    document.getElementById('sbGOnlyPwa').checked = !!state.global.show_only_on_pwa;
    document.getElementById('sbGOnce').checked    = state.global.show_only_once_per_session!==false;
    document.getElementById('sbGDots').checked    = !!state.global.progress_dots;
    document.getElementById('sbGSkip').checked    = !!state.global.show_skip;
}
['sbGDots','sbGSkip'].forEach(function(id){
    document.getElementById(id).addEventListener('change', function(){
        state.global.progress_dots = document.getElementById('sbGDots').checked;
        state.global.show_skip     = document.getElementById('sbGSkip').checked;
        renderPreview(state.screens[state.selectedIdx]);
    });
});

})();
</script>

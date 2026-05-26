/**
 * SouthApp Splash Runtime v2
 * Enterprise PWA startup splash & onboarding renderer.
 * Reads window.SA_SPLASH_CONFIG injected by the backend.
 */
(function (global) {
    'use strict';

    var config = global.SA_SPLASH_CONFIG;
    if (!config || !config.screens || config.screens.length === 0) return;

    var g = config.global || {};
    var screens = config.screens;

    // ── Visibility checks ────────────────────────────────────────────────────
    var isPWA = global.matchMedia('(display-mode: standalone)').matches
             || global.navigator.standalone === true;

    if (g.show_only_on_pwa && !isPWA) return;

    // ── Launch detection ─────────────────────────────────────────────────────
    // The splash must only appear when the app is freshly launched — never on
    // internal page-to-page navigation, reload, or back/forward traversal.

    // 1. Guard: already shown this browser session (same-tab navigations).
    var SESSION_KEY = 'sa_splash_v' + (config.version || '1');
    if (sessionStorage.getItem(SESSION_KEY)) return;

    // 2. Detect the navigation type via the Performance Navigation Timing API.
    var navType = 'navigate';
    try {
        var navEntry = global.performance && global.performance.getEntriesByType('navigation')[0];
        if (navEntry && navEntry.type) { navType = navEntry.type; }
    } catch (e) {}
    // Legacy fallback (IE / older Safari)
    if (navType === 'navigate' && global.performance && global.performance.navigation) {
        var legacyType = global.performance.navigation.type;
        if (legacyType === 1) { navType = 'reload'; }
        else if (legacyType === 2) { navType = 'back_forward'; }
    }

    // Never show on reload or history traversal.
    if (navType === 'reload' || navType === 'back_forward') return;

    // 3. Detect same-origin internal navigation (MPA page-to-page click).
    //    A same-origin referrer means the user was already inside the app.
    try {
        if (document.referrer && new URL(document.referrer).origin === global.location.origin) return;
    } catch (e) {}

    // Passed all checks — this is a genuine app launch. Mark session so
    // subsequent navigations within the same tab skip the splash.
    sessionStorage.setItem(SESSION_KEY, '1');

    // ── Kick off on DOM ready ─────────────────────────────────────────────────
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // ── Core ──────────────────────────────────────────────────────────────────
    var overlay, currentIdx = 0, skipRequested = false;

    function init() {
        injectStyles();
        overlay = makeOverlay();
        document.body.appendChild(overlay);
        document.body.style.overflow = 'hidden';
        showScreen(0);
    }

    function showScreen(idx) {
        if (skipRequested || idx >= screens.length) { dismiss(); return; }
        currentIdx = idx;

        var screen = screens[idx];
        var el     = buildScreen(screen, idx, screens.length);

        // Clear previous screen
        overlay.innerHTML = '';
        overlay.appendChild(el);

        // Animate in
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                el.classList.add('sa-splash-screen--in');
            });
        });

        // Auto-advance
        var dur = screen.duration || 2800;
        overlay._timer = setTimeout(function () {
            el.classList.add('sa-splash-screen--out');
            setTimeout(function () { showScreen(idx + 1); }, 400);
        }, dur);
    }

    function dismiss() {
        if (!overlay) return;
        overlay.style.opacity = '0';
        overlay.style.transform = 'scale(1.04)';
        setTimeout(function () {
            overlay.remove();
            document.body.style.overflow = '';
        }, 500);
    }

    // ── Screen builder ────────────────────────────────────────────────────────
    function buildScreen(screen, idx, total) {
        var el = el = document.createElement('div');
        el.className = 'sa-splash-screen';
        el.style.cssText = buildBgStyle(screen);

        var inner = document.createElement('div');
        inner.className = 'sa-splash-inner';

        // Logo
        if (screen.logo && screen.logo.show) inner.appendChild(buildLogo(screen.logo));

        // Headline
        var hl = screen.headline;
        if (hl && hl.show && hl.text) {
            var h = document.createElement('h1');
            h.className = 'sa-splash-headline sa-splash-anim-' + (hl.animation || 'fadeInUp');
            h.textContent = hl.text;
            h.style.cssText = [
                'color:' + (hl.color || '#fff'),
                'font-size:' + (hl.size || 32) + 'px',
                'font-weight:' + (hl.weight || '800'),
                'margin:16px 0 0',
                'line-height:1.2',
                'letter-spacing:-0.5px',
            ].join(';');
            inner.appendChild(h);
        }

        // Subheadline
        var sl = screen.subheadline;
        if (sl && sl.show && sl.text) {
            var s = document.createElement('p');
            s.className = 'sa-splash-sub sa-splash-anim-' + (sl.animation || 'fadeInUp');
            s.textContent = sl.text;
            s.style.cssText = [
                'color:' + (sl.color || 'rgba(255,255,255,0.75)'),
                'font-size:' + (sl.size || 16) + 'px',
                'font-weight:' + (sl.weight || '400'),
                'margin:10px 0 0',
                'line-height:1.55',
            ].join(';');
            inner.appendChild(s);
        }

        // Badge
        var bd = screen.badge;
        if (bd && bd.show && bd.text) {
            var b = document.createElement('span');
            b.className = 'sa-splash-badge sa-splash-anim-fadeIn';
            b.textContent = bd.text;
            b.style.cssText = 'color:' + (bd.color || '#fff') + ';background:' + (bd.bg || 'rgba(255,255,255,0.15)');
            inner.appendChild(b);
        }

        // CTA
        var ct = screen.cta;
        if (ct && ct.show && ct.text) {
            var btn = document.createElement('button');
            btn.className = 'sa-splash-cta sa-splash-cta--' + (ct.style || 'white') + ' sa-splash-anim-' + (ct.animation || 'fadeInUp');
            btn.textContent = ct.text;
            btn.onclick = dismiss;
            inner.appendChild(btn);
        }

        el.appendChild(inner);

        // Progress dots
        if (g.progress_dots && total > 1) el.appendChild(buildDots(total, idx, el));

        // Skip button
        if (g.show_skip && idx < total - 1) {
            var skip = document.createElement('button');
            skip.className = 'sa-splash-skip';
            skip.textContent = 'Skip';
            skip.onclick = function () { skipRequested = true; clearTimeout(overlay._timer); dismiss(); };
            el.appendChild(skip);
        }

        return el;
    }

    function buildLogo(logo) {
        var wrap = document.createElement('div');
        wrap.className = 'sa-splash-logo sa-splash-anim-' + (logo.animation || 'zoomIn');

        var size   = (logo.size || 80) + 'px';
        var radius = (logo.radius || 20) + 'px';

        var src = logo.src || (global.SA_APP_ICON || '/icons/icon-192.png');

        var img = document.createElement('img');
        img.src = src;
        img.width = logo.size || 80;
        img.height = logo.size || 80;
        img.alt = 'Logo';
        img.style.cssText = 'width:' + size + ';height:' + size + ';border-radius:' + radius + ';object-fit:cover;box-shadow:0 8px 32px rgba(0,0,0,0.20);';
        img.onerror = function () { this.style.display = 'none'; };

        wrap.appendChild(img);
        return wrap;
    }

    function buildDots(total, active, screenEl) {
        var wrap = document.createElement('div');
        wrap.className = 'sa-splash-dots';
        for (var i = 0; i < total; i++) {
            var dot = document.createElement('span');
            dot.className = 'sa-splash-dot' + (i === active ? ' active' : '');
            (function (dotIdx) {
                dot.onclick = function () {
                    clearTimeout(overlay._timer);
                    screenEl.classList.add('sa-splash-screen--out');
                    setTimeout(function () { showScreen(dotIdx); }, 300);
                };
            })(i);
            wrap.appendChild(dot);
        }
        return wrap;
    }

    // ── Overlay ───────────────────────────────────────────────────────────────
    function makeOverlay() {
        var el = document.createElement('div');
        el.id = 'sa-splash-overlay';
        el.style.cssText = [
            'position:fixed', 'inset:0', 'z-index:9999',
            'overflow:hidden',
            'font-family:' + (g.font || 'Inter') + ',-apple-system,BlinkMacSystemFont,sans-serif',
            'transition:opacity 0.5s ease,transform 0.5s ease',
            'will-change:opacity,transform',
        ].join(';');
        return el;
    }

    // ── Background style builder ──────────────────────────────────────────────
    function buildBgStyle(screen) {
        var parts = ['width:100%', 'height:100%', 'display:flex', 'flex-direction:column',
                     'align-items:center', 'justify-content:center', 'overflow:hidden',
                     'position:relative', 'transition:opacity 0.4s ease,transform 0.4s ease'];

        if (screen.bg_type === 'solid') {
            parts.push('background:' + (screen.bg_color || '#A62C2C'));
        } else if (screen.bg_type === 'image' && screen.bg_image) {
            parts.push('background:url(' + screen.bg_image + ') center/cover no-repeat');
        } else {
            // Gradient (default)
            var from  = screen.bg_gradient_from || '#A62C2C';
            var to    = screen.bg_gradient_to   || '#1F1F1F';
            var angle = screen.bg_gradient_angle || 135;
            parts.push('background:linear-gradient(' + angle + 'deg,' + from + ',' + to + ')');
        }

        return parts.join(';');
    }

    // ── Inline styles ─────────────────────────────────────────────────────────
    function injectStyles() {
        if (document.getElementById('sa-splash-styles')) return;
        var css = [
            '#sa-splash-overlay { font-family:inherit; }',
            '.sa-splash-screen { width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; opacity:0; transform:scale(0.97); }',
            '.sa-splash-screen--in { opacity:1!important; transform:none!important; transition:opacity 0.55s ease,transform 0.55s cubic-bezier(0.34,1.56,0.64,1); }',
            '.sa-splash-screen--out { opacity:0!important; transform:scale(1.04)!important; transition:opacity 0.35s ease,transform 0.35s ease; }',
            '.sa-splash-inner { display:flex; flex-direction:column; align-items:center; text-align:center; padding:env(safe-area-inset-top,24px) 32px env(safe-area-inset-bottom,48px); max-width:400px; width:100%; }',
            '.sa-splash-logo { margin-bottom:8px; }',
            '.sa-splash-headline { font-family:inherit; margin-top:16px!important; }',
            '.sa-splash-sub { font-family:inherit; max-width:280px; }',
            '.sa-splash-badge { display:inline-block; padding:5px 14px; border-radius:100px; font-size:12px; font-weight:600; letter-spacing:0.04em; margin-top:16px; }',
            '.sa-splash-cta { margin-top:32px; padding:13px 40px; border-radius:100px; border:none; font-size:15px; font-weight:700; cursor:pointer; transition:transform 0.18s,opacity 0.18s; font-family:inherit; }',
            '.sa-splash-cta:active { transform:scale(0.96); opacity:0.85; }',
            '.sa-splash-cta--white { background:#fff; color:#A62C2C; }',
            '.sa-splash-cta--primary { background:#A62C2C; color:#fff; }',
            '.sa-splash-cta--outline { background:transparent; color:#fff; border:2px solid rgba(255,255,255,0.7); }',
            '.sa-splash-dots { position:absolute; bottom:calc(env(safe-area-inset-bottom,0px) + 32px); left:50%; transform:translateX(-50%); display:flex; gap:7px; }',
            '.sa-splash-dot { width:8px; height:8px; border-radius:50%; background:rgba(255,255,255,0.35); cursor:pointer; transition:all 0.25s; }',
            '.sa-splash-dot.active { width:22px; border-radius:4px; background:rgba(255,255,255,0.95); }',
            '.sa-splash-skip { position:absolute; top:calc(env(safe-area-inset-top,0px) + 20px); right:20px; background:rgba(255,255,255,0.18); border:none; color:#fff; padding:7px 18px; border-radius:100px; font-size:13px; font-weight:600; cursor:pointer; font-family:inherit; }',
            // Entrance animations
            '@keyframes sa-fadeInUp { from { opacity:0; transform:translateY(22px); } to { opacity:1; transform:none; } }',
            '@keyframes sa-zoomIn { from { opacity:0; transform:scale(0.82); } to { opacity:1; transform:none; } }',
            '@keyframes sa-fadeIn { from { opacity:0; } to { opacity:1; } }',
            '@keyframes sa-slideInLeft { from { opacity:0; transform:translateX(-28px); } to { opacity:1; transform:none; } }',
            '.sa-splash-screen--in .sa-splash-anim-fadeInUp { animation:sa-fadeInUp 0.65s cubic-bezier(0.22,1,0.36,1) both; animation-delay:0.22s; }',
            '.sa-splash-screen--in .sa-splash-logo.sa-splash-anim-zoomIn { animation:sa-zoomIn 0.55s cubic-bezier(0.34,1.56,0.64,1) both; }',
            '.sa-splash-screen--in .sa-splash-anim-fadeIn { animation:sa-fadeIn 0.5s ease both; animation-delay:0.15s; }',
            '.sa-splash-screen--in .sa-splash-anim-slideInLeft { animation:sa-slideInLeft 0.6s cubic-bezier(0.22,1,0.36,1) both; animation-delay:0.2s; }',
            '.sa-splash-screen--in .sa-splash-sub.sa-splash-anim-fadeInUp { animation-delay:0.38s; }',
            '.sa-splash-screen--in .sa-splash-cta.sa-splash-anim-fadeInUp { animation-delay:0.52s; }',
        ].join('\n');

        var style = document.createElement('style');
        style.id  = 'sa-splash-styles';
        style.textContent = css;
        document.head.appendChild(style);
    }

})(window);

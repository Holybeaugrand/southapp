/**
 * SouthApp PWA Install Prompt Engine v3
 * Handles beforeinstallprompt, iOS fallback, localStorage tracking,
 * configurable delay, cooldown, and premium banner rendering.
 *
 * Configuration is injected via window.SA_INSTALL_CONFIG from the backend.
 * Exposes window.SAInstall for programmatic use (homepage button, etc.).
 */
(function (global) {
    'use strict';

    // ── Platform detection (must come before any early returns) ───────────────
    var isIOS        = /ipad|iphone|ipod/i.test(navigator.userAgent) && !global.MSStream;
    var isIOSSafari  = isIOS && /safari/i.test(navigator.userAgent) && !/crios|fxios/i.test(navigator.userAgent);
    var isAndroid    = /android/i.test(navigator.userAgent);
    var isStandalone = global.matchMedia('(display-mode: standalone)').matches
                       || navigator.standalone === true;

    // ── Always export a global API stub so external code can always call it ───
    // Functions are replaced with live implementations below if install is viable.
    global.SAInstall = {
        trigger:      function () {},
        canInstall:   function () { return false; },
        isIOS:        isIOS,
        isIOSSafari:  isIOSSafari,
        isAndroid:    isAndroid,
        hasPrompt:    function () { return false; },
        isInstalled:  function () { return isStandalone; },
    };

    // ── Storage keys ──────────────────────────────────────────────────────────
    var K = {
        lastShown:  'sa_ip_last',
        shown:      'sa_ip_shown',
        installed:  'sa_ip_installed',
        dismissed:  'sa_ip_dismissed',
    };

    // ── Guard: already in standalone / installed ───────────────────────────────
    if (isStandalone) {
        localStorage.setItem(K.installed, '1');
        global.SAInstall.isInstalled = function () { return true; };
        return;
    }
    if (localStorage.getItem(K.installed)) {
        global.SAInstall.isInstalled = function () { return true; };
        return;
    }

    var cfg = global.SA_INSTALL_CONFIG;
    if (!cfg || !cfg.enabled) return;

    // ── State ─────────────────────────────────────────────────────────────────
    var deferredPrompt = null;
    var bannerEl       = null;
    var triggerTimer   = null;
    var swReady        = false;
    var showBanner     = cfg.show_banner !== false;   // honour admin toggle

    // ── Update the global API with live implementations ───────────────────────
    global.SAInstall.canInstall = function () {
        return !isStandalone && !localStorage.getItem(K.installed);
    };
    global.SAInstall.hasPrompt  = function () { return !!deferredPrompt; };
    global.SAInstall.isInstalled = function () {
        return isStandalone || !!localStorage.getItem(K.installed);
    };
    global.SAInstall.trigger = function () { triggerInstall(); };
    global.SAInstall.showBannerNow = function () { displayBanner(); };

    // ── Eligibility check ─────────────────────────────────────────────────────
    function canShow() {
        // Respect permanent dismissal
        if (localStorage.getItem(K.dismissed)) return false;

        // Check max shows
        var maxShows = parseInt(cfg.max_shows) || 0;
        if (maxShows > 0) {
            var shown = parseInt(localStorage.getItem(K.shown) || '0');
            if (shown >= maxShows) return false;
        }

        // Check cooldown
        var cooldownDays = parseInt(cfg.cooldown_days) || 0;
        if (cooldownDays > 0) {
            var lastShown = parseInt(localStorage.getItem(K.lastShown) || '0');
            if (lastShown && (Date.now() - lastShown) < cooldownDays * 86400000) return false;
        }

        // Check page filter
        if (cfg.pages && cfg.pages.length > 0) {
            var path   = global.location.pathname.replace(/^\//, '').split('/')[0] || 'home';
            var onPage = cfg.pages.some(function (p) {
                return p === path || (p === 'home' && path === '');
            });
            if (!onPage) return false;
        }

        return true;
    }

    // ── Schedule ──────────────────────────────────────────────────────────────
    function schedule() {
        if (!showBanner) return;      // banner disabled by admin
        if (!canShow()) return;
        clearTimeout(triggerTimer);
        triggerTimer = setTimeout(displayBanner, cfg.delay_ms || 5000);
    }

    // ── beforeinstallprompt (Android/Desktop Chrome/Edge) ─────────────────────
    // Pick up the event if it was buffered by the inline script before this
    // deferred script had a chance to register its own listener.
    if (global._sa_bip) {
        deferredPrompt = global._sa_bip;
        global._sa_bip = null;
        global.SAInstall.hasPrompt = function () { return !!deferredPrompt; };
        global.dispatchEvent(new CustomEvent('sa:promptready'));
        schedule();
    }

    global.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredPrompt = e;
        global.SAInstall.hasPrompt = function () { return true; };
        // Notify any listeners that a prompt is now available
        global.dispatchEvent(new CustomEvent('sa:promptready'));
        schedule();
    });

    // ── iOS Safari: schedule manually (no beforeinstallprompt) ───────────────
    if (isIOSSafari) {
        // Defer until SW is ready for a more reliable trigger
        if (navigator.serviceWorker) {
            navigator.serviceWorker.ready.then(function () {
                swReady = true;
                schedule();
            }).catch(function () { schedule(); });
        } else {
            schedule();
        }
    }

    // ── Service worker ready hook (non-iOS) ───────────────────────────────────
    if (!isIOSSafari && navigator.serviceWorker) {
        navigator.serviceWorker.ready.then(function () { swReady = true; });
    }

    // ── App installed ─────────────────────────────────────────────────────────
    global.addEventListener('appinstalled', function () {
        localStorage.setItem(K.installed, '1');
        global.SAInstall.isInstalled = function () { return true; };
        global.SAInstall.canInstall  = function () { return false; };
        clearTimeout(triggerTimer);
        hideBanner();
        global.dispatchEvent(new CustomEvent('sa:installed'));
    });

    // ── Page visibility: pause/resume timer ───────────────────────────────────
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            clearTimeout(triggerTimer);
        } else if (canShow() && (deferredPrompt || isIOSSafari)) {
            schedule();
        }
    });

    // ── Show banner ───────────────────────────────────────────────────────────
    function displayBanner() {
        if (bannerEl) return;
        if (!showBanner) return;
        if (!canShow()) return;

        // Record impression
        var n = parseInt(localStorage.getItem(K.shown) || '0') + 1;
        localStorage.setItem(K.shown,    String(n));
        localStorage.setItem(K.lastShown, String(Date.now()));

        bannerEl = buildBanner();
        document.body.appendChild(bannerEl);

        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                bannerEl && bannerEl.classList.add('sa-ip--visible');
            });
        });
    }

    // ── Hide / dismiss ────────────────────────────────────────────────────────
    function hideBanner(permanent) {
        if (!bannerEl) return;
        if (permanent) localStorage.setItem(K.dismissed, '1');
        bannerEl.classList.remove('sa-ip--visible');
        bannerEl.classList.add('sa-ip--hiding');
        var el = bannerEl;
        setTimeout(function () { el && el.remove(); }, 450);
        bannerEl = null;
    }

    // ── Trigger native prompt ─────────────────────────────────────────────────
    function triggerInstall() {
        if (deferredPrompt) {
            hideBanner();
            deferredPrompt.prompt();
            deferredPrompt.userChoice.then(function (res) {
                if (res.outcome === 'accepted') {
                    localStorage.setItem(K.installed, '1');
                }
                deferredPrompt = null;
            });
        } else if (isIOSSafari) {
            showIOSHint();
        }
    }

    // ── Build banner DOM ──────────────────────────────────────────────────────
    function buildBanner() {
        var layout = cfg.layout || 'bottom-sheet';
        var logo   = cfg.logo   || '/icons/icon-192.png';
        var title  = cfg.title  || cfg.app_name || 'SouthApp';
        var sub    = cfg.subtitle || 'Install for the best experience.';
        var cta    = cfg.cta     || 'Install';
        var dim    = cfg.dismiss || 'Not Now';

        var el = document.createElement('div');
        el.className = 'sa-ip sa-ip--' + layout;
        el.setAttribute('role', 'dialog');
        el.setAttribute('aria-label', 'Install app');

        if (layout === 'floating-card') {
            el.innerHTML = buildFloatingCard(logo, title, sub, cta, dim);
        } else {
            el.innerHTML = buildBottomSheet(logo, title, sub, cta, dim);
        }

        // Event wiring — no inline JS, using delegated listeners
        el.addEventListener('click', function (e) {
            var t = e.target.closest('[data-ip-action]');
            if (!t) return;
            var action = t.dataset.ipAction;
            if (action === 'install')  triggerInstall();
            if (action === 'dismiss')  hideBanner(false);
            if (action === 'ios-hint') showIOSHint();
            if (action === 'dismiss-perm') hideBanner(true);
        });

        // Swipe-down dismiss (touch devices)
        addSwipeDismiss(el);

        return el;
    }

    function buildBottomSheet(logo, title, sub, cta, dim) {
        return [
            '<div class="sa-ip-handle" aria-hidden="true"></div>',
            '<div class="sa-ip-inner">',
            '  <img class="sa-ip-logo" src="' + esc(logo) + '" alt="" loading="lazy" onerror="this.style.display=\'none\'">',
            '  <div class="sa-ip-text">',
            '    <div class="sa-ip-title">' + esc(title) + '</div>',
            '    <div class="sa-ip-sub">' + esc(sub) + '</div>',
            '    <div class="sa-ip-meta">',
            '      <span><i class="bi bi-wifi-off"></i> Offline</span>',
            '      <span><i class="bi bi-lightning-charge"></i> Fast</span>',
            '      <span><i class="bi bi-shield-check"></i> Secure</span>',
            '    </div>',
            '  </div>',
            '  <div class="sa-ip-actions">',
            '    <button class="sa-ip-btn-cta" data-ip-action="install" aria-label="Install">' + esc(cta) + '</button>',
            '    <button class="sa-ip-btn-dim" data-ip-action="dismiss" aria-label="Dismiss">' + esc(dim) + '</button>',
            '  </div>',
            '</div>',
            isIOSSafari ? '<div class="sa-ip-ios-hint" id="sa-ip-ios-hint" style="display:none;">' +
                '<i class="bi bi-box-arrow-up"></i> Tap <strong>Share</strong>, then <strong>Add to Home Screen</strong>' +
            '</div>' : '',
        ].join('');
    }

    function buildFloatingCard(logo, title, sub, cta, dim) {
        return [
            '<div class="sa-ip-float-inner">',
            '  <img class="sa-ip-logo" src="' + esc(logo) + '" alt="" loading="lazy" onerror="this.style.display=\'none\'">',
            '  <div class="sa-ip-text">',
            '    <div class="sa-ip-title">' + esc(title) + '</div>',
            '    <div class="sa-ip-sub">' + esc(sub) + '</div>',
            '  </div>',
            '  <button class="sa-ip-btn-cta" data-ip-action="install">' + esc(cta) + '</button>',
            '  <button class="sa-ip-btn-x" data-ip-action="dismiss" aria-label="Close">',
            '    <svg width="14" height="14" viewBox="0 0 14 14" fill="currentColor">',
            '      <path d="M13 1L1 13M1 1l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
            '    </svg>',
            '  </button>',
            '</div>',
        ].join('');
    }

    // ── iOS hint inline ───────────────────────────────────────────────────────
    function showIOSHint() {
        var hint = document.getElementById('sa-ip-ios-hint');
        if (hint) {
            hint.style.display = '';
            hint.classList.add('sa-ip-ios-hint--visible');
        }
    }

    // ── Swipe-to-dismiss ──────────────────────────────────────────────────────
    function addSwipeDismiss(el) {
        var startY = 0, currentY = 0, dragging = false;

        el.addEventListener('touchstart', function (e) {
            startY    = e.touches[0].clientY;
            dragging  = true;
            el.style.transition = 'none';
        }, { passive: true });

        el.addEventListener('touchmove', function (e) {
            if (!dragging) return;
            currentY = e.touches[0].clientY;
            var dy = Math.max(0, currentY - startY);
            el.style.transform = 'translateY(' + dy + 'px)';
        }, { passive: true });

        el.addEventListener('touchend', function () {
            dragging = false;
            el.style.transition = '';
            el.style.transform  = '';
            var dy = currentY - startY;
            if (dy > 80) hideBanner(false);
        });
    }

    // ── Helpers ───────────────────────────────────────────────────────────────
    function esc(s) {
        return String(s || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

})(window);

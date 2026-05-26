/**
 * SouthApp PIN & Biometric Auth v1
 * Enterprise-grade app-lock for PWA / mobile.
 * Reads window.SA_PIN_CONFIG injected by the backend.
 */
(function (global) {
    'use strict';

    var cfg = global.SA_PIN_CONFIG;
    if (!cfg || !cfg.enabled) return;

    var SESSION_KEY    = 'sa_app_unlocked';
    var SESSION_TS_KEY = 'sa_unlock_ts';
    var LOCK_MINUTES   = cfg.lockAfterMinutes || 5;
    var VERIFY_URL     = cfg.verifyUrl;
    var WA_CHALLENGE   = cfg.webauthnChallengeUrl;
    var WA_AUTH        = cfg.webauthnAuthUrl;
    var CSRF           = cfg.csrfToken;

    var overlay = null;
    var enteredPin = '';
    var pinLength = cfg.pinLength || 6;
    var biometricAvailable = false;

    // ── Entry point ───────────────────────────────────────────────────────────
    function boot() {
        if (isUnlocked()) return;

        checkBiometricSupport().then(function (available) {
            biometricAvailable = available && cfg.webauthnEnabled;
            buildOverlay();
            document.body.appendChild(overlay);
            document.body.style.overflow = 'hidden';

            if (biometricAvailable) {
                // Auto-trigger biometric after 400ms
                setTimeout(triggerBiometric, 400);
            }
        });
    }

    function isUnlocked() {
        var unlocked = sessionStorage.getItem(SESSION_KEY);
        var ts       = parseInt(sessionStorage.getItem(SESSION_TS_KEY) || '0');
        if (!unlocked) return false;
        if (Date.now() - ts > LOCK_MINUTES * 60 * 1000) {
            sessionStorage.removeItem(SESSION_KEY);
            sessionStorage.removeItem(SESSION_TS_KEY);
            return false;
        }
        return true;
    }

    function markUnlocked() {
        sessionStorage.setItem(SESSION_KEY, '1');
        sessionStorage.setItem(SESSION_TS_KEY, Date.now().toString());
    }

    function dismiss() {
        if (!overlay) return;
        overlay.style.opacity = '0';
        overlay.style.transform = 'translateY(24px)';
        setTimeout(function () {
            overlay.remove();
            overlay = null;
            document.body.style.overflow = '';
        }, 380);
    }

    // ── Re-lock on visibility change ─────────────────────────────────────────
    var hiddenAt = null;
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            hiddenAt = Date.now();
        } else {
            var away = hiddenAt ? (Date.now() - hiddenAt) : 0;
            if (away > LOCK_MINUTES * 60 * 1000) {
                sessionStorage.removeItem(SESSION_KEY);
                sessionStorage.removeItem(SESSION_TS_KEY);
                if (!overlay) boot();
            }
            hiddenAt = null;
        }
    });

    // ── Biometric support detection ───────────────────────────────────────────
    function checkBiometricSupport() {
        if (!global.PublicKeyCredential) return Promise.resolve(false);
        return PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable()
            .then(function (v) { return v; })
            .catch(function () { return false; });
    }

    function triggerBiometric() {
        if (!WA_CHALLENGE || !WA_AUTH) return;

        fetch(WA_CHALLENGE, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        })
        .then(function (r) { return r.json(); })
        .then(function (options) {
            if (options.error) throw new Error(options.error);
            return assertCredential(options);
        })
        .then(function (assertion) {
            return fetch(WA_AUTH, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify(credentialToJSON(assertion)),
            });
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                markUnlocked();
                setFeedback('success', '');
                setTimeout(dismiss, 500);
            } else {
                setFeedback('error', 'Biometric not recognised. Use your PIN.');
            }
        })
        .catch(function () {
            // User cancelled or not available — just show PIN
        });
    }

    function assertCredential(options) {
        var publicKey = {
            challenge:          base64urlToBuffer(options.challenge),
            rpId:               options.rpId,
            allowCredentials:   (options.allowCredentials || []).map(function (c) {
                return { type: c.type, id: base64urlToBuffer(c.id), transports: c.transports || [] };
            }),
            userVerification:   options.userVerification || 'required',
            timeout:            options.timeout || 60000,
        };
        return navigator.credentials.get({ publicKey: publicKey });
    }

    // ── Overlay builder ───────────────────────────────────────────────────────
    function buildOverlay() {
        overlay = document.createElement('div');
        overlay.id = 'sa-pin-overlay';
        overlay.innerHTML = [
            '<div class="sa-pin-card">',
            '  <div class="sa-pin-brand">',
            '    <img src="' + (global.SA_APP_ICON || '/icons/icon-192.png') + '" class="sa-pin-logo" alt="" onerror="this.style.display=\'none\'">',
            '    <div class="sa-pin-brand-name">' + (cfg.appName || 'SouthApp') + '</div>',
            '  </div>',
            '  <div class="sa-pin-title">Enter PIN</div>',
            '  <div class="sa-pin-dots" id="saPinDots">' + buildDots() + '</div>',
            '  <div class="sa-pin-feedback" id="saPinFeedback"></div>',
            '  <div class="sa-pin-pad" id="saPinPad">' + buildPad() + '</div>',
            biometricAvailable ? '  <button class="sa-pin-biometric" id="saBiometricBtn" onclick="window.__saPinTriggerBio()"><i class="bi bi-fingerprint"></i><span>Use biometric</span></button>' : '',
            '</div>',
        ].join('');

        overlay.style.cssText = 'position:fixed;inset:0;z-index:10000;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);background:rgba(10,10,20,0.72);transition:opacity 0.38s ease,transform 0.38s ease;will-change:opacity,transform;font-family:Inter,-apple-system,BlinkMacSystemFont,sans-serif;';

        // Wire up keypad
        overlay.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-pin-key]');
            if (!btn) return;
            var key = btn.dataset.pinKey;
            if (key === 'del') { deleteLast(); }
            else if (key === 'bio') { triggerBiometric(); }
            else { appendDigit(key); }
        });

        global.__saPinTriggerBio = triggerBiometric;
    }

    function buildDots() {
        var html = '';
        for (var i = 0; i < pinLength; i++) {
            html += '<span class="sa-pin-dot" data-pin-dot="' + i + '"></span>';
        }
        return html;
    }

    function buildPad() {
        var keys = ['1','2','3','4','5','6','7','8','9',
                    biometricAvailable ? 'bio' : '', '0', 'del'];
        return keys.map(function (k) {
            if (k === '') return '<span class="sa-pin-key sa-pin-key--empty"></span>';
            if (k === 'del') return '<button class="sa-pin-key sa-pin-key--del" data-pin-key="del" aria-label="Delete"><svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M22 3H7c-.69 0-1.23.35-1.59.88L0 12l5.41 8.11c.36.53.9.89 1.59.89h15c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-3 12.59L17.59 17 14 13.41 10.41 17 9 15.59 12.59 12 9 8.41 10.41 7 14 10.59 17.59 7 19 8.41 15.41 12 19 15.59z"/></svg></button>';
            if (k === 'bio') return '<button class="sa-pin-key sa-pin-key--bio" data-pin-key="bio" aria-label="Biometric"><svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M17.81 4.47c-.08 0-.16-.02-.23-.06C15.66 3.42 14 3 12.01 3c-1.98 0-3.86.47-5.57 1.41-.24.13-.54.04-.68-.2-.13-.24-.04-.55.2-.68C7.82 2.52 9.86 2 12.01 2c2.13 0 3.99.47 6.03 1.52.25.13.34.43.21.67-.09.18-.26.28-.44.28zM3.5 9.72c-.1 0-.2-.03-.29-.09-.23-.16-.28-.47-.12-.7.99-1.4 2.25-2.5 3.75-3.27C9.98 4.04 14 4.03 17.15 6.07c1.5.77 2.76 1.86 3.75 3.25.16.22.11.54-.12.7-.23.16-.54.11-.7-.12-.9-1.26-2.04-2.25-3.39-2.94-2.87-1.83-6.61-1.82-9.48.01-1.35.69-2.48 1.68-3.4 2.94-.09.14-.24.21-.31.21zm6.25 12.07c-.13 0-.26-.05-.35-.15-.87-.87-1.34-1.43-2.01-2.64-.69-1.23-1.05-2.73-1.05-4.34 0-2.97 2.54-5.39 5.66-5.39s5.66 2.42 5.66 5.39c0 .28-.22.5-.5.5s-.5-.22-.5-.5c0-2.42-2.09-4.39-4.66-4.39-2.57 0-4.66 1.97-4.66 4.39 0 1.44.32 2.77.93 3.85.64 1.15 1.08 1.64 1.85 2.42.19.2.19.51 0 .71-.11.1-.24.15-.37.15zm7.17-1.85c-1.19 0-2.24-.3-3.1-.89-1.49-1.01-2.38-2.65-2.38-4.39 0-.28.22-.5.5-.5s.5.22.5.5c0 1.41.72 2.74 1.94 3.56.71.48 1.54.71 2.54.71.24 0 .64-.03 1.04-.1.27-.05.53.13.58.41.05.27-.13.53-.41.58-.57.11-1.07.12-1.21.12zM14.91 22c-.04 0-.09-.01-.13-.02-1.59-.44-2.63-1.03-3.72-2.1-1.4-1.39-2.17-3.24-2.17-5.22 0-1.62 1.38-2.94 3.08-2.94 1.7 0 3.08 1.32 3.08 2.94 0 1.07.93 1.94 2.08 1.94s2.08-.87 2.08-1.94c0-3.77-3.25-6.83-7.25-6.83-2.84 0-5.44 1.58-6.61 4.03-.39.81-.59 1.76-.59 2.8 0 .78.07 2.01.67 3.61.1.26-.03.55-.29.64-.26.1-.55-.04-.64-.29-.49-1.31-.73-2.61-.73-3.96 0-1.2.23-2.29.68-3.24 1.33-2.79 4.28-4.59 7.51-4.59 4.55 0 8.25 3.51 8.25 7.83 0 1.62-1.38 2.94-3.08 2.94s-3.08-1.32-3.08-2.94c0-1.07-.93-1.94-2.08-1.94s-2.08.87-2.08 1.94c0 1.71.66 3.31 1.87 4.51.95.94 1.86 1.46 3.27 1.85.27.07.42.35.35.61-.05.23-.26.39-.47.39z"/></svg></button>';
            return '<button class="sa-pin-key" data-pin-key="' + k + '">' + k + '</button>';
        }).join('');
    }

    // ── PIN logic ─────────────────────────────────────────────────────────────
    function appendDigit(digit) {
        if (enteredPin.length >= pinLength) return;
        enteredPin += digit;
        updateDots();
        if (enteredPin.length === pinLength) {
            setTimeout(submitPin, 180);
        }
    }

    function deleteLast() {
        if (!enteredPin.length) return;
        enteredPin = enteredPin.slice(0, -1);
        updateDots();
        setFeedback('', '');
    }

    function updateDots() {
        var dots = overlay.querySelectorAll('[data-pin-dot]');
        dots.forEach(function (dot, i) {
            dot.classList.toggle('filled', i < enteredPin.length);
        });
    }

    function submitPin() {
        setFeedback('loading', '');

        fetch(VERIFY_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ pin: enteredPin }),
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                markUnlocked();
                setFeedback('success', '');
                setTimeout(dismiss, 500);
            } else {
                shakeCard();
                enteredPin = '';
                updateDots();
                var msg = data.locked ? data.message : 'Incorrect PIN. Try again.';
                setFeedback('error', msg);
            }
        })
        .catch(function () {
            shakeCard();
            enteredPin = '';
            updateDots();
            setFeedback('error', 'Something went wrong. Try again.');
        });
    }

    function shakeCard() {
        var card = overlay.querySelector('.sa-pin-card');
        if (!card) return;
        card.classList.add('sa-pin-shake');
        setTimeout(function () { card.classList.remove('sa-pin-shake'); }, 650);
    }

    function setFeedback(type, msg) {
        var el = document.getElementById('saPinFeedback');
        if (!el) return;
        el.className = 'sa-pin-feedback' + (type ? ' sa-pin-fb--' + type : '');
        el.textContent = msg || '';
    }

    // ── WebAuthn helpers ──────────────────────────────────────────────────────
    function credentialToJSON(assertion) {
        return {
            id:   assertion.id,
            rawId: bufferToBase64url(assertion.rawId),
            type: assertion.type,
            response: {
                clientDataJSON:    bufferToBase64url(assertion.response.clientDataJSON),
                authenticatorData: bufferToBase64url(assertion.response.authenticatorData),
                signature:         bufferToBase64url(assertion.response.signature),
                userHandle:        assertion.response.userHandle ? bufferToBase64url(assertion.response.userHandle) : null,
            },
        };
    }

    function bufferToBase64url(buffer) {
        var bytes  = new Uint8Array(buffer);
        var binary = '';
        bytes.forEach(function (b) { binary += String.fromCharCode(b); });
        return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=/g, '');
    }

    function base64urlToBuffer(str) {
        var base64 = str.replace(/-/g, '+').replace(/_/g, '/');
        var padded = base64.padEnd(base64.length + (4 - base64.length % 4) % 4, '=');
        var binary = atob(padded);
        var bytes  = new Uint8Array(binary.length);
        for (var i = 0; i < binary.length; i++) bytes[i] = binary.charCodeAt(i);
        return bytes.buffer;
    }

    // ── Keyboard support ──────────────────────────────────────────────────────
    document.addEventListener('keydown', function (e) {
        if (!overlay) return;
        if (e.key >= '0' && e.key <= '9') appendDigit(e.key);
        else if (e.key === 'Backspace') deleteLast();
    });

    // ── Boot ──────────────────────────────────────────────────────────────────
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }

})(window);

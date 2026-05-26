(function () {
    'use strict';

    function clamp(value, min, max) {
        return Math.max(min, Math.min(max, value));
    }

    function formatSeconds(seconds) {
        const safe = Math.max(0, Math.floor(seconds));
        const minutes = Math.floor(safe / 60);
        const remaining = safe % 60;
        return minutes > 0 ? `${minutes}:${String(remaining).padStart(2, '0')}` : `${remaining}s`;
    }

    function setFeedback(container, message, tone) {
        if (!container) return;
        container.hidden = !message;
        container.classList.remove('is-success', 'is-warning', 'is-danger');
        if (tone) container.classList.add(`is-${tone}`);

        const title = container.querySelector('[data-otp-feedback-title]');
        const text  = container.querySelector('[data-otp-feedback-text]');
        const icon  = container.querySelector('[data-otp-feedback-icon]');

        if (icon) {
            icon.className = `bi ${
                tone === 'success'  ? 'bi-check-circle-fill' :
                tone === 'warning'  ? 'bi-exclamation-triangle-fill' :
                'bi-exclamation-circle-fill'
            }`;
        }
        if (title) {
            title.textContent =
                tone === 'success' ? 'Code sent' :
                tone === 'warning' ? 'Attention needed' :
                'Verification failed';
        }
        if (text) text.textContent = message || '';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const page = document.querySelector('[data-otp-page]');
        if (!page) return;

        const state          = page.dataset.otpState || 'form';
        const nextUrl        = page.dataset.otpNextUrl || '';
        const successSeconds = clamp(parseInt(page.dataset.otpSuccessSeconds || '3', 10), 1, 10);

        const resendContainer = page.querySelector('[data-otp-resend-container]');
        const resendButton    = page.querySelector('[data-otp-resend-button]');
        const resendTimer     = page.querySelector('[data-otp-resend-timer]');
        const feedback        = page.querySelector('[data-otp-feedback]');
        const codeForm        = page.querySelector('[data-otp-form]');
        const hiddenInput     = page.querySelector('[data-otp-code-value]');
        const submitBtn       = codeForm ? codeForm.querySelector('[type="submit"]') : null;
        const digits          = Array.from(page.querySelectorAll('[data-otp-digit]'));
        const expiryEl        = page.querySelector('[data-otp-expiry-countdown]');

        let resendRemaining  = clamp(parseInt(page.dataset.otpResendSeconds || '0', 10), 0, 3600);
        let expiryRemaining  = expiryEl ? clamp(parseInt(expiryEl.dataset.otpExpiryCountdown || '0', 10), 0, 86400) : 0;
        let successRemaining = successSeconds;
        let isSubmitting     = false;
        let expiryIntervalId = null;

        // ── Helpers ──────────────────────────────────────────────────────────

        function syncHidden() {
            if (hiddenInput) {
                hiddenInput.value = digits.map(d => d.value.replace(/\D/g, '')).join('');
            }
        }

        function focusDigit(index) {
            if (digits[index]) {
                digits[index].focus();
                digits[index].select();
            }
        }

        function clearDigits() {
            digits.forEach(d => { d.value = ''; });
            syncHidden();
            focusDigit(0);
        }

        function allFilled() {
            return digits.length > 0 && digits.every(d => d.value.replace(/\D/g, '') !== '');
        }

        function applyPaste(text) {
            const values = String(text).replace(/\D/g, '').split('').slice(0, digits.length);
            values.forEach((v, i) => { if (digits[i]) digits[i].value = v; });
            syncHidden();
            focusDigit(clamp(values.length, 0, digits.length - 1));
        }

        function setSubmitting(on) {
            isSubmitting = on;
            if (submitBtn) {
                submitBtn.disabled = on;
                submitBtn.dataset.loading = on ? '1' : '0';
            }
            digits.forEach(d => { d.readOnly = on; });
        }

        // ── Auto-submit when last digit filled ───────────────────────────────

        function maybeAutoSubmit() {
            if (!codeForm || isSubmitting || state !== 'form') return;
            if (!allFilled()) return;
            syncHidden();
            if (!hiddenInput || hiddenInput.value.length !== digits.length) return;
            setSubmitting(true);
            codeForm.submit();
        }

        // ── Digit input grid ─────────────────────────────────────────────────

        if (digits.length) {
            digits.forEach((input, index) => {
                input.addEventListener('input', (event) => {
                    const value = String(event.target.value || '').replace(/\D/g, '').slice(-1);
                    event.target.value = value;
                    syncHidden();

                    if (value) {
                        if (index < digits.length - 1) {
                            focusDigit(index + 1);
                        } else {
                            // Last digit filled — trigger auto-submit
                            maybeAutoSubmit();
                        }
                    }
                });

                input.addEventListener('keydown', (event) => {
                    if (event.key === 'Backspace' && !input.value && index > 0) {
                        focusDigit(index - 1);
                        digits[index - 1].value = '';
                        syncHidden();
                        event.preventDefault();
                    }
                });

                input.addEventListener('paste', (event) => {
                    event.preventDefault();
                    applyPaste(event.clipboardData.getData('text'));
                    // Paste fills all digits — attempt auto-submit after a tick
                    setTimeout(maybeAutoSubmit, 0);
                });
            });

            syncHidden();
            if (state === 'form') focusDigit(0);

            if (codeForm) {
                codeForm.addEventListener('submit', (event) => {
                    if (isSubmitting) { event.preventDefault(); return; }
                    syncHidden();
                    if (!hiddenInput || hiddenInput.value.length !== digits.length) {
                        event.preventDefault();
                        setFeedback(feedback, 'Enter the full verification code before continuing.', 'warning');
                        focusDigit(digits.findIndex(d => !d.value));
                        return;
                    }
                    setSubmitting(true);
                });
            }
        }

        // ── Expiry countdown ──────────────────────────────────────────────────

        function startExpiryCountdown(seconds) {
            clearInterval(expiryIntervalId);
            expiryRemaining = clamp(seconds, 0, 86400);
            if (!expiryEl || expiryRemaining <= 0 || state !== 'form') return;

            const tick = () => {
                if (expiryRemaining <= 0) {
                    if (expiryEl) expiryEl.textContent = '0:00';
                    clearInterval(expiryIntervalId);
                    setFeedback(feedback, 'Your verification code has expired. Please request a new one.', 'danger');
                    return false;
                }
                const mins = Math.floor(expiryRemaining / 60);
                const secs = expiryRemaining % 60;
                if (expiryEl) expiryEl.textContent = mins + ':' + String(secs).padStart(2, '0');
                expiryRemaining -= 1;
                return true;
            };

            tick();
            expiryIntervalId = setInterval(() => {
                if (!document.body.contains(expiryEl)) { clearInterval(expiryIntervalId); return; }
                tick();
            }, 1000);
        }

        startExpiryCountdown(expiryRemaining);

        // ── Resend ────────────────────────────────────────────────────────────

        if (resendContainer && resendButton && resendTimer) {
            let resendIntervalId = null;

            const tickResend = () => {
                if (resendRemaining <= 0) {
                    resendButton.disabled = false;
                    resendContainer.dataset.state = 'ready';
                    resendTimer.textContent = 'You can request a new code now.';
                    return false;
                }
                resendButton.disabled = true;
                resendContainer.dataset.state = 'cooldown';
                resendTimer.textContent = `Available in ${formatSeconds(resendRemaining)}`;
                resendRemaining -= 1;
                return true;
            };

            function startResendInterval() {
                clearInterval(resendIntervalId);
                resendIntervalId = null;
                if (resendRemaining <= 0) return;
                resendIntervalId = setInterval(() => {
                    if (!document.body.contains(resendContainer)) {
                        clearInterval(resendIntervalId); resendIntervalId = null; return;
                    }
                    if (!tickResend()) { clearInterval(resendIntervalId); resendIntervalId = null; }
                }, 1000);
            }

            tickResend();
            startResendInterval();

            resendContainer.addEventListener('submit', async (event) => {
                if (!event.target.matches('[data-otp-resend-form]')) return;
                if (resendButton.disabled) { event.preventDefault(); return; }
                if (!window.fetch) return; // fall back to native form submit

                event.preventDefault();

                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const form = event.target;

                resendButton.disabled = true;
                resendButton.dataset.loading = '1';
                resendTimer.textContent = 'Sending…';

                try {
                    const response = await fetch(form.action, {
                        method: form.method || 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: new FormData(form),
                    });

                    const payload = await response.json();

                    if (!response.ok) {
                        // Controller now returns the specific message directly in `message`
                        throw new Error(payload?.message || 'Unable to resend code.');
                    }

                    clearDigits();
                    setFeedback(feedback, payload.message || 'A new code has been sent.', 'success');

                    // Reset both countdowns from the refreshed payload
                    const p = payload.payload || {};
                    const nextCooldown = clamp(parseInt(p.resendInSeconds ?? 0, 10), 0, 3600);
                    const nextExpiry   = clamp(parseInt(p.expiresInSeconds ?? 0, 10), 0, 86400);

                    resendRemaining = nextCooldown;
                    tickResend();
                    startResendInterval();
                    startExpiryCountdown(nextExpiry);

                } catch (err) {
                    setFeedback(feedback, err.message || 'Unable to resend code right now.', 'danger');
                    // Re-enable only if cooldown has elapsed
                    if (resendRemaining <= 0) resendButton.disabled = false;
                } finally {
                    resendButton.dataset.loading = '0';
                }
            });
        }

        // ── Success auto-redirect ─────────────────────────────────────────────

        if (state === 'success' && nextUrl) {
            const countdown     = page.querySelector('[data-otp-success-countdown]');
            const continueButton = page.querySelector('[data-otp-success-button]');

            const tickSuccess = () => {
                if (countdown) countdown.textContent = String(successRemaining);
                if (successRemaining <= 0) {
                    window.location.assign(nextUrl);
                    return;
                }
                successRemaining -= 1;
            };

            tickSuccess();
            const successInterval = setInterval(() => {
                if (!document.body.contains(page)) { clearInterval(successInterval); return; }
                tickSuccess();
                if (successRemaining <= 0) clearInterval(successInterval);
            }, 1000);

            if (continueButton) {
                continueButton.addEventListener('click', (event) => {
                    event.preventDefault();
                    window.location.assign(nextUrl);
                });
            }
        }
    });
})();

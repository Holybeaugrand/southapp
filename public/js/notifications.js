/**
 * SouthApp Native Notification System
 * Provides real-time notifications, sound alerts, badge API, and push subscription
 */

(function() {
    'use strict';

    // Configuration from server
    const config = window.SA_NOTIFICATIONS || {};
    const ENDPOINTS = {
        summary: config.summaryUrl || '/account/notifications/summary',
        payload: config.payloadUrl || '/account/notifications/payload',
        subscribe: config.subscribeUrl || '/account/notifications/subscribe',
        unsubscribe: config.unsubscribeUrl || '/account/notifications/unsubscribe',
    };

    // State
    let state = {
        unreadCount: 0,
        isPushEnabled: false,
        isSoundEnabled: false,
        isBadgeEnabled: false,
        subscription: null,
        lastNotificationId: 0,
        isPolling: false,
        audioContext: null,
    };

    // Badge API Support Check
    const supportsBadge = 'setAppBadge' in navigator && 'clearAppBadge' in navigator;
    const supportsPush = 'PushManager' in window && 'serviceWorker' in navigator && 'Notification' in window;

    // ========================================
    // INITIALIZATION
    // ========================================

    function init() {
        // Setup event listeners
        setupEventListeners();

        // Initialize audio context (must be after user interaction)
        document.addEventListener('click', initAudio, { once: true });
        document.addEventListener('touchstart', initAudio, { once: true });

        // Initial load
        loadInitialState();

        // Start polling for updates
        startPolling();

        // Setup service worker message handling
        setupServiceWorkerMessaging();
    }

    function initAudio() {
        if (!state.audioContext && typeof AudioContext !== 'undefined') {
            state.audioContext = new (window.AudioContext || window.webkitAudioContext)();
        }
    }

    // ========================================
    // EVENT LISTENERS
    // ========================================

    function setupEventListeners() {
        // Permission request buttons
        document.querySelectorAll('[data-notification-request-permission]').forEach(btn => {
            btn.addEventListener('click', handlePermissionRequest);
        });

        // Test sound button
        document.querySelectorAll('[data-notification-test-sound]').forEach(btn => {
            btn.addEventListener('click', () => playNotificationSound(true));
        });

        // Mark as read buttons (AJAX)
        document.querySelectorAll('[data-notification-action="read"]').forEach(form => {
            form.addEventListener('submit', handleMarkRead);
        });

        // Mark all read
        document.querySelectorAll('[data-notification-action="bulk-read"]').forEach(form => {
            form.addEventListener('submit', handleMarkAllRead);
        });

        // Archive/restore
        document.querySelectorAll('[data-notification-action="archive"], [data-notification-action="restore"]').forEach(form => {
            form.addEventListener('submit', handleArchiveAction);
        });

        // Open notification (mark as read on click)
        document.querySelectorAll('[data-notification-open]').forEach(link => {
            link.addEventListener('click', handleNotificationOpen);
        });

        // Bell icon in header
        const bellBtn = document.querySelector('[data-notification-bell]');
        if (bellBtn) {
            bellBtn.addEventListener('click', toggleNotificationDropdown);
        }

        // Visibility change - resume polling when visible
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && !state.isPolling) {
                startPolling();
            }
        });
    }

    // ========================================
    // PERMISSION HANDLING
    // ========================================

    async function handlePermissionRequest() {
        if (!supportsPush) {
            showToast('Push notifications are not supported on this browser/device.', 'warning');
            updatePermissionState('unsupported');
            return;
        }

        try {
            const permission = await Notification.requestPermission();

            if (permission === 'granted') {
                updatePermissionState('granted');
                await subscribeToPush();
                showToast('Push notifications enabled! You\'ll receive alerts on this device.', 'success');
            } else if (permission === 'denied') {
                updatePermissionState('denied');
                showToast('Notifications blocked. You can enable them in your browser settings.', 'error');
            } else {
                updatePermissionState('default');
            }
        } catch (err) {
            console.error('Permission request failed:', err);
            showToast('Could not enable notifications. Please try again.', 'error');
        }
    }

    function updatePermissionState(status) {
        document.querySelectorAll('[data-notification-permission-state]').forEach(el => {
            const states = {
                granted: { text: 'Notifications allowed', class: 'sa-badge-success' },
                denied: { text: 'Notifications blocked', class: 'sa-badge-danger' },
                default: { text: 'Permission not set', class: 'sa-badge-muted' },
                unsupported: { text: 'Not supported', class: 'sa-badge-muted' },
            };

            const state = states[status] || states.default;
            el.textContent = state.text;
            el.className = `sa-badge ${state.class}`;
        });
    }

    function checkNotificationPermission() {
        if (!('Notification' in window)) {
            updatePermissionState('unsupported');
            return 'unsupported';
        }
        updatePermissionState(Notification.permission);
        return Notification.permission;
    }

    // ========================================
    // PUSH SUBSCRIPTION
    // ========================================

    async function subscribeToPush() {
        try {
            const registration = await navigator.serviceWorker.ready;
            let subscription = await registration.pushManager.getSubscription();

            if (!subscription) {
                // Get VAPID key from server
                const vapidKey = await fetchVapidKey();
                if (!vapidKey) {
                    throw new Error('VAPID public key not available');
                }

                const applicationServerKey = urlBase64ToUint8Array(vapidKey);

                subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: applicationServerKey,
                });
            }

            // Send to server
            const deviceInfo = getDeviceInfo();
            const response = await fetch(ENDPOINTS.subscribe, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken,
                },
                body: JSON.stringify({
                    subscription: subscription.toJSON(),
                    device_name: deviceInfo.name,
                    browser: deviceInfo.browser,
                    platform: deviceInfo.platform,
                }),
            });

            if (response.ok) {
                state.subscription = subscription;
                state.isPushEnabled = true;
                updateSubscriptionState(true);
                return subscription;
            } else {
                throw new Error('Failed to save subscription');
            }
        } catch (err) {
            console.error('Push subscription failed:', err);
            throw err;
        }
    }

    async function unsubscribeFromPush() {
        try {
            const registration = await navigator.serviceWorker.ready;
            const subscription = await registration.pushManager.getSubscription();

            if (subscription) {
                await subscription.unsubscribe();
            }

            // Notify server
            await fetch(ENDPOINTS.unsubscribe, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken,
                },
                body: JSON.stringify({ endpoint: subscription?.endpoint }),
            });

            state.subscription = null;
            state.isPushEnabled = false;
            updateSubscriptionState(false);
            showToast('Push notifications disabled on this device.', 'info');
        } catch (err) {
            console.error('Unsubscribe failed:', err);
            showToast('Could not disable notifications.', 'error');
        }
    }

    function updateSubscriptionState(isActive) {
        document.querySelectorAll('[data-notification-subscription-state]').forEach(el => {
            el.textContent = isActive ? 'Subscribed' : 'Not subscribed';
            el.className = `sa-badge ${isActive ? 'sa-badge-success' : 'sa-badge-muted'}`;
        });
    }

    async function fetchVapidKey() {
        try {
            const response = await fetch(ENDPOINTS.summary, {
                headers: { 'Accept': 'application/json' },
            });
            const data = await response.json();
            return data.vapid_public_key;
        } catch (err) {
            console.error('Failed to fetch VAPID key:', err);
            return null;
        }
    }

    // ========================================
    // POLLING & REAL-TIME UPDATES
    // ========================================

    function startPolling() {
        if (state.isPolling) return;
        state.isPolling = true;

        // Initial poll
        pollForUpdates();

        // Continue polling every 30 seconds
        const pollInterval = setInterval(() => {
            if (document.hidden) {
                // Pause polling when tab is hidden to save battery
                return;
            }
            pollForUpdates();
        }, 30000);

        // Stop on page unload
        window.addEventListener('beforeunload', () => {
            clearInterval(pollInterval);
            state.isPolling = false;
        });
    }

    async function pollForUpdates() {
        try {
            const response = await fetch(ENDPOINTS.payload, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });

            if (!response.ok) return;

            const data = await response.json();

            // Update badge count
            const newCount = data.stats?.badge_count || data.stats?.unread_count || 0;
            if (newCount !== state.unreadCount) {
                updateBadgeCount(newCount);

                // Play sound if count increased and sound is enabled
                if (newCount > state.unreadCount && data.sound_enabled) {
                    playNotificationSound();
                }
            }

            // Update stats display
            updateStats(data.stats);

            // Show new notifications as toasts
            if (data.notifications && data.notifications.length > 0) {
                data.notifications.forEach(notification => {
                    if (notification.id > state.lastNotificationId) {
                        showInAppNotification(notification);
                        state.lastNotificationId = notification.id;
                    }
                });
            }

            // Update preferences state
            if (data.preferences) {
                state.isSoundEnabled = data.preferences.sound_enabled;
                state.isBadgeEnabled = data.preferences.badge_enabled;
            }

        } catch (err) {
            console.error('Polling error:', err);
        }
    }

    async function loadInitialState() {
        try {
            const response = await fetch(ENDPOINTS.summary, {
                headers: { 'Accept': 'application/json' },
            });

            if (!response.ok) return;

            const data = await response.json();

            // Set initial count
            updateBadgeCount(data.badge_count || 0);

            // Update preferences
            state.isPushEnabled = data.push_enabled;
            state.isSoundEnabled = data.sound_enabled;
            state.isBadgeEnabled = data.badge_enabled;

            // Check permission status
            checkNotificationPermission();

            // Update subscription state
            updateSubscriptionState(data.subscription_count > 0);

            // Update badge state display
            document.querySelectorAll('[data-notification-badge-state]').forEach(el => {
                el.textContent = data.badge_enabled ? 'Badge sync on' : 'Badge sync off';
                el.className = `sa-badge ${data.badge_enabled ? 'sa-badge-success' : 'sa-badge-muted'}`;
            });

            // Store last notification ID
            state.lastNotificationId = data.latest_notification_id || 0;

        } catch (err) {
            console.error('Failed to load initial state:', err);
        }
    }

    // ========================================
    // BADGE API
    // ========================================

    async function updateBadgeCount(count) {
        const oldCount = state.unreadCount;
        state.unreadCount = count;

        // Update UI badges
        document.querySelectorAll('[data-notification-badge]').forEach(el => {
            el.textContent = count > 99 ? '99+' : (count || '');
            el.style.display = count > 0 ? 'flex' : 'none';
        });

        // Update stat displays
        document.querySelectorAll('[data-notification-stat="unread"]').forEach(el => {
            el.textContent = count;
        });

        // Update Badging API (app icon badge)
        if (supportsBadge && state.isBadgeEnabled) {
            try {
                if (count > 0) {
                    await navigator.setAppBadge(count);
                } else {
                    await navigator.clearAppBadge();
                }
            } catch (err) {
                console.error('Badge API error:', err);
            }
        }

        // Update favicon badge
        updateFaviconBadge(count);

        // Dispatch event for other components
        window.dispatchEvent(new CustomEvent('notifications:count-changed', {
            detail: { count, previousCount: oldCount },
        }));
    }

    function updateFaviconBadge(count) {
        // Simple favicon update - in production you might want to use a canvas-based badge
        const link = document.querySelector('link[rel*="icon"]');
        if (!link) return;

        // Store original if not stored
        if (!link.dataset.originalHref) {
            link.dataset.originalHref = link.href;
        }

        if (count > 0) {
            // Could use a badge-favicon library here for canvas-based badges
            // For now, just ensure the badge count is visible in the title
            const titleParts = document.title.split(') ');
            if (count > 0 && !document.title.startsWith('(')) {
                document.title = `(${count}) ${document.title}`;
            } else if (count === 0 && document.title.startsWith('(')) {
                document.title = titleParts.slice(1).join(') ') || document.title.replace(/^\(\d+\) /, '');
            } else if (count > 0) {
                document.title = document.title.replace(/^\(\d+\)/, `(${count})`);
            }
        } else {
            document.title = document.title.replace(/^\(\d+\) /, '');
        }
    }

    // ========================================
    // SOUND ALERTS
    // ========================================

    function playNotificationSound(force = false) {
        // Respect user preference
        if (!force && !state.isSoundEnabled) return;

        // Use AudioContext for more control
        if (state.audioContext) {
            playBeepSound();
        } else {
            // Fallback to HTML5 Audio
            const audio = new Audio('/sounds/notification.mp3');
            audio.volume = 0.5;
            audio.play().catch(() => {
                // Audio autoplay blocked, try AudioContext
                playBeepSound();
            });
        }
    }

    function playBeepSound() {
        if (!state.audioContext) return;

        try {
            const oscillator = state.audioContext.createOscillator();
            const gainNode = state.audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(state.audioContext.destination);

            // Create a pleasant notification sound
            oscillator.type = 'sine';
            oscillator.frequency.setValueAtTime(523.25, state.audioContext.currentTime); // C5
            oscillator.frequency.exponentialRampToValueAtTime(659.25, state.audioContext.currentTime + 0.1); // E5

            gainNode.gain.setValueAtTime(0.3, state.audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, state.audioContext.currentTime + 0.3);

            oscillator.start(state.audioContext.currentTime);
            oscillator.stop(state.audioContext.currentTime + 0.3);
        } catch (err) {
            console.error('Beep sound error:', err);
        }
    }

    // ========================================
    // IN-APP NOTIFICATIONS (TOASTS)
    // ========================================

    function showInAppNotification(notification) {
        const container = document.getElementById('sa-notification-toasts');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `sa-notification-toast sa-notification-tone-${notification.tone}`;
        toast.setAttribute('role', 'alert');

        toast.innerHTML = `
            <div class="sa-notification-toast-icon">
                <i class="bi ${notification.icon || 'bi-bell'}"></i>
            </div>
            <div class="sa-notification-toast-content">
                <div class="sa-notification-toast-title">${escapeHtml(notification.title)}</div>
                ${notification.body ? `<div class="sa-notification-toast-body">${escapeHtml(notification.body)}</div>` : ''}
            </div>
            <button class="sa-notification-toast-close" aria-label="Close notification">
                <i class="bi bi-x-lg"></i>
            </button>
        `;

        // Add click handler to open
        if (notification.action_url) {
            toast.style.cursor = 'pointer';
            toast.addEventListener('click', (e) => {
                if (!e.target.closest('.sa-notification-toast-close')) {
                    window.location.href = notification.action_url;
                }
            });
        }

        // Add close handler
        toast.querySelector('.sa-notification-toast-close').addEventListener('click', () => {
            toast.remove();
        });

        container.appendChild(toast);

        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            toast.classList.add('sa-notification-toast-exit');
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }

    function showToast(message, type = 'info') {
        const container = document.getElementById('sa-notification-toasts');
        if (!container) {
            // Fallback to alert for critical messages
            if (type === 'error') alert(message);
            return;
        }

        const icons = {
            success: 'bi-check-circle-fill',
            error: 'bi-exclamation-circle-fill',
            warning: 'bi-exclamation-triangle-fill',
            info: 'bi-info-circle-fill',
        };

        const toast = document.createElement('div');
        toast.className = `sa-notification-toast sa-notification-toast-${type}`;
        toast.innerHTML = `
            <div class="sa-notification-toast-icon">
                <i class="bi ${icons[type] || icons.info}"></i>
            </div>
            <div class="sa-notification-toast-content">
                <div class="sa-notification-toast-body">${escapeHtml(message)}</div>
            </div>
            <button class="sa-notification-toast-close">
                <i class="bi bi-x-lg"></i>
            </button>
        `;

        toast.querySelector('.sa-notification-toast-close').addEventListener('click', () => {
            toast.remove();
        });

        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('sa-notification-toast-exit');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }

    // ========================================
    // NOTIFICATION ACTIONS
    // ========================================

    async function handleMarkRead(e) {
        e.preventDefault();
        const form = e.target;
        const card = form.closest('[data-notification-card]');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            if (response.ok) {
                const data = await response.json();

                // Update card state
                if (card) {
                    card.classList.remove('is-unread');
                    const badge = card.querySelector('[data-notification-state-badge]');
                    if (badge) {
                        badge.textContent = 'Read';
                        badge.className = 'sa-badge sa-badge-success';
                    }
                }

                // Update count
                updateBadgeCount(Math.max(0, state.unreadCount - 1));

                // Hide the mark read button
                form.style.display = 'none';
            }
        } catch (err) {
            console.error('Mark read failed:', err);
        }
    }

    async function handleMarkAllRead(e) {
        e.preventDefault();
        const form = e.target;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            if (response.ok) {
                const data = await response.json();

                // Update all cards
                document.querySelectorAll('[data-notification-card]').forEach(card => {
                    card.classList.remove('is-unread');
                    const badge = card.querySelector('[data-notification-state-badge]');
                    if (badge) {
                        badge.textContent = 'Read';
                        badge.className = 'sa-badge sa-badge-success';
                    }
                });

                // Hide all mark read buttons
                document.querySelectorAll('[data-notification-action="read"]').forEach(btn => {
                    btn.style.display = 'none';
                });

                // Update count
                updateBadgeCount(0);

                showToast('All notifications marked as read', 'success');
            }
        } catch (err) {
            console.error('Mark all read failed:', err);
        }
    }

    async function handleArchiveAction(e) {
        e.preventDefault();
        const form = e.target;
        const card = form.closest('[data-notification-card]');
        const action = form.dataset.notificationAction;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            if (response.ok && card) {
                if (action === 'archive') {
                    card.classList.add('is-archived');
                    card.style.opacity = '0.6';
                } else {
                    card.classList.remove('is-archived');
                    card.style.opacity = '1';
                }

                // Refresh stats
                pollForUpdates();
            }
        } catch (err) {
            console.error('Archive action failed:', err);
        }
    }

    async function handleNotificationOpen(e) {
        // Always prevent default — the stretched-link otherwise navigates
        // to action_url immediately, bypassing any async work below.
        e.preventDefault();

        const link    = e.currentTarget;
        const readUrl = link.dataset.readUrl;
        const dest    = link.getAttribute('href');

        // Mark as read in background first
        if (readUrl) {
            try {
                await fetch(readUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': config.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });
            } catch (err) {
                console.error('Failed to mark as read:', err);
            }
        }

        // Navigate only if there is a valid relative or same-origin destination
        if (dest && dest !== '#') {
            try {
                const url = new URL(dest, window.location.origin);
                if (url.origin === window.location.origin) {
                    window.location.href = url.pathname + url.search + url.hash;
                }
            } catch (_) {
                // Malformed URL — do nothing
            }
        }
    }

    function toggleNotificationDropdown() {
        const dropdown = document.querySelector('[data-notification-dropdown]');
        if (dropdown) {
            dropdown.classList.toggle('active');
        }
    }

    // ========================================
    // SERVICE WORKER MESSAGING
    // ========================================

    function setupServiceWorkerMessaging() {
        if (!('serviceWorker' in navigator)) return;

        navigator.serviceWorker.addEventListener('message', event => {
            if (event.data && event.data.type) {
                switch (event.data.type) {
                    case 'PUSH_RECEIVED':
                        // Push notification received while app is open
                        if (state.isSoundEnabled) {
                            playNotificationSound();
                        }
                        // Refresh data
                        pollForUpdates();
                        break;

                    case 'NOTIFICATION_CLICKED':
                        // User clicked a push notification
                        console.log('Notification clicked:', event.data);
                        break;
                }
            }
        });
    }

    // ========================================
    // HELPERS
    // ========================================

    function updateStats(stats) {
        if (!stats) return;

        document.querySelectorAll('[data-notification-stat]').forEach(el => {
            const stat = el.dataset.notificationStat;
            if (stats[stat] !== undefined) {
                el.textContent = stats[stat];
            }
        });
    }

    function getDeviceInfo() {
        const ua = navigator.userAgent;
        let browser = 'Unknown';
        let platform = 'Unknown';

        if (ua.includes('Chrome')) browser = 'Chrome';
        else if (ua.includes('Firefox')) browser = 'Firefox';
        else if (ua.includes('Safari')) browser = 'Safari';
        else if (ua.includes('Edge')) browser = 'Edge';

        if (ua.includes('Android')) platform = 'Android';
        else if (ua.includes('iPhone') || ua.includes('iPad')) platform = 'iOS';
        else if (ua.includes('Mac')) platform = 'macOS';
        else if (ua.includes('Windows')) platform = 'Windows';
        else if (ua.includes('Linux')) platform = 'Linux';

        return {
            name: `${browser} on ${platform}`,
            browser,
            platform,
        };
    }

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/\-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }

        return outputArray;
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // ========================================
    // PUBLIC API
    // ========================================

    window.SANotifications = {
        init,
        showToast,
        updateBadgeCount,
        playNotificationSound,
        subscribeToPush,
        unsubscribeFromPush,
        checkPermission: checkNotificationPermission,
        getUnreadCount: () => state.unreadCount,
        getState: () => ({ ...state }),
    };

    // Auto-initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

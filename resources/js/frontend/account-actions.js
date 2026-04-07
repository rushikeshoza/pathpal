(function () {
    'use strict';

    function setOverlayVisible(overlay, isVisible) {
        if (!overlay) {
            return;
        }

        overlay.classList.toggle('is-open', Boolean(isVisible));
    }

    function clearWebStorage() {
        try {
            window.localStorage?.clear();
            window.sessionStorage?.clear();
        } catch (error) {
            console.warn('[account-actions] Failed to clear web storage.', error);
        }
    }

    function broadcastLogout() {
        const key = 'auth:logout';
        try {
            window.localStorage?.setItem(key, String(Date.now()));
        } catch (error) {
            console.warn('[account-actions] Failed to store cross-tab logout flag.', error);
        }

        try {
            if ('BroadcastChannel' in window) {
                const channel = new BroadcastChannel('auth');
                channel.postMessage({ type: 'logout', localSource: true });
                channel.close();
            }
        } catch (error) {
            console.warn('[account-actions] Failed to broadcast logout via BroadcastChannel.', error);
        }
    }

    function redirectToLogin() {
        const loginUrl = document.querySelector('meta[name="login-url"]')?.getAttribute('content');
        window.location.href = loginUrl || '/login';
    }

    function bindOverlayClose(overlay, type) {
        const closeBtn = overlay.querySelector('[data-account-modal-close="' + type + '"]');
        const cancelBtn = overlay.querySelector('[data-account-modal-cancel="' + type + '"]');

        function closeOverlay() {
            setOverlayVisible(overlay, false);
        }

        closeBtn?.addEventListener('click', closeOverlay);
        cancelBtn?.addEventListener('click', closeOverlay);

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                closeOverlay();
            }
        });
    }

    function initLogoutForm() {
        const form = document.getElementById('logoutForm');
        if (!form) {
            return;
        }

        form.addEventListener('submit', function () {
            clearWebStorage();
            broadcastLogout();
        });
    }

    function initBackHistoryListener() {
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        const loginUrl = document.querySelector('meta[name="login-url"]')?.getAttribute('content') || '/login';
        if (window.location.pathname === loginUrl || window.location.href.indexOf(loginUrl) > -1) {
            history.pushState(null, null, window.location.href);
            window.addEventListener('popstate', function () {
                history.pushState(null, null, window.location.href);
            });
        }
    }

    function initCrossTabLogoutListener() {
        const key = 'auth:logout';
        window.addEventListener('storage', function (e) {
            if (e.key !== key || !e.newValue) {
                return;
            }

            clearWebStorage();
            redirectToLogin();
        });

        try {
            if ('BroadcastChannel' in window) {
                const channel = new BroadcastChannel('auth');
                channel.onmessage = function (event) {
                    if (event?.data?.type !== 'logout' || event?.data?.localSource) {
                        return;
                    }

                    clearWebStorage();
                    redirectToLogin();
                };
            }
        } catch (error) {
            console.warn('[account-actions] Failed to init BroadcastChannel logout listener.', error);
        }
    }

    function initTriggers() {
        const logoutOverlay = document.getElementById('logoutConfirmOverlay');

        if (logoutOverlay) {
            bindOverlayClose(logoutOverlay, 'logout');
        }

        document.addEventListener('click', function (e) {
            const el = e.target?.closest?.('[data-account-action]');
            if (!el) {
                return;
            }

            e.preventDefault();

            const action = el.getAttribute('data-account-action');
            if (action === 'logout') {
                setOverlayVisible(logoutOverlay, true);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initTriggers();
        initLogoutForm();
        initBackHistoryListener();
        initCrossTabLogoutListener();
    });
})();

const VAPID_PUBLIC_KEY = import.meta.env.VITE_VAPID_PUBLIC_KEY;

let pushRegistrationPromise = null;
let promptBound = false;
const VAPID_STORAGE_KEY = 'reverb-chat.vapid-public-key';
const PUSH_SUBSCRIBE_ENDPOINT = '/push/subscribe';
const PUSH_UNSUBSCRIBE_ENDPOINT = '/push/unsubscribe';

function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding)
        .replace(/-/g, '+')
        .replace(/_/g, '/');
    const rawData = atob(base64);
    return Uint8Array.from([...rawData].map((character) => character.charCodeAt(0)));
}

function getNotificationPermission() {
    return typeof Notification === 'undefined' ? 'denied' : Notification.permission;
}

function supportsPushNotifications() {
    return 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;
}

function canRegisterPush() {
    if (!supportsPushNotifications()) {
        console.warn('Push not supported.');
        return false;
    }

    if (!VAPID_PUBLIC_KEY) {
        console.warn('Missing VAPID public key.');
        return false;
    }

    return true;
}

function getRequestHeaders() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
    };
}

async function postSubscription(url, payload) {
    await fetch(url, {
        method: 'POST',
        headers: getRequestHeaders(),
        body: JSON.stringify(payload),
    });
}

async function sendSubscriptionToServer(subscription) {
    await postSubscription(PUSH_SUBSCRIBE_ENDPOINT, subscription.toJSON());
}

async function removeSubscriptionFromServer(subscription) {
    await postSubscription(PUSH_UNSUBSCRIBE_ENDPOINT, { endpoint: subscription.endpoint });
}

function getStoredVapidKey() {
    try {
        return window.localStorage.getItem(VAPID_STORAGE_KEY);
    } catch (error) {
        return null;
    }
}

function storeVapidKey() {
    try {
        window.localStorage.setItem(VAPID_STORAGE_KEY, VAPID_PUBLIC_KEY);
    } catch (error) {
        // Ignore storage failures.
    }
}

async function ensureSubscription() {
    if (!canRegisterPush()) {
        return false;
    }

    if (!pushRegistrationPromise) {
        pushRegistrationPromise = (async () => {
            const registration = await navigator.serviceWorker.register('/sw.js');
            await navigator.serviceWorker.ready;
            return registration;
        })();
    }

    const registration = await pushRegistrationPromise;
    let subscription = await registration.pushManager.getSubscription();
    const storedVapidKey = getStoredVapidKey();

    if (subscription && storedVapidKey && storedVapidKey !== VAPID_PUBLIC_KEY) {
        try {
            await removeSubscriptionFromServer(subscription);
        } catch (error) {
            console.warn('Failed to remove old push subscription from server:', error);
        }

        await subscription.unsubscribe();
        subscription = null;
    }

    if (!subscription) {
        subscription = await registration.pushManager.subscribe({
            userVisibleOnly: true,
            applicationServerKey: urlBase64ToUint8Array(VAPID_PUBLIC_KEY),
        });
    }

    await sendSubscriptionToServer(subscription);
    storeVapidKey();
    return true;
}

async function requestPermissionAndRegister() {
    if (!supportsPushNotifications() || getNotificationPermission() === 'denied') {
        return false;
    }

    if (getNotificationPermission() === 'default') {
        const permission = await Notification.requestPermission();

        if (permission !== 'granted') {
            return false;
        }
    }

    return ensureSubscription();
}

function bindPermissionPrompt() {
    if (promptBound) {
        return;
    }

    promptBound = true;

    const handler = async () => {
        if (getNotificationPermission() !== 'default') {
            removeBindings();
            return;
        }

        try {
            await requestPermissionAndRegister();
        } catch (error) {
            console.error('Push permission request failed:', error);
        } finally {
            removeBindings();
        }
    };

    const removeBindings = () => {
        window.removeEventListener('click', handler);
        window.removeEventListener('keydown', handler);
        window.removeEventListener('touchstart', handler);
        promptBound = false;
    };

    window.addEventListener('click', handler, { once: true });
    window.addEventListener('keydown', handler, { once: true });
    window.addEventListener('touchstart', handler, { once: true });
}

export function notifyForegroundMessage(title, body) {
    if (document.visibilityState !== 'hidden' || getNotificationPermission() !== 'granted') {
        return;
    }

    new Notification(title, {
        body,
        icon: '/icon-192.svg',
    });
}

export async function registerPush() {
    if (!supportsPushNotifications()) {
        return false;
    }

    try {
        if (getNotificationPermission() === 'granted') {
            return await ensureSubscription();
        }

        if (getNotificationPermission() === 'default') {
            bindPermissionPrompt();
            return false;
        }

        return false;
    } catch (error) {
        console.error('Push registration failed:', error);
        return false;
    }
}

export async function enablePushNotifications() {
    try {
        return await requestPermissionAndRegister();
    } catch (error) {
        console.error('Push enable failed:', error);
        return false;
    }
}

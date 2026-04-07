self.addEventListener('push', function (event) {
    if (!event.data) return;

    let data = {};

    try {
        data = event.data.json();
    } catch (error) {
        data = { body: event.data.text() };
    }

    const title = data.title || 'New message';
    const options = {
        body: data.body || 'You have a new notification.',
        icon: data.icon || '/icon-192.svg',
        badge: data.badge || '/badge-72.svg',
        data: { url: data.url ?? '/' },
        vibrate: [200, 100, 200],
        requireInteraction: false,
        tag: data.tag || 'chat-message',
        renotify: true,
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(clientList => {
            const url = event.notification.data.url;

            for (const client of clientList) {
                if (client.url.includes(url) && 'focus' in client) {
                    return client.focus();
                }
            }

            if (clients.openWindow) {
                return clients.openWindow(url);
            }
        })
    );
});

self.addEventListener('activate', function (event) {
    event.waitUntil(clients.claim());
});

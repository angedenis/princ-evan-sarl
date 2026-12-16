self.addEventListener('push', function (event) {
    var payload = {};

    try {
        payload = event.data ? event.data.json() : {};
    } catch (error) {
        payload = { body: event.data ? event.data.text() : '' };
    }

    event.waitUntil(self.registration.showNotification(payload.title || 'SOGEMAD', {
        body: payload.body || 'Une carte est à éditer.',
        icon: payload.icon || '/favicon.ico',
        badge: payload.badge || '/favicon.ico',
        tag: payload.tag || 'carte-a-editer',
        data: { url: payload.url || '/' }
    }));
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();
    var targetUrl = new URL(event.notification.data.url || '/', self.location.origin).href;

    event.waitUntil(clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (windowClients) {
        for (var i = 0; i < windowClients.length; i++) {
            if (windowClients[i].url === targetUrl && 'focus' in windowClients[i]) {
                return windowClients[i].focus();
            }
        }

        return clients.openWindow(targetUrl);
    }));
});

/**
 * 67 Garage Service Worker (PWA)
 * Industrial Workshop & Roadside Service
 */

const CACHE_NAME = '67garage-pwa-v3';
const PRECACHE_ASSETS = [
    '/',
    '/offline',
    '/manifest.json',
    '/css/app.css',
    '/js/app.js',
    '/images/logo-67garage.png',
    '/images/icons/icon-192x192.png',
    '/images/icons/icon-512x512.png',
    '/images/icons/icon.svg',
    '/apple-touch-icon.png',
    '/favicon.ico'
];

// 1. INSTALL
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(PRECACHE_ASSETS).catch((err) => console.warn('[PWA] Cache warmup warning:', err)))
            .then(() => self.skipWaiting())
    );
});

// 2. ACTIVATE
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.map((key) => {
                    if (key !== CACHE_NAME) {
                        return caches.delete(key);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

// 3. FETCH
self.addEventListener('fetch', (event) => {
    const req = event.request;
    const url = new URL(req.url);

    // Skip non-GET requests
    if (req.method !== 'GET') return;

    // Skip dynamic admin routes and authentication states
    if (url.pathname.startsWith('/admin') || url.pathname.startsWith('/logout')) {
        return;
    }

    // A. Page Navigation: Network First -> Cache -> /offline fallback
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req)
                .then((networkRes) => {
                    if (networkRes && networkRes.status === 200) {
                        const copy = networkRes.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(req, copy));
                    }
                    return networkRes;
                })
                .catch(async () => {
                    const cached = await caches.match(req);
                    if (cached) return cached;
                    const fallback = await caches.match('/offline');
                    if (fallback) return fallback;
                    return new Response('Status: Luar Jaringan (Offline). Hubungi 67 Garage di 0812-9730-6767.', {
                        headers: { 'Content-Type': 'text/plain; charset=utf-8' }
                    });
                })
        );
        return;
    }

    // B. Static Assets: Cache-First with Background Update
    const isStatic = (
        url.pathname.startsWith('/css/') ||
        url.pathname.startsWith('/js/') ||
        url.pathname.startsWith('/images/') ||
        url.hostname.includes('fonts.googleapis.com') ||
        url.hostname.includes('fonts.gstatic.com') ||
        url.hostname.includes('cdnjs.cloudflare.com')
    );

    if (isStatic) {
        event.respondWith(
            caches.match(req).then((cached) => {
                const fetchPromise = fetch(req).then((networkRes) => {
                    if (networkRes && networkRes.status === 200) {
                        const copy = networkRes.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(req, copy));
                    }
                    return networkRes;
                }).catch(() => cached);

                return cached || fetchPromise;
            })
        );
    }
});

// 4. WEB PUSH NOTIFICATIONS (Instagram / WhatsApp style background notifications)
self.addEventListener('push', (event) => {
    let data = {
        title: '67 Garage',
        body: 'Ada pesanan baru masuk!',
        url: '/admin/bookings',
        tag: '67garage-notif',
        icon: '/images/icons/icon-192x192.png',
        badge: '/images/icons/icon-192x192.png'
    };

    if (event.data) {
        try {
            data = Object.assign(data, event.data.json());
        } catch (e) {
            data.body = event.data.text();
        }
    }

    event.waitUntil(
        self.registration.showNotification(data.title, {
            body: data.body,
            icon: data.icon,
            badge: data.badge,
            tag: data.tag,
            renotify: true,
            vibrate: [200, 100, 200],
            data: { url: data.url || '/admin/bookings' }
        })
    );
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const targetUrl = (event.notification.data && event.notification.data.url) || '/admin/bookings';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((windowClients) => {
            for (const client of windowClients) {
                if (client.url.includes('/admin') && 'focus' in client) {
                    client.navigate(targetUrl);
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});

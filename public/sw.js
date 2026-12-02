self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil(self.clients.claim()));

self.addEventListener('fetch', (event) => {
    if (event.request.mode !== 'navigate') return;

    event.respondWith(
        fetch(event.request).catch(() => new Response(
            '<meta name="viewport" content="width=device-width, initial-scale=1">' +
            '<body style="font-family:sans-serif;text-align:center;padding:3rem;background:#faf6f1">' +
            '<h2>Sin conexión</h2><p>No hay conexión con el servidor del restaurante. Revisa el Wi-Fi e intenta de nuevo.</p></body>',
            { headers: { 'Content-Type': 'text/html; charset=utf-8' } }
        ))
    );
});
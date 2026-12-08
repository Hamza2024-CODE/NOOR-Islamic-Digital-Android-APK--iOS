const CACHE_NAME = 'noor-v15';
const CORE_ASSETS = [
  './assets/css/noor.css',
  './assets/js/prayer-calc.js',
  './assets/js/app.js',
  './assets/icons/icon-192.png',
  './assets/icons/icon-512.png'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(CORE_ASSETS)).catch(() => { })
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  if (event.request.method !== 'GET') return;
  // Let the browser handle page navigations & InfinityFree (?i=1) cookie redirects natively
  if (event.request.mode === 'navigate') return;

  const url = new URL(event.request.url);
  if (url.origin !== self.location.origin) return;
  if (url.pathname.includes('/api/') || url.searchParams.has('i')) return;

  event.respondWith(
    fetch(event.request)
      .then((res) => {
        if (res && res.ok && res.type === 'basic') {
          const ct = res.headers.get('content-type') || '';
          const isStaticAsset = /\.(css|js|png|svg|woff2?)$/i.test(url.pathname);
          if (isStaticAsset || !ct.includes('text/html')) {
            const clone = res.clone();
            caches.open(CACHE_NAME).then((c) => c.put(event.request, clone));
          }
        }
        return res;
      })
      .catch(async () => (await caches.match(event.request)) || Response.error())
  );
});

self.addEventListener('push', (event) => {
  const data = event.data ? event.data.json() : { title: 'NOOR | نور', body: 'حان الآن موعد الصلاة' };
  event.waitUntil(
    self.registration.showNotification(data.title || 'NOOR', {
      body: data.body || '',
      icon: './assets/icons/noor-logo.png',
      badge: './assets/icons/noor-logo.png',
      vibrate: [200, 100, 200]
    })
  );
});

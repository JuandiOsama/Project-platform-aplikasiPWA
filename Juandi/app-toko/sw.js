const CACHE_NAME = 'toko-pwa-v6';
const urlsToCache = [
  './',
  './index.html',
  './login.html',
  './app.js',
  './tailwind.css',
  './manifest.json'
];

// 1. TAHAP INSTALL: Simpan file-file penting ke Cache Browser
self.addEventListener('install', event => {
  self.skipWaiting(); // Memaksa service worker baru langsung aktif
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        console.log('Membuka cache...');
        return cache.addAll(urlsToCache);
      })
  );
});

// 2. TAHAP AKTIVASI: Hapus cache versi lama yang tidak terpakai
self.addEventListener('activate', event => {
  const cacheWhitelist = [CACHE_NAME];
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (cacheWhitelist.indexOf(cacheName) === -1) {
            console.log('Menghapus cache lama:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    }).then(() => self.clients.claim()) // Langsung mengontrol halaman tanpa perlu reload
  );
});

// 3. TAHAP FETCH: Mencegat request. Jika offline, ambil dari Cache!
self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => {
        // Jika file ada di cache, kembalikan file tersebut (Offline Mode)
        if (response) { return response; }
        // Jika tidak ada, lanjutkan ambil dari internet (Online Mode)
        return fetch(event.request);
      })
  );
});
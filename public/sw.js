// Service Worker for offline functionality
const CACHE_NAME = 'house-rent-v1';
const urlsToCache = [
    '/',
    '/vendor/bootstrap/bootstrap.min.css',
    '/vendor/bootstrap/bootstrap.min.js',
    '/vendor/jquery/jquery-3.4.1.slim.min.js',
    '/vendor/popper/popper.min.js',
    '/vendor/fontawesome/all.css',
    '/vendor/fonts/roboto.css',
    '/vendor/fonts/nunito.css',
    '/vendor/sweetalert2/sweetalert2.min.js',
    '/vendor/baguettebox/baguetteBox.min.css',
    '/vendor/baguettebox/baguetteBox.min.js'
];

self.addEventListener('install', function(event) {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(function(cache) {
                return cache.addAll(urlsToCache);
            })
    );
});

self.addEventListener('fetch', function(event) {
    event.respondWith(
        caches.match(event.request)
            .then(function(response) {
                // Cache hit - return response
                if (response) {
                    return response;
                }
                return fetch(event.request);
            }
        )
    );
});

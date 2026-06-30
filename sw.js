// install
const filesToCache = [
    '/random_word.html'
];

self.addEventListener('install', event => {
    console.log("caches is activated once again!");
    event.waitUntil(
        caches.open("mycache").then(cache => {
            return cache.addAll(filesToCache);
        })
    );
});

// activate
self.addEventListener('activate', event => {
    console.log('now ready to handle fetches!');
    event.waitUntil(
        caches.keys().then(function(cacheNames) {
            var promiseArr = cacheNames.map(function(item) {
                if (item !== 'mycache') {
                  // Delete that cached file
                    return caches.delete(item);
                }
            })
            return Promise.all(promiseArr);
        }));
});

// fetch
self.addEventListener('fetch', event => {
    console.log('now fetch!');
});

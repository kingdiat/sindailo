var count = 0;
self.addEventListener('install', event => {
    console.log('sworker installed')
    event.waitUntil(caches.open('static-v1').then(cache => {
	    cache.add('/cat.svg')
	    cache.add('/zipmng')
	    cache.add('/zipmng.html')
	    cache.add('/writer.html')
	    cache.add('/voicesymbol.png')
	    cache.add('/engkeyin.html')
	    cache.add('/engkeyin1.txt')
    }))
    console.log("cache cat.svg")
});

self.addEventListener('activate', event => {
    console.log('ready to handle fetches.');
});

self.addEventListener('fetch', event => {
    count++;
    //event.respondWith(null);
    console.log('more ' + count, event);
});
/*
self.addEventListener('activate', event => {
  console.log('V1 now ready to handle fetches!');
});

self.addEventListener('fetch', event => {
  const url = new URL(event.request.url);

  // serve the horse SVG from the cache if the request is
  // same-origin and the path is '/dog.svg'
  if (url.origin == location.origin && url.pathname == '/dog.svg') {
    event.respondWith(caches.match('/cat.svg'));
  }
});*/

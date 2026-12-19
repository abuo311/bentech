const C='bentech-v1';
self.addEventListener('install',e=>e.waitUntil(caches.open(C).then(c=>c.add('offline.html')).then(()=>skipWaiting())));
self.addEventListener('activate',e=>e.waitUntil(clients.claim()));
// Pages always come from the network so admin changes show at once
self.addEventListener('fetch',e=>{if(e.request.mode==='navigate')e.respondWith(fetch(e.request).catch(()=>caches.match('offline.html')))});

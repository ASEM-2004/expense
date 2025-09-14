  self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open('expense-tracker-v1').then((cache) => {
      return cache.addAll([
        '/',
        '/index.php',
        '/add_expense.php',
        '/edit_expense.php',
        '/style.css'
      ]);
    })
  );
});

self.addEventListener('fetch', (event) => {
  event.respondWith(
    caches.match(event.request).then((response) => {
      return response || fetch(event.request);
    })
  );
});
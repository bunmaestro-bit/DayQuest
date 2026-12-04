/* DayQuest service worker.
 *
 * What it does (and deliberately does NOT do):
 *  - precaches the CSS, JS and images so the app shell loads instantly and the site is installable;
 *  - shows offline.html when a page cannot be reached;
 *  - NEVER caches HTML pages or /api/ calls, because they contain a teacher's private learner
 *    records and must always come fresh from the server (also safe on shared classroom tablets).
 * Bump VERSION whenever a cached file changes so devices pick up the new copy.
 */
'use strict';
const VERSION = 'dayquest-v9';
const SHELL = VERSION + '-shell';
const FONTS = VERSION + '-fonts';
const BASE = self.registration.scope;                 // e.g. https://example.com/dayquest/

const PRECACHE = [
  'offline.html',
  'manifest.webmanifest',
  'assets/css/styles.css',
  'assets/css/app.css',
  'assets/css/play.css',
  'assets/js/common.js',
  'assets/js/voice.js',
  'assets/js/game.js',
  'assets/js/owl.js',
  'assets/js/lesson.js',
  'assets/js/validate.js',
  'assets/js/pwa.js',
  'assets/js/nav.js',
  'assets/img/logo.png',
  'assets/img/icon-192.png'
].map(function (p) { return new URL(p, BASE).href; });

self.addEventListener('install', function (event) {
  event.waitUntil(
    caches.open(SHELL).then(function (c) { return c.addAll(PRECACHE); }).then(function () { return self.skipWaiting(); })
  );
});

self.addEventListener('activate', function (event) {
  event.waitUntil(
    caches.keys().then(function (keys) {
      return Promise.all(keys.filter(function (k) { return k.indexOf(VERSION) !== 0; }).map(function (k) { return caches.delete(k); }));
    }).then(function () { return self.clients.claim(); })
  );
});

self.addEventListener('fetch', function (event) {
  var req = event.request;
  if (req.method !== 'GET') return;                   // forms / score saves always go to the server
  var url = new URL(req.url);

  // Google Fonts: stale-while-revalidate
  if (url.hostname === 'fonts.googleapis.com' || url.hostname === 'fonts.gstatic.com') {
    event.respondWith(caches.open(FONTS).then(function (cache) {
      return cache.match(req).then(function (hit) {
        var fresh = fetch(req).then(function (res) { cache.put(req, res.clone()); return res; }).catch(function () { return hit; });
        return hit || fresh;
      });
    }));
    return;
  }
  if (url.origin !== self.location.origin) return;
  if (url.pathname.indexOf('/api/') !== -1) return;   // private data: network only

  // Page navigations: network only, offline page as the fallback
  if (req.mode === 'navigate') {
    event.respondWith(fetch(req).catch(function () { return caches.match(new URL('offline.html', BASE).href); }));
    return;
  }

  // Static assets: cache first, then network (and remember it)
  if (url.pathname.indexOf('/assets/') !== -1) {
    event.respondWith(caches.match(req).then(function (hit) {
      return hit || fetch(req).then(function (res) {
        if (res.ok) { var copy = res.clone(); caches.open(SHELL).then(function (c) { c.put(req, copy); }); }
        return res;
      });
    }));
  }
});

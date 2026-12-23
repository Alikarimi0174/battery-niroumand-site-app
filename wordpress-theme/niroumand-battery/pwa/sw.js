/* Niroumand Battery PWA Service Worker */
'use strict';

const VERSION = 'nb-pwa-v2.8.0';
const SHELL_CACHE = 'nb-shell-' + VERSION;
const ASSET_CACHE = 'nb-assets-' + VERSION;
const IMG_CACHE = 'nb-img-' + VERSION;
const KEEP = [SHELL_CACHE, ASSET_CACHE, IMG_CACHE];

const THEME = 'wp-content/themes/niroumand-battery';

const PRECACHE_SHELL = [
  './',
  'manifest.webmanifest',
  THEME + '/style.css',
  THEME + '/assets/css/splash.css',
  THEME + '/assets/js/theme.js',
  THEME + '/assets/js/calculator.js',
  THEME + '/assets/js/splash.js',
  THEME + '/assets/js/consult.js',
  THEME + '/assets/fonts/sahel.ttf',
  THEME + '/assets/fonts/sahel_bold.ttf',
  THEME + '/assets/fonts/sahel_black.ttf',
  THEME + '/assets/fonts/shabnam.ttf',
  THEME + '/assets/fonts/shabnam_bold.ttf',
  THEME + '/assets/fonts/vazir_code.ttf',
  THEME + '/assets/images/img_brand_logo.png',
  THEME + '/assets/icons/icon-192.png',
  THEME + '/assets/icons/icon-512.png',
  THEME + '/assets/icons/apple-touch-icon.png',
  THEME + '/assets/icons/favicon-32.png',
  THEME + '/assets/images/products/l3-50.svg',
  THEME + '/assets/images/products/l3-55.svg',
  THEME + '/assets/images/products/l3-60.svg',
  THEME + '/assets/images/products/l3-66.svg',
  THEME + '/assets/images/products/l3-70.svg',
  THEME + '/assets/images/products/l3-74.svg',
  THEME + '/assets/images/products/l3-generic.svg'
];

function offlineHtml() {
  return '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="utf-8">' +
    '<meta name="viewport" content="width=device-width, initial-scale=1">' +
    '<meta name="theme-color" content="#0A8518"><title>اتصال اینترنت قطع است | باتری نیرومند</title>' +
    '<style>body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#FBFCFC;color:#0A0912;font-family:Tahoma,"Segoe UI",sans-serif;padding:24px}' +
    '.box{max-width:420px;width:100%;background:#fff;border-radius:24px;padding:36px 28px;text-align:center;box-shadow:0 18px 50px -20px rgba(10,9,18,.25)}' +
    '.mark{width:76px;height:76px;margin:0 auto 18px;border-radius:22px;background:#39FF14;box-shadow:0 0 0 6px rgba(57,255,20,.18);display:flex;align-items:center;justify-content:center}' +
    '.mark svg{width:44px;height:44px;fill:#052E0B}h1{font-size:1.35rem;margin:0 0 10px}p{color:#6B6F76;line-height:1.9;margin:0 0 22px;font-size:.95rem}' +
    'button,a.btn{border:0;border-radius:999px;background:#0A0912;color:#fff;padding:12px 26px;font-family:inherit;font-size:.95rem;font-weight:700;cursor:pointer;text-decoration:none;display:inline-block}' +
    '</style></head><body><div class="box"><div class="mark"><svg viewBox="0 0 24 24"><path d="M13.5 2 5 13.2h5.2L9.6 22 19 10.3h-5.4z"/></svg></div>' +
    '<h1>اتصال اینترنت قطع است</h1><p>برای مشاهده صفحه‌های جدید یا ثبت سفارش به اینترنت متصل شوید. صفحه‌هایی که قبلاً باز کرده‌اید در حالت آفلاین در دسترس هستند.</p>' +
    '<button type="button" onclick="location.reload()">تلاش مجدد</button></div></body></html>';
}

function offlineResponse() {
  return new Response(offlineHtml(), {
    status: 503,
    statusText: 'Offline',
    headers: { 'Content-Type': 'text/html; charset=utf-8', 'Cache-Control': 'no-store' }
  });
}

self.addEventListener('install', function (event) {
  event.waitUntil(
    caches.open(SHELL_CACHE).then(function (cache) {
      return Promise.allSettled(
        PRECACHE_SHELL.map(function (url) {
          return cache.add(new Request(url, { cache: 'reload' }));
        })
      );
    }).then(function () {
      return self.skipWaiting();
    })
  );
});

self.addEventListener('activate', function (event) {
  event.waitUntil(
    caches.keys().then(function (keys) {
      return Promise.all(
        keys.filter(function (key) { return key.indexOf('nb-') === 0 && KEEP.indexOf(key) === -1; })
          .map(function (key) { return caches.delete(key); })
      );
    }).then(function () {
      return self.clients.claim();
    })
  );
});

self.addEventListener('message', function (event) {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
});

function isBypassed(url) {
  if (url.origin !== self.location.origin) return true;
  var p = url.pathname;
  if (p.indexOf('/wp-admin') === 0 || p.indexOf('/wp-login.php') === 0) return true;
  if (p.indexOf('/wp-json') === 0) return true;
  if (/(\/cart\/|\/checkout\/|\/my-account\/|woocommerce-cart|woocommerce-checkout|woocommerce-account)/.test(p)) return true;
  if (url.search && /(add-to-cart=|wc-ajax=|remove_item=|undo_item=|removed_item=|nb_pwa=)/.test(url.search)) return true;
  return false;
}

function isStaticAsset(url, request) {
  var p = url.pathname.toLowerCase();
  if (/\.(css|js|woff2?|ttf|otf|eot|svg|png|jpe?g|webp|avif|gif|ico|webmanifest)$/.test(p)) return true;
  return request.destination === 'style' || request.destination === 'script' || request.destination === 'font' || request.destination === 'image';
}

async function staleWhileRevalidate(request, cacheName) {
  var cache = await caches.open(cacheName);
  var cached = await cache.match(request);
  var network = fetch(request).then(function (response) {
    if (response && response.ok) {
      cache.put(request, response.clone());
    }
    return response;
  }).catch(function () { return null; });
  if (cached) return cached;
  var fresh = await network;
  return fresh || Response.error();
}

async function cacheFirst(request, cacheName) {
  var cache = await caches.open(cacheName);
  var cached = await cache.match(request);
  if (cached) return cached;
  var response = await fetch(request);
  if (response && response.ok) {
    cache.put(request, response.clone());
  }
  return response;
}

async function handleNavigation(request) {
  try {
    var response = await fetch(request);
    if (response && response.ok) {
      var cache = await caches.open(SHELL_CACHE);
      cache.put(request, response.clone());
    }
    return response;
  } catch (e) {
    var cachedPage = await caches.match(request, { ignoreSearch: true });
    if (cachedPage) return cachedPage;
    var home = await caches.match('./');
    if (home) return home;
    return offlineResponse();
  }
}

self.addEventListener('fetch', function (event) {
  var request = event.request;
  if (request.method !== 'GET') return;

  var url;
  try {
    url = new URL(request.url);
  } catch (e) {
    return;
  }
  if (isBypassed(url)) return;

  if (request.mode === 'navigate') {
    event.respondWith(handleNavigation(request));
    return;
  }

  if (isStaticAsset(url, request)) {
    var isImage = request.destination === 'image' || /\.(svg|png|jpe?g|webp|avif|gif|ico)$/.test(url.pathname.toLowerCase());
    event.respondWith(
      cacheFirst(request, isImage ? IMG_CACHE : ASSET_CACHE).catch(function () {
        return staleWhileRevalidate(request, isImage ? IMG_CACHE : ASSET_CACHE);
      }).catch(function () {
        return Response.error();
      })
    );
    return;
  }

  if (url.pathname === '/manifest.webmanifest') {
    event.respondWith(staleWhileRevalidate(request, SHELL_CACHE));
  }
});

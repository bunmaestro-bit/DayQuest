/* Progressive Web App glue: registers the service worker, offers an "Install app" button
 * and tells the teacher when the connection drops. Everything is optional: if the browser
 * does not support it, the website works exactly as before. */
(function () {
  'use strict';

  var root = document.documentElement;
  var base = root.getAttribute('data-base') || '';        // e.g. "/dayquest" (set in header.php)

  /* ---- service worker ---- */
  if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1')) {
    window.addEventListener('load', function () {
      navigator.serviceWorker.register(base + '/sw.js', { scope: base + '/' }).catch(function () { /* not fatal */ });
    });
  }

  /* ---- install button ----
   * Shown only while the browser says the app can be installed. It is removed for good once the
   * app is installed / added to the home screen: right after install, whenever the page runs as
   * the installed app, and on later visits (remembered on this device). */
  var installBtn = document.getElementById('install-btn');
  var deferred = null;
  var KEY = 'dq_installed';

  function store(v) {
    try { if (v) localStorage.setItem(KEY, '1'); else localStorage.removeItem(KEY); } catch (e) { /* storage blocked */ }
  }
  function wasInstalled() { try { return localStorage.getItem(KEY) === '1'; } catch (e) { return false; } }
  function runsAsApp() {
    return (window.matchMedia && (matchMedia('(display-mode: standalone)').matches ||
                                  matchMedia('(display-mode: fullscreen)').matches ||
                                  matchMedia('(display-mode: minimal-ui)').matches)) ||
           navigator.standalone === true;                       // iOS "Add to Home Screen"
  }
  function hideInstall() { deferred = null; if (installBtn) { installBtn.hidden = true; installBtn.style.display = 'none'; } }
  function showInstall() { if (installBtn) { installBtn.style.display = ''; installBtn.hidden = false; } }
  function markInstalled() { store(true); hideInstall(); }

  if (runsAsApp()) markInstalled();                              // opened from the home screen

  window.addEventListener('beforeinstallprompt', function (e) {
    e.preventDefault();
    if (runsAsApp()) { markInstalled(); return; }
    deferred = e;
    if (!wasInstalled()) { showInstall(); return; }
    // We remember installing, but the browser offers installation again: it may have been uninstalled.
    if (navigator.getInstalledRelatedApps) {
      navigator.getInstalledRelatedApps().then(function (apps) {
        if (apps && apps.length) hideInstall(); else { store(false); showInstall(); }
      }).catch(function () { store(false); showInstall(); });
    } else {
      store(false); showInstall();
    }
  });

  if (installBtn) {
    installBtn.addEventListener('click', function () {
      if (!deferred) return;
      var d = deferred;
      d.prompt();
      d.userChoice.then(function (choice) {
        deferred = null;
        if (choice && choice.outcome === 'accepted') markInstalled(); else hideInstall();
      });
    });
  }
  window.addEventListener('appinstalled', markInstalled);        // installed from the browser's own menu too

  // Installed while this tab is open, or the app window switches into app mode
  if (window.matchMedia) {
    var mq = matchMedia('(display-mode: standalone)');
    var onMode = function (ev) { if (ev.matches) markInstalled(); };
    if (mq.addEventListener) mq.addEventListener('change', onMode); else if (mq.addListener) mq.addListener(onMode);
  }

  /* ---- online / offline notice ---- */
  var bar = document.getElementById('offline-bar');
  function sync() { if (bar) bar.hidden = navigator.onLine !== false; }
  window.addEventListener('online', sync);
  window.addEventListener('offline', sync);
  sync();
})();

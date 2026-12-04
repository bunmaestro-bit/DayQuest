/* Shared helpers for the in-browser lessons and games. */
(function () {
  'use strict';

  // Same six shapes as the Android app (viewBox 0 0 100 100).
  var SHAPES = {
    Circle:   '<circle cx="50" cy="50" r="46"/>',
    Square:   '<rect x="6" y="6" width="88" height="88" rx="6"/>',
    Triangle: '<path d="M50 6 L94 90 L6 90 Z"/>',
    Diamond:  '<path d="M50 4 L96 50 L50 96 L4 50 Z"/>',
    Star:     '<path d="M50 6 L60.58 37.44 L93.75 37.79 L67.12 57.56 L77.04 89.21 L50 70 L22.96 89.21 L32.88 57.56 L6.25 37.79 L39.42 37.44 Z"/>',
    Oval:     '<ellipse cx="50" cy="50" rx="46" ry="30"/>',
    Pentagon: '<path d="M50 4 L93.7 35.8 L77 87.2 L23 87.2 L6.3 35.8 Z"/>',
    Hexagon:  '<path d="M50 4 L90 27 L90 73 L50 96 L10 73 L10 27 Z"/>',
    Heart:    '<path d="M50 90 C20 68 4 50 4 32 C4 14 18 4 32 4 C42 4 48 10 50 16 C52 10 58 4 68 4 C82 4 96 14 96 32 C96 50 80 68 50 90 Z"/>'
  };

  function shapeSvg(name, color, size) {
    return '<svg viewBox="0 0 100 100" width="' + size + '" height="' + size + '" aria-hidden="true" fill="' +
      color + '">' + (SHAPES[name] || SHAPES.Circle) + '</svg>';
  }

  function circleSvg(color, size) {
    return '<svg viewBox="0 0 100 100" width="' + size + '" height="' + size + '" aria-hidden="true">' +
      '<circle cx="50" cy="50" r="46" fill="' + color + '"/>' +
      '<circle cx="50" cy="50" r="46" fill="none" stroke="rgba(0,0,0,.12)" stroke-width="4"/></svg>';
  }

  // A friendly paint splash for the colors lesson.
  function splashSvg(color, size) {
    return '<svg viewBox="0 0 100 100" width="' + size + '" height="' + size + '" aria-hidden="true" fill="' + color + '">' +
      '<path d="M50 8 C58 8 62 18 70 20 C80 22 92 26 90 38 C88 48 96 52 92 62 C88 74 76 72 70 80 ' +
      'C64 90 56 94 48 90 C40 86 34 92 26 86 C16 78 22 68 14 60 C6 52 10 42 16 36 C22 28 20 18 32 14 C40 11 44 8 50 8 Z"/>' +
      '<circle cx="92" cy="14" r="5"/><circle cx="8" cy="86" r="4"/><circle cx="84" cy="90" r="3"/></svg>';
  }

  function shuffle(list) {
    var a = list.slice();
    for (var i = a.length - 1; i > 0; i--) {
      var j = Math.floor(Math.random() * (i + 1));
      var t = a[i]; a[i] = a[j]; a[j] = t;
    }
    return a;
  }

  // Voices come with the device or browser and are only known by name, so list the female
  // English ones, best first. "Ana" (Microsoft Edge) is a young girl's voice.
  var GIRL_VOICES = [/\bana\b.*(online|natural)/i, /\b(jenny|aria)\b/i, /google us english/i, /\bsamantha\b/i,
    /\bzira\b/i, /google uk english female/i, /\b(karen|moira|tessa|victoria|hazel|susan|libby|sonia|michelle|emma|ava)\b/i, /female/i];

  function girlVoice() {
    var voices = window.speechSynthesis.getVoices().filter(function (v) { return /^en([-_]|$)/i.test(v.lang); });
    for (var i = 0; i < GIRL_VOICES.length; i++) {
      for (var k = 0; k < voices.length; k++) {
        if (GIRL_VOICES[i].test(voices[k].name)) return voices[k];
      }
    }
    return null;
  }
  if ('speechSynthesis' in window) window.speechSynthesis.getVoices();     // starts loading the list

  function speak(text) {
    if (!('speechSynthesis' in window)) return;
    try {
      window.speechSynthesis.cancel();
      var u = new SpeechSynthesisUtterance(text);
      u.lang = 'en-US';
      u.rate = 0.9;
      var voice = girlVoice();
      if (voice) { u.voice = voice; u.lang = voice.lang; }
      // Ana already sounds young. Other voices are raised to sound more like a girl.
      u.pitch = voice && /\bana\b/i.test(voice.name) ? 1.1 : 1.35;
      window.speechSynthesis.speak(u);
    } catch (e) { /* speech is a bonus, never fatal */ }
  }

  // Small per-device preferences (e.g. "read aloud automatically"); never fatal if storage is blocked.
  var prefs = {
    get: function (key, fallback) {
      try { var v = window.localStorage.getItem('dq_' + key); return v === null ? fallback : v; } catch (e) { return fallback; }
    },
    set: function (key, value) {
      try { window.localStorage.setItem('dq_' + key, String(value)); } catch (e) { /* storage blocked */ }
    }
  };

  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  // Reads the JSON answer even if a host adds its own text before or after it.
  function readReply(text, status) {
    var start = text.indexOf('{"ok"');
    for (var end = text.lastIndexOf('}'); start >= 0 && end > start; end = text.lastIndexOf('}', end - 1)) {
      try { return JSON.parse(text.slice(start, end + 1)); } catch (e) { /* try a shorter piece */ }
    }
    return { ok: false, error: 'The server sent an unexpected reply (code ' + status + '). Reload the page and try again.' };
  }

  // Saves with an ordinary form post (see pages/save.php). cfg needs saveUrl and csrf.
  function save(cfg, fields, retried) {
    var body = new URLSearchParams(fields);
    body.set('csrf', cfg.csrf);
    return fetch(cfg.saveUrl, { method: 'POST', credentials: 'same-origin', body: body }).then(function (r) {
      return r.text().then(function (text) { return readReply(text, r.status); });
    }).then(function (data) {
      if (!data.ok && data.csrf && !retried) { cfg.csrf = data.csrf; return save(cfg, fields, true); }
      return data;
    });
  }

  window.DQ = window.DQ || {};
  var shared = { prefs: prefs, shapeSvg: shapeSvg, circleSvg: circleSvg, splashSvg: splashSvg, shuffle: shuffle, speak: speak, esc: esc, save: save };
  for (var k in shared) { if (Object.prototype.hasOwnProperty.call(shared, k)) window.DQ[k] = shared[k]; }
})();

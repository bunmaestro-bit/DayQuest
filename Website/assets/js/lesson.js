/* Interactive lesson: grid of cards -> big detail view with Previous / Next. */
(function () {
  'use strict';
  var cfg = JSON.parse(document.getElementById('lesson-config').textContent);
  var items = cfg.items;
  var learned = {};
  cfg.learned.forEach(function (p) { learned[p] = true; });

  var LETTER_EMOJI = ['🍎','⚽','🐱','🐶','🐘','🐟','🐐','🎩','🍦','🧃','🪁','🦁','🌙','🪺','🍊','🐷','👑','🐰','☀️','🐯','☂️','🚐','🐳','🎶','🪀','🦓'];

  var grid = document.getElementById('lesson-grid');
  var overlay = document.getElementById('lesson-overlay');
  var visual = document.getElementById('detail-visual');
  var nameEl = document.getElementById('detail-name');
  var capEl = document.getElementById('detail-caption');
  var prev = document.getElementById('detail-prev');
  var next = document.getElementById('detail-next');
  var progress = document.getElementById('lesson-progress');
  var current = -1;
  var lastTrigger = null;

  function cardFace(i, size) {
    var it = items[i];
    switch (cfg.code) {
      case 'colors':  return DQ.circleSvg(it.detail, size);
      case 'shapes':  return DQ.shapeSvg(it.label, it.detail, size);
      default:        return '<span class="big-text">' + DQ.esc(it.label) + '</span>';
    }
  }

  function bigFace(i) {
    var it = items[i];
    switch (cfg.code) {
      case 'colors':  return DQ.splashSvg(it.detail, 220);
      case 'shapes':  return DQ.shapeSvg(it.label, it.detail, 220);
      case 'letters': return '<span class="huge-text">' + DQ.esc(it.label) + '</span><span class="emoji-big">' + (LETTER_EMOJI[i] || '') + '</span>';
      case 'numbers':
        var dots = '';
        for (var d = 0; d < i + 1; d++) dots += '<span class="count-dot"></span>';
        return '<span class="huge-text">' + DQ.esc(it.label) + '</span><span class="count-dots">' + dots + '</span>';
    }
    return '';
  }

  function spokenText(i) {
    var it = items[i];
    if (cfg.code === 'letters') return it.label + ' is for ' + it.detail;
    if (cfg.code === 'numbers') return it.detail;
    return it.label;
  }

  function updateProgress() {
    var n = Object.keys(learned).length;
    progress.textContent = n + ' / ' + items.length + ' learned';
    progress.classList.toggle('done', n === items.length);
  }

  function buildGrid() {
    grid.innerHTML = '';
    items.forEach(function (it, i) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'lesson-cell';
      b.setAttribute('aria-label', it.label + (cfg.code === 'letters' || cfg.code === 'numbers' ? ', ' + it.detail : ''));
      b.innerHTML = '<span class="cell-face">' + cardFace(i, 56) + '</span>' +
        (cfg.code === 'colors' || cfg.code === 'shapes' ? '<span class="cell-label">' + DQ.esc(it.label) + '</span>' : '') +
        '<span class="tick" aria-hidden="true">✓</span>';
      b.classList.toggle('is-learned', !!learned[i + 1]);
      b.addEventListener('click', function () { lastTrigger = b; open(i); });
      grid.appendChild(b);
    });
  }

  function markLearned(i) {
    var pos = i + 1;
    if (learned[pos]) return;
    learned[pos] = true;
    grid.children[i].classList.add('is-learned');
    updateProgress();
    if (cfg.learnerId) {
      DQ.save(cfg, { kind: 'lesson', learner_id: cfg.learnerId, lesson: cfg.code, position: pos })
        .then(function (r) {
          if (!r.ok) {
            // Do not claim it was saved if the server said no.
            delete learned[pos];
            grid.children[i].classList.remove('is-learned');
            updateProgress();
          }
        })
        .catch(function () { /* offline: keep the on-screen tick, it just will not persist */ });
    }
  }

  function render(i) {
    current = i;
    visual.innerHTML = bigFace(i);
    nameEl.textContent = items[i].label;
    capEl.textContent = (cfg.code === 'letters' || cfg.code === 'numbers') ? items[i].detail : '';
    prev.disabled = i === 0;
    next.disabled = i === items.length - 1;
    markLearned(i);
  }

  function open(i) {
    render(i);
    overlay.hidden = false;
    document.body.classList.add('no-scroll');
    document.getElementById('detail-close').focus();
    DQ.speak(spokenText(i));
  }

  function close() {
    overlay.hidden = true;
    document.body.classList.remove('no-scroll');
    if (window.speechSynthesis) window.speechSynthesis.cancel();
    if (lastTrigger) lastTrigger.focus();
  }

  function go(delta) {
    var n = current + delta;
    if (n < 0 || n >= items.length) return;
    render(n);
    DQ.speak(spokenText(n));
  }

  document.getElementById('detail-close').addEventListener('click', close);
  prev.addEventListener('click', function () { go(-1); });
  next.addEventListener('click', function () { go(1); });
  document.getElementById('detail-speak').addEventListener('click', function () { DQ.speak(spokenText(current)); });
  overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
  document.addEventListener('keydown', function (e) {
    if (overlay.hidden) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowLeft') go(-1);
    else if (e.key === 'ArrowRight') go(1);
  });

  buildGrid();
  updateProgress();
})();

/* The four DayQuest mini-games, played in the browser. Same questions and
   five-round structure as the Android app; answer positions are shuffled.
   Letter Match and Counting Quest accept spoken answers (voice.js);
   Shape Hunt and Color Pop have the Owl Helper (owl.js). */
(function () {
  'use strict';
  var cfg = JSON.parse(document.getElementById('game-config').textContent);
  var stage = document.getElementById('game-stage');

  // Words that count as saying each answer aloud (see voice.js).
  var LETTER_SAY = {
    A: ['a', 'ay'], B: ['b', 'be', 'bee'], C: ['c', 'see', 'sea'], D: ['d', 'dee'], E: ['e', 'ee'], F: ['f', 'ef'],
    G: ['g', 'gee'], H: ['h', 'aitch'], I: ['i', 'eye'], J: ['j', 'jay'], K: ['k', 'kay'], L: ['l', 'el'],
    M: ['m', 'em'], N: ['n', 'en'], O: ['o', 'oh'], P: ['p', 'pea', 'pee'], Q: ['q', 'queue', 'cue'], R: ['r', 'are'],
    S: ['s', 'ess', 'es'], T: ['t', 'tea', 'tee'], U: ['u', 'you'], V: ['v', 'vee'], W: ['w'], Y: ['y', 'why'], Z: ['z', 'zee', 'zed']
  };

  /* ---------- question decks: shuffled order, and no repeats until the pool is used up ----------
     Every game has a pool of items bigger than one play (5 rounds). Items are dealt in random
     order, and the ones already shown to this learner on this device are remembered, so
     "Try again" and later plays bring new questions. Only when every item has been seen does
     the history reset (and the items just dealt are never repeated straight away). */
  function historyKey() { return 'seen_' + cfg.game + '_' + (cfg.learnerId || 'practice'); }

  function readSeen() {
    try { var v = JSON.parse(DQ.prefs.get(historyKey(), '[]')); return Array.isArray(v) ? v : []; } catch (e) { return []; }
  }

  function deal(pool, count) {
    var seen = readSeen();
    var fresh = DQ.shuffle(pool.filter(function (it) { return seen.indexOf(it.id) < 0; }));
    var picked = fresh.slice(0, count);
    if (picked.length < count) {
      // Every item has been seen: start a new cycle, topping up with items not just dealt.
      var ids = idsOf(picked);
      var rest = DQ.shuffle(pool.filter(function (it) { return ids.indexOf(it.id) < 0; }));
      picked = picked.concat(rest.slice(0, count - picked.length));
      seen = picked.slice(ids.length).map(function (it) { return it.id; });   // new cycle starts with the top-ups
    } else {
      seen = seen.concat(idsOf(picked));
    }
    DQ.prefs.set(historyKey(), JSON.stringify(seen));
    return DQ.shuffle(picked);                       // random order of the rounds as well
  }
  function idsOf(list) { return list.map(function (it) { return it.id; }); }

  function others(pool, item, n) {
    return DQ.shuffle(pool.filter(function (x) { return x.id !== item.id; })).slice(0, n);
  }

  /* Each game: pool of items + question(item, pool) -> { prompt, display?, options:[...] } */
  var GAMES = {
    LetterMatch: (function () {
      var raw = [
        ['A', 'Apple', '🍎'], ['B', 'Ball', '⚽'], ['C', 'Cat', '🐱'], ['D', 'Dog', '🐶'], ['E', 'Elephant', '🐘'],
        ['F', 'Fish', '🐟'], ['G', 'Grapes', '🍇'], ['H', 'Hat', '🎩'], ['I', 'Ice cream', '🍦'], ['J', 'Juice', '🧃'],
        ['K', 'Kite', '🪁'], ['L', 'Lion', '🦁'], ['M', 'Moon', '🌙'], ['N', 'Nest', '🪺'], ['O', 'Orange', '🍊'],
        ['P', 'Pizza', '🍕'], ['Q', 'Queen', '👑'], ['R', 'Rainbow', '🌈'], ['S', 'Sun', '☀️'], ['T', 'Tree', '🌳'],
        ['U', 'Umbrella', '☂️'], ['V', 'Van', '🚐'], ['W', 'Watch', '⌚'], ['Y', 'Yo-yo', '🪀'], ['Z', 'Zebra', '🦓']
      ];
      var pool = raw.map(function (r) { return { id: r[0], letter: r[0], word: r[1], emoji: r[2] }; });
      return {
        mascot: '🦉', columns: 2, kind: 'text', pool: pool,
        question: function (it) {
          var opts = [it].concat(others(pool, it, 3));
          return {
            prompt: 'Which letter is for ' + it.word + '?',
            display: it.emoji + '<br>' + DQ.esc(it.word), displaySize: 'md',
            options: DQ.shuffle(opts).map(function (o) { return { text: o.letter, say: LETTER_SAY[o.letter] || [o.letter.toLowerCase()], correct: o.id === it.id }; })
          };
        }
      };
    })(),
    CountingQuest: (function () {
      var pool = [];
      for (var n = 1; n <= 10; n++) pool.push({ id: String(n), n: n });
      return {
        mascot: '🦉', columns: 4, kind: 'text', pool: pool,
        question: function (it) {
          var opts = [it].concat(others(pool, it, 3));
          return {
            prompt: 'How many little ducks do you see?',
            display: new Array(it.n + 1).join('🦆 ').trim(), displaySize: 'sm',
            options: DQ.shuffle(opts).map(function (o) { return { text: String(o.n), say: [String(o.n)], correct: o.id === it.id }; })
          };
        }
      };
    })(),
    ShapeHunt: (function () {
      var raw = [['Circle', '#E8362E'], ['Square', '#2255DD'], ['Triangle', '#F4C430'], ['Star', '#8E44AD'], ['Diamond', '#3FA34D'],
                 ['Heart', '#F0932B'], ['Oval', '#E8362E'], ['Pentagon', '#2255DD'], ['Hexagon', '#8E44AD']];
      var pool = raw.map(function (r) { return { id: r[0], name: r[0], hex: r[1] }; });
      return {
        mascot: '🦉', columns: 2, kind: 'visual', pool: pool, owl: true,
        question: function (it) {
          var opts = [it].concat(others(pool, it, 3));
          return {
            prompt: 'Find the ' + it.name + '!',
            options: DQ.shuffle(opts).map(function (o) {
              return { html: DQ.shapeSvg(o.name, o.hex, 72), label: o.name, correct: o.id === it.id };
            })
          };
        }
      };
    })(),
    ColorPop: (function () {
      var raw = [['Green', '#3FA34D'], ['Red', '#E8362E'], ['Blue', '#2255DD'], ['Yellow', '#F4C430'], ['Purple', '#8E44AD'],
                 ['Orange', '#F0932B'], ['Pink', '#FF7EB6']];
      var pool = raw.map(function (r) { return { id: r[0], name: r[0], hex: r[1] }; });
      return {
        mascot: '🦉', columns: 2, kind: 'visual', pool: pool, owl: true,
        question: function (it) {
          var opts = [it].concat(others(pool, it, 3));
          return {
            prompt: 'Tap the ' + it.name + ' circle!',
            options: DQ.shuffle(opts).map(function (o) {
              return { html: DQ.circleSvg(o.hex, 80), label: o.name, correct: o.id === it.id };
            })
          };
        }
      };
    })()
  };

  if (!GAMES[cfg.game]) { stage.textContent = 'Unknown game.'; return; }
  var game = GAMES[cfg.game];
  var round, score, locked, runStars, deck, playId;
  var listener = null;                       // active speech-recognition session, if any
  var autoRead = DQ.prefs.get('autoread', '0') === '1';

  function start() {
    stopListening();
    playId = Date.now().toString(36) + Math.random().toString(36).slice(2, 10);
    round = 0; score = 0; locked = false; runStars = 0;
    deck = deal(game.pool, cfg.rounds);          // fresh, shuffled questions every play
    showQuestion();
  }

  function starsText() { return '⭐ ' + (cfg.baseStars + runStars); }

  function showQuestion() {
    var q = game.question(deck[round]);
    locked = false;
    var html = '<div class="game-top"><span class="mascot" aria-hidden="true">' + game.mascot + '</span>' +
      '<div><h1>' + DQ.esc(cfg.title) + '</h1><small>Round ' + (round + 1) + ' of ' + cfg.rounds + '</small></div>' +
      '<span class="star-count" id="star-count">' + starsText() + '</span></div>' +
      '<div class="bar" aria-hidden="true"><i style="width:' + (round / cfg.rounds * 100) + '%"></i></div>' +
      '<h2 class="question">' + DQ.esc(q.prompt) + '</h2>';
    if (q.display) html += '<div class="display-card ' + q.displaySize + '">' + q.display + '</div>';
    html += '<div class="answers cols-' + game.columns + '" id="answers">';
    q.options.forEach(function (o, i) {
      var inner = game.kind === 'text' ? DQ.esc(o.text) : o.html;
      var label = game.kind === 'text' ? o.text : o.label;
      html += '<button type="button" class="answer ' + (game.kind === 'text' ? 'pal' + (i % 4) : 'vis') +
        '" data-i="' + i + '" aria-label="' + DQ.esc(label) + '">' + inner + '</button>';
    });
    html += '</div>';
    html += '<div class="voice-bar">' +
      '<button type="button" class="btn btn-ghost btn-small" id="hear-q">🔊 Hear the question</button>' +
      (!game.owl && DQ.voice && DQ.voice.supported ? '<button type="button" class="btn btn-small say-owl" id="say-a" aria-pressed="false">' + micLabel(false) + '</button>' : '') +
      (game.owl ? '<button type="button" class="btn btn-small" id="owl-help">🦉 Ask the Owl</button>' : '') +
      '<label class="voice-auto"><input type="checkbox" id="auto-read"' + (autoRead ? ' checked' : '') + '> Read aloud automatically</label>' +
      '</div><p class="voice-status" id="voice-status" role="status" aria-live="polite"></p>' +
      (game.owl ? '<p class="owl-says" id="owl-says" role="status" aria-live="polite" hidden></p>' : '');
    stage.innerHTML = html;

    var buttons = stage.querySelectorAll('.answer');
    Array.prototype.forEach.call(buttons, function (btn) {
      btn.addEventListener('click', function () { stopListening(); answer(btn, q.options[+btn.dataset.i].correct, q.options, buttons); });
    });
    wireVoice(q, buttons);
    if (game.owl) {
      DQ.owl.attach({ button: document.getElementById('owl-help'), box: document.getElementById('owl-says'),
        answer: deck[round].name, options: q.options, buttons: buttons, speak: DQ.speak });
    }
    if (autoRead) setTimeout(function () { DQ.speak(q.prompt); }, 300);
  }

  /* ---------- voice: hear the question, say the answer ---------- */
  function optionWord(o) { return o.text !== undefined ? o.text : o.label; }

  function setStatus(msg) {
    var el = document.getElementById('voice-status');
    if (el) el.textContent = msg;
  }

  // The owl on the microphone button (it moves; see .say-owl in play.css).
  function micLabel(listening) {
    return '<span class="say-owl-bird" aria-hidden="true">🦉</span><span>' +
      (listening ? 'Stop listening' : 'Say your answer to the owl') + '</span>';
  }

  function stopListening() {
    if (listener) { listener.stop(); listener = null; }
    var mic = document.getElementById('say-a');
    if (mic) { mic.innerHTML = micLabel(false); mic.setAttribute('aria-pressed', 'false'); }
  }

  function wireVoice(q, buttons) {
    document.getElementById('hear-q').addEventListener('click', function () { DQ.speak(q.prompt); });
    document.getElementById('auto-read').addEventListener('change', function (e) {
      autoRead = e.target.checked;
      DQ.prefs.set('autoread', autoRead ? '1' : '0');
      if (autoRead) DQ.speak(q.prompt);
    });

    var mic = document.getElementById('say-a');
    if (!mic) return;
    mic.addEventListener('click', function () {
      if (locked) return;
      if (listener) { stopListening(); setStatus(''); return; }
      if (window.speechSynthesis) window.speechSynthesis.cancel();   // do not hear ourselves
      mic.innerHTML = micLabel(true);
      mic.setAttribute('aria-pressed', 'true');
      listener = DQ.voice.listen({
        onStart: function () { setStatus('Listening… say your answer now.'); },
        onResult: function (list) {
          listener = null; stopListening();
          var m = DQ.voice.match(list, q.options);
          if (m.index >= 0) {
            setStatus('I heard “' + m.heard + '”.');
            buttons[m.index].click();
          } else if (m.ambiguous) {
            setStatus('I heard “' + m.heard + '”, which could be two answers. Say just one, or tap it.');
          } else {
            setStatus('I heard “' + m.heard + '”. That is not one of the answers. Try again or tap one.');
          }
        },
        onError: function (code) { listener = null; stopListening(); setStatus(DQ.voice.explain(code)); },
        onEnd: function () { listener = null; stopListening(); }
      });
    });
  }

  function answer(btn, correct, options, buttons) {
    if (locked) return;
    locked = true;
    if (game.owl) {
      DQ.owl.stop();
      var help = document.getElementById('owl-help');
      help.disabled = true; help.classList.remove('nudge');
    }
    btn.classList.add(correct ? 'right' : 'wrong');
    if (autoRead) {
      var right = options.filter(function (o) { return o.correct; })[0];
      DQ.speak(correct ? 'Great job!' : 'Not quite. The answer is ' + optionWord(right));
    }
    if (!correct) {
      // Gently show the right one too, so the learner sees the answer.
      options.forEach(function (o, i) { if (o.correct) buttons[i].classList.add('reveal'); });
    } else {
      score++; runStars++;
      document.getElementById('star-count').textContent = starsText();
    }
    setTimeout(function () {
      round++;
      if (round >= cfg.rounds) finish(); else showQuestion();
    }, correct ? 550 : 1000);
  }

  function finish() {
    var good = score >= Math.ceil(cfg.rounds * 0.8);
    var starRow = '';
    for (var i = 0; i < cfg.rounds; i++) starRow += i < score ? '⭐' : '☆';
    stage.innerHTML =
      '<div class="result-card"><div class="mascot big" aria-hidden="true">' + (good ? '🎉' : '🦉') + '</div>' +
      (cfg.learnerName ? '<p class="who">' + DQ.esc(cfg.learnerName) + '</p>' : '') +
      '<h1>You Scored ' + score + '/' + cfg.rounds + '</h1>' +
      '<p class="stars-row" aria-hidden="true">' + starRow + '</p>' +
      '<p>' + (good ? 'Excellent work! Keep learning and playing!' : "You're making progress. Try again and practice!") + '</p>' +
      '<p class="save-note" id="save-note"></p>' +
      '<div class="result-actions"><button type="button" class="btn" id="again">Try again</button>' +
      '<a class="btn btn-ghost" href="' + DQ.esc(cfg.backUrl) + '">Back to activities</a></div></div>';
    document.getElementById('again').addEventListener('click', start);
    if (autoRead) DQ.speak('You scored ' + score + ' out of ' + cfg.rounds);
    save();
  }

  function save() {
    var note = document.getElementById('save-note');
    if (!cfg.learnerId) { note.textContent = 'Practice mode: this score was not saved.'; return; }
    note.textContent = 'Saving…';
    note.className = 'save-note';
    var earned = runStars;
    DQ.save(cfg, { kind: 'score', play_id: playId, learner_id: cfg.learnerId, game: cfg.game, score: score, total: cfg.rounds })
      .then(function (r) {
        if (r.ok) {
          cfg.baseStars += earned;
          note.textContent = '✓ Saved for ' + (cfg.learnerName || 'this learner') + '.';
          note.className = 'save-note ok';
        } else {
          failedSave(note, r.error);
        }
      })
      .catch(function () { failedSave(note, 'Could not reach the server.'); });
  }

  function failedSave(note, msg) {
    note.className = 'save-note bad';
    note.innerHTML = DQ.esc(msg || 'Could not save.') + ' <button type="button" class="link-danger" id="retry-save">Try saving again</button>';
    var retry = note.querySelector('#retry-save');
    retry.addEventListener('click', save);
  }

  window.addEventListener('pagehide', function () {
    stopListening();
    if (window.speechSynthesis) window.speechSynthesis.cancel();
  });

  start();
})();

/* DayQuest voice helpers: speech RECOGNITION for spoken answers (Web Speech API).
 * Text-to-speech lives in common.js (DQ.speak). Works in Chrome, Edge and Safari; browsers
 * without SpeechRecognition (e.g. Firefox) simply do not show the microphone button.
 * Needs HTTPS (or localhost) and the user's permission to use the microphone.
 * The matching logic is plain JavaScript so it can be unit-tested with Node (tests/voice-match.test.js).
 */
(function (root) {
  'use strict';

  var SR = root.SpeechRecognition || root.webkitSpeechRecognition || null;

  // Spoken number words -> digits (the Counting game uses digits).
  var NUMBER_WORDS = {
    zero: '0', one: '1', two: '2', three: '3', four: '4', five: '5',
    six: '6', seven: '7', eight: '8', nine: '9', ten: '10'
  };
  // Sound-alikes that browsers often return for short answers; only trusted in 1-2 word replies.
  var HOMOPHONES = { won: '1', to: '2', too: '2', tree: '3', for: '4', fore: '4', ate: '8' };

  /** "It's the BLUE one!" -> ['its','the','blue','one'], number words turned into digits. */
  function normalize(text) {
    var tokens = String(text || '').toLowerCase().replace(/['’]/g, '').replace(/[^a-z0-9\s]/g, ' ')
      .split(/\s+/).filter(Boolean);
    var short = tokens.length <= 2;
    return tokens.map(function (t) {
      if (NUMBER_WORDS[t] !== undefined) return NUMBER_WORDS[t];
      if (short && HOMOPHONES[t] !== undefined) return HOMOPHONES[t];
      return t;
    });
  }

  /** Does the whole-word phrase `alias` occur in the token list? */
  function hasPhrase(tokens, alias) {
    var a = normalize(alias).join(' ');
    return a !== '' && (' ' + tokens.join(' ') + ' ').indexOf(' ' + a + ' ') !== -1;
  }

  /**
   * Pick the answer a child said.
   * @param {string[]} transcripts  alternatives from the recogniser, best first
   * @param {{say:string[]}[]} options  each option lists the words that mean it
   * @returns {{index:number, ambiguous:boolean, heard:string}}  index -1 when nothing matched
   */
  function match(transcripts, options) {
    var ambiguous = false;
    for (var t = 0; t < transcripts.length; t++) {
      var tokens = normalize(transcripts[t]);
      var hits = [];
      for (var i = 0; i < options.length; i++) {
        var say = options[i].say || [];
        for (var k = 0; k < say.length; k++) {
          if (hasPhrase(tokens, say[k])) { hits.push(i); break; }
        }
      }
      if (hits.length === 1) return { index: hits[0], ambiguous: false, heard: transcripts[t] };
      if (hits.length > 1) ambiguous = true;
    }
    return { index: -1, ambiguous: ambiguous, heard: transcripts[0] || '' };
  }

  /** Friendly, child-and-teacher-readable text for each recogniser error. */
  function explain(code) {
    switch (code) {
      case 'not-allowed':
      case 'service-not-allowed':
        return 'The microphone is blocked. Allow it in the browser address bar, or tap an answer instead.';
      case 'no-speech':
        return "I didn't hear anything. Tap the microphone and try again.";
      case 'audio-capture':
        return 'No microphone was found on this device.';
      case 'network':
        return 'Voice needs an internet connection. Tap an answer instead.';
      case 'aborted':
        return '';
      default:
        return "Sorry, I couldn't listen just now. Tap an answer instead.";
    }
  }

  /**
   * Listen once. opts: { lang, onStart, onResult(list), onError(code), onEnd }.
   * Returns { stop() }.
   */
  function listen(opts) {
    var finished = false;
    var rec = new SR();
    rec.lang = opts.lang || 'en-US';
    rec.interimResults = false;
    rec.continuous = false;
    rec.maxAlternatives = 5;
    rec.onstart = function () { if (opts.onStart) opts.onStart(); };
    rec.onresult = function (e) {
      finished = true;
      var res = e.results[0], list = [];
      for (var i = 0; i < res.length; i++) list.push(res[i].transcript);
      if (opts.onResult) opts.onResult(list);
    };
    rec.onerror = function (e) {
      finished = true;
      if (opts.onError) opts.onError(e.error);
    };
    rec.onend = function () {
      if (!finished && opts.onError) opts.onError('no-speech');
      finished = true;
      if (opts.onEnd) opts.onEnd();
    };
    try { rec.start(); } catch (err) { finished = true; if (opts.onError) opts.onError('start-failed'); if (opts.onEnd) opts.onEnd(); }
    return { stop: function () { try { rec.abort(); } catch (err) { /* already stopped */ } } };
  }

  var api = { supported: !!SR, normalize: normalize, match: match, explain: explain, listen: listen };
  if (typeof module !== 'undefined' && module.exports) module.exports = api;
  root.DQ = root.DQ || {};
  root.DQ.voice = api;
})(typeof window !== 'undefined' ? window : globalThis);

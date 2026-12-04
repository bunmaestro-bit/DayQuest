/* DayQuest Owl Helper (Shape Hunt and Color Pop).
 * First tap: the owl says a clue. Next taps: it takes away one wrong choice, until two are left.
 * The clues are written below and the choice to remove is picked at random; nothing is sent anywhere.
 */
(function (root) {
  'use strict';
  var CLUES = {
    Red: 'Look for the color of a ripe strawberry.',
    Blue: 'Look for the color of a clear sky.',
    Yellow: 'Look for the color of a ripe banana.',
    Green: 'Look for the color of fresh leaves.',
    Purple: 'Look for the color of grape candy.',
    Orange: 'Look for the color of a carrot.',
    Pink: 'Look for the color of bubble gum.',
    Circle: 'Look for a round shape, like a ball.',
    Square: 'Look for 4 sides that are all the same length.',
    Triangle: 'Look for a shape with 3 corners.',
    Star: 'Look for pointy tips, like a star in the night sky.',
    Diamond: 'Look for a shape like a kite, with a point at the top.',
    Heart: 'Look for the shape that means love.',
    Oval: 'Look for a stretched circle, like an egg.',
    Pentagon: 'Look for a shape with 5 sides.',
    Hexagon: 'Look for a shape with 6 sides, like a honeycomb.'
  };
  var NUDGE_MS = 8000;
  var timer = null;

  function stop() { clearTimeout(timer); timer = null; }

  /** opts: { button, box, answer, options, buttons, speak(text) } for one round. */
  function attach(opts) {
    stop();
    var used = 0;
    function say(text) {
      opts.box.textContent = '🦉 ' + text;
      opts.box.hidden = false;
      opts.speak(text);
    }
    // A child who is waiting gets a gentle wiggle on the owl button.
    timer = setTimeout(function () { opts.button.classList.add('nudge'); }, NUDGE_MS);

    opts.button.addEventListener('click', function () {
      stop();
      opts.button.classList.remove('nudge');
      if (used === 0) {
        say(CLUES[opts.answer] || 'Look for ' + opts.answer + '.');
        opts.button.textContent = '🦉 More help';
      } else {
        var wrong = [];
        opts.options.forEach(function (o, i) { if (!o.correct && !opts.buttons[i].disabled) wrong.push(i); });
        var gone = wrong[Math.floor(Math.random() * wrong.length)];
        opts.buttons[gone].disabled = true;
        opts.buttons[gone].classList.add('gone');
        say('It is not this one: ' + opts.options[gone].label + '. ' + (CLUES[opts.answer] || ''));
        if (wrong.length <= 2) opts.button.disabled = true;      // the answer and one other remain
      }
      used++;
    });
  }

  root.DQ = root.DQ || {};
  root.DQ.owl = { attach: attach, stop: stop };
})(window);

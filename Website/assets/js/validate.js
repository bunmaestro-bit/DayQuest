/* Client-side form validation, confirmation dialogs and small form helpers.
 *
 * Opt in with HTML attributes, no inline JavaScript needed:
 *   <form data-validate>                 turn on validation for this form
 *   <input data-label="Email" required data-type="email" data-minlength="6" data-match="#password">
 *   <input type="number" min="1" max="18" ...>            uses the native min / max
 *   <form data-confirm="Really delete?">                   asks before submitting
 *   <select data-autosubmit>                               submits its form when changed
 *   <input type="password" data-toggle>                    adds a Show / Hide button
 * The server repeats every check (includes/auth.php, includes/repository.php), so these
 * messages are only for quick, friendly feedback.
 */
(function () {
  'use strict';

  var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  /** Returns an error message for one field, or '' when it is fine. */
  function check(field) {
    var label = field.getAttribute('data-label') || field.name || 'This field';
    var value = field.value;
    var isNumber = field.type === 'number';
    if (!isNumber && field.type !== 'password') value = value.trim();

    if (field.required && value === '') {
      return field.tagName === 'SELECT' ? 'Choose ' + label.toLowerCase() + '.' : 'Enter ' + label.toLowerCase() + '.';
    }
    if (value === '') return '';

    if (field.getAttribute('data-type') === 'email' && !EMAIL.test(value)) {
      return 'Enter a valid email, like name@school.edu.';
    }
    var minLen = parseInt(field.getAttribute('data-minlength') || '0', 10);
    if (minLen && value.length < minLen) return label + ' needs at least ' + minLen + ' characters.';
    var maxLen = parseInt(field.getAttribute('maxlength') || '0', 10);
    if (maxLen && value.length > maxLen) return label + ' can have at most ' + maxLen + ' characters.';

    var matchSel = field.getAttribute('data-match');
    if (matchSel) {
      var other = field.form.querySelector(matchSel);
      if (other && other.value !== value) return 'The passwords do not match.';
    }
    if (isNumber) {
      var n = Number(value);
      var min = field.min !== '' ? Number(field.min) : null;
      var max = field.max !== '' ? Number(field.max) : null;
      if (isNaN(n) || value.indexOf('.') !== -1) return label + ' must be a whole number.';
      if (min !== null && max !== null && (n < min || n > max)) return label + ' must be between ' + min + ' and ' + max + '.';
      if (min !== null && n < min) return label + ' must be at least ' + min + '.';
      if (max !== null && n > max) return label + ' must be at most ' + max + '.';
    }
    return '';
  }

  function errorBox(field) {
    var id = 'err-' + (field.id || field.name);
    var box = document.getElementById(id);
    if (!box) {
      box = document.createElement('small');
      box.id = id;
      box.className = 'field-error';
      box.setAttribute('role', 'alert');
      var anchor = field.closest('.pw-wrap') || field;
      anchor.insertAdjacentElement('afterend', box);
    }
    return box;
  }

  function show(field, message) {
    var box = errorBox(field);
    box.textContent = message;
    if (message) {
      field.setAttribute('aria-invalid', 'true');
      field.setAttribute('aria-describedby', box.id);
    } else {
      field.removeAttribute('aria-invalid');
      field.removeAttribute('aria-describedby');
    }
  }

  function fieldsOf(form) {
    return Array.prototype.slice.call(form.querySelectorAll('input:not([type=hidden]), select, textarea'));
  }

  function setup(form) {
    var touched = new WeakSet();

    fieldsOf(form).forEach(function (f) {
      f.addEventListener('blur', function () { touched.add(f); show(f, check(f)); });
      f.addEventListener('input', function () {
        if (touched.has(f) || f.hasAttribute('aria-invalid')) show(f, check(f));
        // keep the "confirm password" message in step while typing the first one
        var dependants = form.querySelectorAll('[data-match="#' + f.id + '"]');
        Array.prototype.forEach.call(dependants, function (d) { if (touched.has(d) || d.value) show(d, check(d)); });
      });
    });

    form.addEventListener('submit', function (e) {
      var firstBad = null;
      fieldsOf(form).forEach(function (f) {
        var msg = check(f);
        touched.add(f);
        show(f, msg);
        if (msg && !firstBad) firstBad = f;
      });
      if (firstBad) {
        e.preventDefault();
        firstBad.focus();
        return;
      }
      lockSubmit(form);
    });
  }

  /** Stop double submits (and double-saved learners) while the server works. */
  function lockSubmit(form) {
    var btn = form.querySelector('button[type=submit], button:not([type])');
    if (!btn) return;
    btn.setAttribute('data-label-original', btn.textContent);
    btn.disabled = true;
    btn.textContent = 'Please wait…';
  }
  // Coming back with the Back button must not leave the button stuck.
  window.addEventListener('pageshow', function () {
    Array.prototype.forEach.call(document.querySelectorAll('button[data-label-original]'), function (b) {
      b.disabled = false;
      b.textContent = b.getAttribute('data-label-original');
    });
  });

  /** Show / Hide button for password fields. */
  function addToggle(input) {
    var wrap = document.createElement('div');
    wrap.className = 'pw-wrap';
    input.parentNode.insertBefore(wrap, input);
    wrap.appendChild(input);
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'pw-toggle';
    btn.textContent = 'Show';
    btn.setAttribute('aria-label', 'Show password');
    btn.addEventListener('click', function () {
      var hidden = input.type === 'password';
      input.type = hidden ? 'text' : 'password';
      btn.textContent = hidden ? 'Hide' : 'Show';
      btn.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');
    });
    wrap.appendChild(btn);
  }

  document.addEventListener('DOMContentLoaded', function () {
    Array.prototype.forEach.call(document.querySelectorAll('input[data-toggle]'), addToggle);
    Array.prototype.forEach.call(document.querySelectorAll('form[data-validate]'), setup);

    Array.prototype.forEach.call(document.querySelectorAll('form[data-confirm]'), function (form) {
      form.addEventListener('submit', function (e) {
        if (!window.confirm(form.getAttribute('data-confirm'))) { e.preventDefault(); e.stopImmediatePropagation(); }
      });
    });
    Array.prototype.forEach.call(document.querySelectorAll('select[data-autosubmit]'), function (sel) {
      sel.addEventListener('change', function () { sel.form.submit(); });
    });
  });

  // exposed for unit tests / console debugging
  window.DQValidate = { check: check };
})();

// Client-side validation for the static demo. Submissions stay in this browser.
(function () {
  var form = document.querySelector('#registration-form');
  if (!form) return;

  var rules = {
    name: function (value) {
      if (!value) return 'Please enter your name.';
      var length = Array.from(value).length;
      if (length < 2 || length > 80) return 'Your name should be between 2 and 80 characters.';
      if (!/^[\p{L}\p{M}][\p{L}\p{M}\s.'-]*$/u.test(value)) {
        return 'Use letters, spaces, apostrophes or hyphens only.';
      }
      return '';
    },
    email: function (value) {
      if (!value) return 'Please enter your email address.';
      if (Array.from(value).length > 254 || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) {
        return 'That email address does not look right.';
      }
      return '';
    },
    phone: function (value) {
      if (!value) return 'Please enter your phone number.';
      var digits = value.replace(/[^0-9]/g, '');
      if (digits.length < 10 || digits.length > 15) return 'Enter a phone number with 10 to 15 digits.';
      return '';
    },
    college: function (value) {
      if (!value) return 'Please enter your college or institution.';
      var length = Array.from(value).length;
      if (length < 2 || length > 120) return 'Keep the college name between 2 and 120 characters.';
      return '';
    }
  };

  function showError(input, message) {
    var field = input.closest('.field');
    var error = field.querySelector('.error');
    if (message) {
      input.setAttribute('aria-invalid', 'true');
      if (!error) {
        error = document.createElement('p');
        error.className = 'error';
        error.id = input.id + '-error';
        field.appendChild(error);
      }
      error.textContent = message;
      input.setAttribute('aria-describedby', error.id);
    } else {
      input.removeAttribute('aria-invalid');
      input.removeAttribute('aria-describedby');
      if (error) error.remove();
    }
  }

  function addSummaryRow(summary, label, value) {
    var row = document.createElement('div');
    var term = document.createElement('dt');
    var detail = document.createElement('dd');
    term.textContent = label;
    detail.textContent = value;
    row.appendChild(term);
    row.appendChild(detail);
    summary.appendChild(row);
  }

  function showSuccess(values) {
    var card = form.closest('.card');
    var success = document.createElement('section');
    success.className = 'card card--done';
    success.setAttribute('aria-live', 'polite');

    var tick = document.createElement('div');
    tick.className = 'tick';
    tick.setAttribute('aria-hidden', 'true');
    var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2.4');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    path.setAttribute('d', 'M20 6 9 17l-5-5');
    svg.appendChild(path);
    tick.appendChild(svg);
    success.appendChild(tick);

    var heading = document.createElement('h1');
    heading.textContent = 'You are registered';
    success.appendChild(heading);

    var lede = document.createElement('p');
    lede.className = 'lede';
    lede.textContent = 'Thanks, ' + values.name + '. Email entered: ' + values.email + '.';
    success.appendChild(lede);

    var summary = document.createElement('dl');
    summary.className = 'summary';
    addSummaryRow(summary, 'Phone', values.phone);
    addSummaryRow(summary, 'College', values.college);
    success.appendChild(summary);

    var note = document.createElement('p');
    note.className = 'fineprint';
    note.textContent = 'Demo only. Nothing is stored or sent.';
    success.appendChild(note);

    var again = document.createElement('a');
    again.className = 'button button--ghost';
    again.href = './';
    again.textContent = 'Register someone else';
    success.appendChild(again);

    card.replaceWith(success);
    heading.focus();
  }

  Object.keys(rules).forEach(function (name) {
    var input = form.elements[name];
    input.addEventListener('blur', function () {
      showError(input, rules[name](input.value.trim()));
    });
    input.addEventListener('input', function () {
      if (input.getAttribute('aria-invalid') === 'true') {
        showError(input, rules[name](input.value.trim()));
      }
    });
  });

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    var values = {};
    var firstInvalid = null;
    Object.keys(rules).forEach(function (name) {
      var input = form.elements[name];
      values[name] = input.value.trim();
      var message = rules[name](values[name]);
      showError(input, message);
      if (message && !firstInvalid) firstInvalid = input;
    });
    if (firstInvalid) {
      firstInvalid.focus();
      return;
    }
    showSuccess(values);
  });
})();

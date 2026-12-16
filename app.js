// Small nicety on top of the server-side validation: flag a bad field while the
// person is still on it, instead of only after a round trip. The form still
// works with JavaScript switched off.
(function () {
  var form = document.querySelector('form');
  if (!form) return;

  var rules = {
    name: function (v) {
      if (!v) return 'Please enter your name.';
      if (v.length < 2) return 'Your name should be at least 2 characters.';
      return '';
    },
    email: function (v) {
      if (!v) return 'Please enter your email address.';
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return 'That email address does not look right.';
      return '';
    },
    phone: function (v) {
      var digits = v.replace(/[^0-9]/g, '');
      if (!v) return 'Please enter your phone number.';
      if (digits.length < 10 || digits.length > 15) return 'Enter a phone number with 10 to 15 digits.';
      return '';
    },
    college: function (v) {
      if (!v) return 'Please enter your college or institution.';
      if (v.length < 2) return 'That looks too short.';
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

  Object.keys(rules).forEach(function (name) {
    var input = form.elements[name];
    if (!input) return;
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
    var firstInvalid = null;
    Object.keys(rules).forEach(function (name) {
      var input = form.elements[name];
      if (!input) return;
      var message = rules[name](input.value.trim());
      showError(input, message);
      if (message && !firstInvalid) firstInvalid = input;
    });
    if (firstInvalid) {
      event.preventDefault();
      firstInvalid.focus();
    }
  });
})();

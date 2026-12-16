/* Rayka — contact form submission (AJAX, nonce protected). */
(function () {
  'use strict';

  var form = document.getElementById('contactForm');
  if (!form || typeof raykaContact === 'undefined') return;

  var labels = raykaContact.labels || {};
  var status = document.getElementById('formStatus');
  var button = form.querySelector('button[type="submit"]');
  var initialLabel = button ? button.textContent : '';

  function show(text, isError) {
    if (!status) return;
    status.textContent = text;
    status.className = 'form-status is-success';
    status.style.background = isError ? 'rgba(192, 57, 43, .08)' : '';
    status.style.borderColor = isError ? 'rgba(192, 57, 43, .35)' : '';
    status.style.color = isError ? '#a13326' : '';
  }

  function setBusy(busy) {
    if (!button) return;
    button.disabled = busy;
    button.textContent = busy ? (labels.sending || initialLabel) : (labels.send || initialLabel);
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    var data = new FormData(form);
    data.append('action', 'rayka_contact');
    data.append('nonce', raykaContact.nonce);

    setBusy(true);

    fetch(raykaContact.url, { method: 'POST', body: data, credentials: 'same-origin' })
      .then(function (res) { return res.json(); })
      .then(function (json) {
        var ok = !!(json && json.success);
        var message = json && json.data && json.data.message;
        show(message || labels.error || '', !ok);
        if (ok) form.reset();
      })
      .catch(function () {
        show(labels.error || '', true);
      })
      .then(function () {
        setBusy(false);
      });
  });
})();

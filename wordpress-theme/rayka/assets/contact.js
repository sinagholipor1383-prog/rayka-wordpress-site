/* رایکا — ارسال فرم تماس در وردپرس (AJAX) */
(function () {
  'use strict';

  var form = document.getElementById('contactForm');
  if (!form || typeof raykaContact === 'undefined') return;

  var status = document.getElementById('formStatus');
  var button = form.querySelector('button[type="submit"]');

  function show(text, isError) {
    if (!status) return;
    status.textContent = text;
    status.className = 'form-status is-success';
    status.style.background = isError ? 'rgba(192, 57, 43, .08)' : '';
    status.style.borderColor = isError ? 'rgba(192, 57, 43, .35)' : '';
    status.style.color = isError ? '#a13326' : '';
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

    if (button) {
      button.disabled = true;
      button.textContent = 'در حال ارسال…';
    }

    fetch(raykaContact.url, { method: 'POST', body: data, credentials: 'same-origin' })
      .then(function (res) { return res.json(); })
      .then(function (json) {
        show(json.data && json.data.message ? json.data.message : 'درخواست شما ثبت شد.', !json.success);
        if (json.success) form.reset();
      })
      .catch(function () {
        show('ارسال پیام انجام نشد. لطفاً دوباره تلاش کنید یا تلفنی تماس بگیرید.', true);
      })
      .then(function () {
        if (button) {
          button.disabled = false;
          button.textContent = 'ارسال درخواست';
        }
      });
  });
})();

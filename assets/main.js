/* رایکا — اسکریپت‌های مشترک */
(function () {
  'use strict';

  /* ---------- منوی موبایل ---------- */
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('primaryNav');

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    // بستن منو با کلیک بیرون یا با کلید Escape
    document.addEventListener('click', function (e) {
      if (!nav.classList.contains('is-open')) return;
      if (nav.contains(e.target) || toggle.contains(e.target)) return;
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    });

    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    });
  }

  /* ---------- سایه هدر و دکمه بازگشت به بالا ---------- */
  var header = document.getElementById('siteHeader');
  var toTop = document.querySelector('.to-top');
  var ticking = false;

  function onScroll() {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(function () {
      var y = window.pageYOffset;
      if (header) header.classList.toggle('is-stuck', y > 8);
      if (toTop) toTop.classList.toggle('is-visible', y > 500);
      ticking = false;
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- رونمایی نرم بخش‌ها با اسکرول ---------- */
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (!reduceMotion && 'IntersectionObserver' in window) {
    var revealTargets = document.querySelectorAll('.card, .steps li, .quote, .stat, .split-visual');
    revealTargets.forEach(function (el) {
      el.style.opacity = '0';
      el.style.transform = 'translateY(14px)';
      el.style.transition = 'opacity .55s ease, transform .55s ease';
    });

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.style.opacity = '';
        entry.target.style.transform = '';
        io.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

    revealTargets.forEach(function (el) { io.observe(el); });
  }

  /* ---------- ارسال فرم تماس ----------
     اگر روی <form> مقدار data-endpoint تنظیم شده باشد، پیام با fetch به
     همان آدرس فرستاده می‌شود (مثلاً Formspree یا یک اسکریپت PHP/Node روی
     سرور خودتان). اگر خالی باشد، سایت ایستا است و فقط پیام تأیید محلی
     نمایش داده می‌شود؛ پیام جایی ارسال نمی‌شود.
  --------------------------------------- */
  var form = document.getElementById('contactForm');

  if (form) {
    var status = document.getElementById('formStatus');
    var submitBtn = form.querySelector('button[type="submit"]');
    var endpoint = (form.getAttribute('data-endpoint') || '').trim();

    function showStatus(text, isError) {
      if (!status) return;
      status.textContent = text;
      status.classList.add('is-success');
      if (isError) {
        status.style.background = 'rgba(192, 57, 43, .08)';
        status.style.borderColor = 'rgba(192, 57, 43, .35)';
        status.style.color = '#a13326';
      }
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      var name = (form.elements.name.value || '').trim();
      var okText = name
        ? name + ' عزیز، درخواست شما ثبت شد. در کمتر از ۲۴ ساعت کاری با شما تماس می‌گیریم.'
        : 'درخواست شما ثبت شد. در کمتر از ۲۴ ساعت کاری با شما تماس می‌گیریم.';

      // حالت بدون سرور: نمایش تأیید محلی
      if (!endpoint) {
        showStatus(okText);
        form.reset();
        return;
      }

      // حالت دارای نقطه پایانی: ارسال واقعی
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'در حال ارسال…';
      }

      fetch(endpoint, {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body: new FormData(form)
      })
        .then(function (res) {
          if (!res.ok) throw new Error('HTTP ' + res.status);
          showStatus(okText);
          form.reset();
        })
        .catch(function () {
          showStatus(
            'ارسال پیام انجام نشد. لطفاً دوباره تلاش کنید یا با شماره ۰۲۱-۰۰۰۰۰۰۰۰ تماس بگیرید.',
            true
          );
        })
        .then(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'ارسال درخواست';
          }
        });
    });
  }
})();

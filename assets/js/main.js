/* =========================================================
   RAASTA — main.js
   Slider, accordion, and client-side form validation.
   Server-side validation must still be implemented in PHP
   (see comments in each .php file) — this is UX-layer only.
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {

  /* ---------------- Region slider ---------------- */
  var track = document.getElementById('regionTrack');
  if (track) {
    var prevBtn = document.getElementById('regionPrev');
    var nextBtn = document.getElementById('regionNext');
    var scrollAmount = 380;
    if (nextBtn) nextBtn.addEventListener('click', function () {
      track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    });
    if (prevBtn) prevBtn.addEventListener('click', function () {
      track.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    });
  }

  /* ---------------- Swap from/to cities ---------------- */
  var swapBtn = document.getElementById('swapCities');
  if (swapBtn) {
    swapBtn.addEventListener('click', function () {
      var from = document.getElementById('fromCity');
      var to = document.getElementById('toCity');
      var tmp = from.value;
      from.value = to.value;
      to.value = tmp;
    });
  }

  /* ---------------- FAQ accordion ---------------- */
  var faqList = document.getElementById('faqList');
  if (faqList) {
    faqList.querySelectorAll('.faq-item').forEach(function (item) {
      var q = item.querySelector('.faq-q');
      var answer = item.querySelector('.faq-a');
      if (item.classList.contains('open')) {
        answer.style.maxHeight = answer.scrollHeight + 'px';
      }
      q.addEventListener('click', function () {
        var isOpen = item.classList.contains('open');
        faqList.querySelectorAll('.faq-item.open').forEach(function (openItem) {
          openItem.classList.remove('open');
          openItem.querySelector('.faq-a').style.maxHeight = null;
        });
        if (!isOpen) {
          item.classList.add('open');
          answer.style.maxHeight = answer.scrollHeight + 'px';
        }
      });
    });
  }

  /* ---------------- Show/hide password ---------------- */
  document.querySelectorAll('.toggle-pass').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.dataset.target);
      var isPass = input.type === 'password';
      input.type = isPass ? 'text' : 'password';
      btn.textContent = isPass ? 'HIDE' : 'SHOW';
    });
  });

  /* ---------------- Search-stub validation ---------------- */
  var searchStub = document.getElementById('searchStub');
  if (searchStub) {
    searchStub.addEventListener('submit', function (e) {
      var from = document.getElementById('fromCity');
      var to = document.getElementById('toCity');
      var date = document.getElementById('travelDate');
      var ok = true;

      [from, to, date].forEach(function (f) { f.style.borderColor = ''; });

      if (!from.value.trim()) { from.style.borderColor = '#B3432B'; ok = false; }
      if (!to.value.trim()) { to.style.borderColor = '#B3432B'; ok = false; }
      if (from.value.trim() && to.value.trim() && from.value.trim().toLowerCase() === to.value.trim().toLowerCase()) {
        to.style.borderColor = '#B3432B'; ok = false;
        alert('Departure and destination cities cannot be the same.');
      }
      if (!date.value) { date.style.borderColor = '#B3432B'; ok = false; }

      if (!ok) e.preventDefault();
    });
  }

  /* =========================================================
     VALIDATION HELPERS
     ========================================================= */
  function setFieldState(fieldEl, valid, message) {
    if (!fieldEl) return;
    fieldEl.classList.remove('valid', 'invalid');
    fieldEl.classList.add(valid ? 'valid' : 'invalid');
    if (!valid && message) {
      var msg = fieldEl.querySelector('.error-msg');
      if (msg) msg.textContent = message;
    }
  }
  function clearFieldState(fieldEl) {
    if (fieldEl) fieldEl.classList.remove('valid', 'invalid');
  }
  function showAlert(id, textId, message) {
    var alertBox = document.getElementById(id);
    if (!alertBox) return;
    if (textId) document.getElementById(textId).textContent = message;
    alertBox.classList.add('show');
  }
  function hideAlert(id) {
    var alertBox = document.getElementById(id);
    if (alertBox) alertBox.classList.remove('show');
  }

  var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  var PHONE_RE = /^03[0-9]{9}$/;
  var CNIC_RE = /^\d{5}-\d{7}-\d{1}$/;

  /* ---------------- CNIC auto-format ---------------- */
  var cnicInput = document.getElementById('cnic');
  if (cnicInput) {
    cnicInput.addEventListener('input', function () {
      var digits = cnicInput.value.replace(/\D/g, '').slice(0, 13);
      var formatted = digits;
      if (digits.length > 5 && digits.length <= 12) {
        formatted = digits.slice(0, 5) + '-' + digits.slice(5);
      } else if (digits.length > 12) {
        formatted = digits.slice(0, 5) + '-' + digits.slice(5, 12) + '-' + digits.slice(12);
      }
      cnicInput.value = formatted;
    });
  }

  /* ---------------- Phone: digits only ---------------- */
  var phoneInput = document.getElementById('phone');
  if (phoneInput) {
    phoneInput.addEventListener('input', function () {
      phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 11);
    });
  }

  /* ---------------- Password strength meter ---------------- */
  var passInput = document.getElementById('password');
  var strengthBars = document.querySelectorAll('#passStrength i');
  if (passInput && strengthBars.length) {
    passInput.addEventListener('input', function () {
      var val = passInput.value;
      var score = 0;
      if (val.length >= 8) score++;
      if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
      if (/[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;
      var colors = ['#B3432B', '#E7A33E', '#E7A33E', '#2A6350'];
      strengthBars.forEach(function (bar, i) {
        bar.style.background = i < score ? colors[score - 1] : '';
      });
    });
  }

  /* =========================================================
     SIGN-IN FORM
     ========================================================= */
  var signinForm = document.getElementById('signinForm');
  if (signinForm) {
    signinForm.addEventListener('submit', function (e) {
      e.preventDefault();
      hideAlert('formAlert');
      var identifier = document.getElementById('identifier');
      var password = document.getElementById('password');
      var valid = true;

      var idVal = identifier.value.trim();
      var idOk = EMAIL_RE.test(idVal) || PHONE_RE.test(idVal);
      setFieldState(document.getElementById('field-identifier'), idOk);
      if (!idOk) valid = false;

      var passOk = password.value.length >= 8;
      setFieldState(document.getElementById('field-password'), passOk);
      if (!passOk) valid = false;

      if (!valid) {
        showAlert('formAlert', 'formAlertText', 'Please fix the highlighted fields before continuing.');
        return;
      }

      /* PHP STRUCTURE: this form would normally POST to signin.php.
         Demo-only: simulate a successful sign-in redirect. */
      var btn = signinForm.querySelector('button[type="submit"]');
      btn.textContent = 'Signing in…';
      btn.disabled = true;
      setTimeout(function () {
        showAlert('formAlert', 'formAlertText', 'Demo mode: connect this form to signin.php on your server to sign in for real.');
        btn.textContent = 'Sign in';
        btn.disabled = false;
      }, 900);
    });
  }

  /* =========================================================
     SIGN-UP FORM
     ========================================================= */
  var signupForm = document.getElementById('signupForm');
  if (signupForm) {
    signupForm.addEventListener('submit', function (e) {
      e.preventDefault();
      hideAlert('formAlert');
      var valid = true;

      var name = document.getElementById('fullname');
      var nameOk = name.value.trim().length >= 3;
      setFieldState(document.getElementById('field-fullname'), nameOk);
      if (!nameOk) valid = false;

      var email = document.getElementById('email');
      var emailOk = EMAIL_RE.test(email.value.trim());
      setFieldState(document.getElementById('field-email'), emailOk);
      if (!emailOk) valid = false;

      var phone = document.getElementById('phone');
      var phoneOk = PHONE_RE.test(phone.value.trim());
      setFieldState(document.getElementById('field-phone'), phoneOk);
      if (!phoneOk) valid = false;

      var cnic = document.getElementById('cnic');
      var cnicOk = CNIC_RE.test(cnic.value.trim());
      setFieldState(document.getElementById('field-cnic'), cnicOk);
      if (!cnicOk) valid = false;

      var password = document.getElementById('password');
      var passOk = password.value.length >= 8 && /[0-9]/.test(password.value) && /[A-Za-z]/.test(password.value);
      setFieldState(document.getElementById('field-password'), passOk);
      if (!passOk) valid = false;

      var confirm = document.getElementById('confirm_password');
      var confirmOk = confirm.value.length > 0 && confirm.value === password.value;
      setFieldState(document.getElementById('field-confirm'), confirmOk);
      if (!confirmOk) valid = false;

      var terms = document.getElementById('terms');
      var termsOk = terms.checked;
      setFieldState(document.getElementById('field-terms'), termsOk);
      if (!termsOk) valid = false;

      if (!valid) {
        showAlert('formAlert', 'formAlertText', 'Please fix the highlighted fields before continuing.');
        return;
      }

      /* PHP STRUCTURE: this form would normally POST to signup.php,
         which creates the (unverified) user and redirects to verify.php.
         Demo-only: simulate that redirect. */
      var btn = signupForm.querySelector('button[type="submit"]');
      btn.textContent = 'Creating account…';
      btn.disabled = true;
      setTimeout(function () {
        window.location.href = 'verify.php';
      }, 700);
    });
  }

  /* =========================================================
     OTP VERIFICATION FORM
     ========================================================= */
  var otpForm = document.getElementById('otpForm');
  if (otpForm) {
    var boxes = Array.prototype.slice.call(otpForm.querySelectorAll('.otp-box'));
    boxes.forEach(function (box, i) {
      box.addEventListener('input', function () {
        box.value = box.value.replace(/\D/g, '');
        if (box.value && i < boxes.length - 1) boxes[i + 1].focus();
      });
      box.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace' && !box.value && i > 0) boxes[i - 1].focus();
      });
      box.addEventListener('paste', function (e) {
        var pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
        if (pasted.length) {
          e.preventDefault();
          pasted.split('').slice(0, boxes.length).forEach(function (ch, idx) { boxes[idx].value = ch; });
          boxes[Math.min(pasted.length, boxes.length) - 1].focus();
        }
      });
    });

    otpForm.addEventListener('submit', function (e) {
      e.preventDefault();
      hideAlert('formAlert');
      var code = boxes.map(function (b) { return b.value; }).join('');
      var complete = code.length === boxes.length;
      setFieldState(document.getElementById('field-otp'), complete);

      if (!complete) {
        showAlert('formAlert', 'formAlertText', 'Enter the full 6-digit code sent to your phone.');
        return;
      }

      /* PHP STRUCTURE: this form would normally POST to verify.php,
         which checks the code against the stored OTP record.
         Demo-only: simulate success. */
      var btn = otpForm.querySelector('button[type="submit"]');
      btn.textContent = 'Verifying…';
      btn.disabled = true;
      setTimeout(function () {
        document.getElementById('formSuccess').classList.add('show');
        btn.textContent = 'Verify & continue';
        btn.disabled = false;
      }, 700);
    });

    /* Resend timer */
    var resendBtn = document.getElementById('resendBtn');
    var resendTimer = document.getElementById('resendTimer');
    var seconds = 30;
    var countdown = setInterval(function () {
      seconds--;
      if (seconds <= 0) {
        clearInterval(countdown);
        resendTimer.style.display = 'none';
        resendBtn.disabled = false;
        return;
      }
      var m = String(Math.floor(seconds / 60)).padStart(2, '0');
      var s = String(seconds % 60).padStart(2, '0');
      resendTimer.innerHTML = 'Resend code in <strong>' + m + ':' + s + '</strong>';
    }, 1000);

    if (resendBtn) {
      resendBtn.addEventListener('click', function () {
        resendBtn.disabled = true;
        resendTimer.style.display = 'inline';
        seconds = 30;
        showAlert('formAlert', 'formAlertText', 'A new code has been sent.');
        setTimeout(function(){ hideAlert('formAlert'); }, 2500);
        countdown = setInterval(function () {
          seconds--;
          if (seconds <= 0) {
            clearInterval(countdown);
            resendTimer.style.display = 'none';
            resendBtn.disabled = false;
            return;
          }
          var m = String(Math.floor(seconds / 60)).padStart(2, '0');
          var s = String(seconds % 60).padStart(2, '0');
          resendTimer.innerHTML = 'Resend code in <strong>' + m + ':' + s + '</strong>';
        }, 1000);
      });
    }
  }

  /* ---------------- Newsletter form (demo) ---------------- */
  var newsletterForm = document.getElementById('newsletterForm');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var input = newsletterForm.querySelector('input');
      input.value = '';
      input.placeholder = 'Subscribed! Check your inbox.';
    });
  }

});

// Mobile nav: the hamburger toggles the .nav-links dropdown open/closed.
document.addEventListener('DOMContentLoaded', function () {
    var menuToggle = document.querySelector('.menu-toggle');
    var navLinks = document.querySelector('.nav-links');

    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', function () {
            var isOpen = navLinks.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }
});

// Minor UI polish: switching the "Movie / Cinema" search tab just
// swaps the active state and placeholder — no page reload needed.
document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelectorAll('.search-tabs .tab');
    var queryField = document.querySelector('input[name="query"]');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) { t.classList.remove('active'); });
            tab.classList.add('active');
            if (queryField) {
                queryField.placeholder = tab.textContent.trim() === 'Cinema'
                    ? 'Search by cinema name'
                    : 'Search movies or cinemas';
            }
        });
    });
});
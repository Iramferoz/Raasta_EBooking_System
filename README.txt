RAASTA — Pakistan Bus Ticket Booking (Reference Build)
=======================================================

WHAT THIS IS
------------
A single-domain e-booking front end for bus tickets, built with plain PHP
page structure (includes, no framework) and hand-written CSS (no Bootstrap).
All forms use working client-side JS validation. Server-side logic is left
as commented PHP structure for you to wire up to your own database —
see the top of each .php file for the exact queries/functions to add.

HOW TO RUN IT
-------------
You need a local PHP server (PHP 7.4+):
  1. Open a terminal in this "raasta" folder
  2. Run:  php -S localhost:8000
  3. Visit: http://localhost:8000/index.php

(Opening the .php files directly by double-clicking will NOT work —
PHP files must be served by a PHP server, not opened as plain files.)

FOLDER STRUCTURE
-----------------
raasta/
├── index.php              Home page (hero, search, region slider, routes, FAQs)
├── signin.php              Sign in page + validation
├── signup.php              Sign up page + validation (name, email, phone, CNIC, password)
├── verify.php              6-digit OTP verification page
├── includes/
│   ├── header.php          <head>, top strip, nav — included on every page
│   └── footer.php           Footer + closing tags — included on every page
└── assets/
    ├── css/style.css        All styling (design tokens at the top)
    └── js/main.js            Slider, FAQ accordion, all form validation

WHAT'S REAL vs. WHAT'S A STRUCTURE STUB
----------------------------------------
✔ Real: all HTML/CSS, the region image slider, the FAQ accordion, the
  mobile menu, and full client-side validation (email/phone/CNIC format,
  password strength, confirm-password match, terms checkbox, OTP boxes
  with auto-advance + paste support + resend countdown).

✘ Stub only: account creation, login, OTP storage/checking, and payments.
  Each .php file has a PHP-comment block at the top listing the exact
  session/database/mail calls to implement (session_start(), PDO queries,
  password_hash()/password_verify(), sendOtpSms(), etc.) — plug in your
  own database layer there. Right now the forms simulate success in the
  browser only, so you can see the intended flow end-to-end.

IMAGES
------
The homepage slider uses three real photographs (Muzaffarabad Fort in
Azad Kashmir, Faisal Mosque in Islamabad, and Bahrain in the Swat Valley,
KP) hotlinked from Wikimedia Commons. They're published under CC BY-SA
licenses — fine for a prototype, but if this goes to production, either
keep the on-page attribution or replace them with images you're licensed
to use commercially.

NEXT STEPS TO MAKE IT A REAL PRODUCT
--------------------------------------
1. Add config/db.php with a PDO connection and build the users/otp tables.
2. Wire signup.php → verify.php → login session, per the comments.
3. Build results.php (search results) and a seat-map/checkout flow —
   the homepage search form already posts to results.php?from=&to=&date=.
4. Add a payments integration (JazzCash/Easypaisa/card gateway).

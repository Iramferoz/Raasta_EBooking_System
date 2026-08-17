<?php
$pageTitle = 'Raasta — Book Verified Bus Tickets Across Pakistan';
include 'includes/header.php';
?>
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css">
</head>

<!-- ===================== HERO SECTION ===================== -->
<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Pakistan's e-ticketing network</span>
      <h1>Har raasta,<br>ek <span class="accent">mehfooz</span> safar.</h1>
      <p class="lead">Search 200+ verified bus operators across Pakistan, pick your seat, and get your ticket on WhatsApp &amp; SMS — no counters, no touts, no guesswork.</p>
      <div class="hero-stats">
        <div class="hero-stat"><b>65+</b><span>Cities connected</span></div>
        <div class="hero-stat"><b>210</b><span>Verified operators</span></div>
        <div class="hero-stat"><b>4.7★</b><span>Average rating</span></div>
      </div>
    </div>
    <div class="hero-art">
      <img src="Images/kalam.jpg" alt="Swat Valley road, Khyber Pakhtunkhwa">
      <div class="hero-badge"><span class="dot"></span> Bus PB-4021 checked in at Abbottabad — on time</div>
    </div>
  </div>
</section>

<!-- ===================== SEARCH CARD ===================== -->
<div class="container">
  <form class="search-stub" method="get" action="results.php" id="searchStub">
    
    <!-- MAIN CATEGORY TABS (With data-target attributes) -->
    <div class="stub-tabs main-tabs">
      <!-- Buses target homeContent (no hidden div needed, it's the default) -->
      <button type="button" class="stub-tab active" data-type="bus" data-target="homeContent">
        <i class="mdi mdi-bus"></i> Buses
      </button>
      <!-- Baaki tabs target their respective hidden divs -->
      <button type="button" class="stub-tab" data-type="flight" data-target="flightsContent">
        <i class="mdi mdi-airplane"></i> Flights
      </button>
      <button type="button" class="stub-tab" data-type="car" data-target="carContent">
        <i class="mdi mdi-car"></i> Car
      </button>
      <button type="button" class="stub-tab" data-type="cinema" data-target="cinemaContent">
        <i class="mdi mdi-movie"></i> Cinema
      </button>
      <button type="button" class="stub-tab" data-type="events" data-target="eventsContent">
        <i class="mdi mdi-ticket-confirmation"></i> Events
      </button>
      <button type="button" class="stub-tab" data-type="attractions" data-target="attractionsContent">
        <i class="mdi mdi-map-marker-radius"></i> Attractions
      </button>
    </div>

    <!-- SEARCH FORM INPUTS -->
    <div class="stub-form">
      
      <!-- From City -->
      <div class="stub-field" data-show="bus flight car">
        <label for="fromCity">FROM</label>
        <input type="text" id="fromCity" name="from" placeholder="Islamabad" list="cityList">
      </div>
      
      <!-- Swap Button -->
      <button type="button" class="stub-swap" id="swapCities" aria-label="Swap cities" data-show="bus flight car">
        <i class="mdi mdi-swap-horizontal"></i>
      </button>
      
      <!-- To City -->
      <div class="stub-field" data-show="bus flight car">
        <label for="toCity">TO</label>
        <input type="text" id="toCity" name="to" placeholder="Muzaffarabad" list="cityList">
      </div>
      
      <!-- Date -->
      <div class="stub-field date-field" data-show="bus flight car hotel">
        <label for="travelDate">DEPARTURE</label>
        <div class="date-input-wrap">
          <input type="date" id="travelDate" name="date" required>
          <i class="mdi mdi-calendar date-icon"></i>
        </div>
      </div>

      <!-- Search Button -->
      <button type="submit" class="stub-search-btn">
        <i class="mdi mdi-magnify"></i> <span id="btnText">Search</span>
      </button>
    </div>
    
    <datalist id="cityList">
      <option value="Islamabad"><option value="Rawalpindi"><option value="Lahore">
      <option value="Karachi"><option value="Multan"><option value="Peshawar">
      <option value="Muzaffarabad"><option value="Abbottabad"><option value="Faisalabad">
      <option value="Swat"><option value="Gilgit"><option value="Quetta">
    </datalist>
  </form>
</div>

<!-- ===================== HOME CONTENT (DEFAULT - BUSES) ===================== -->
<div id="homeContent">

  <!-- REGION SLIDER -->
  <section class="section" id="regions">
    <div class="container">
      <div class="section-head">
        <span class="section-tag">Where Raasta goes</span>
        <h2>From the capital to the valleys</h2>
        <p>Our network reaches the routes people actually travel — including the hill routes buses used to skip.</p>
      </div>
      <div class="swiper regionSwiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="region-card">
              <img src="Images/MZD.jpg" alt="Red Fort, Muzaffarabad, Azad Kashmir">
              <div class="region-overlay">
                <span class="tag">Azad Kashmir</span>
                <h3>Muzaffarabad</h3>
                <p>Daily departures along the Jhelum Valley Road — Neelum-bound connections available.</p>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="region-card">
              <img src="Images/ISM.jfif" alt="Faisal Mosque, Islamabad">
              <div class="region-overlay">
                <span class="tag">Federal Capital</span>
                <h3>Islamabad</h3>
                <p>Our busiest hub — express coaches to every province, every day of the week.</p>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="region-card">
              <img src="Images/Swat.jpg" alt="Bahrain, Swat Valley, Khyber Pakhtunkhwa">
              <div class="region-overlay">
                <span class="tag">Khyber Pakhtunkhwa</span>
                <h3>Swat &amp; the North</h3>
                <p>Mountain-rated coaches for the Swat, Kalam and Chitral routes, seat belts included.</p>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="region-card">
              <img src="Images/Gilgit.jpg" alt="Gilgit city, Gilgit-Balistan">
              <div class="region-overlay">
                <span class="tag">Gilgit-Balistan</span>
                <h3>Gilgit &amp; the North</h3>
                <p>Mountain-rated coaches for the Gilgit, Hunza and Nagar routes, seat belts included.</p>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="region-card">
              <img src="Images/Lahore.jpg" alt="Lahore city, Punjab">
              <div class="region-overlay">
                <span class="tag">Lahore, Punjab</span>
                <h3>Lahore</h3>
                <p>Daily express services connecting Lahore directly to every major destination in Pakistan.</p>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="region-card">
              <img src="Images/Balochistan.jpg" alt="Balochistan desert road, Quetta">
              <div class="region-overlay">
                <span class="tag">Balochistan</span>
                <h3>Quetta</h3>
                <p>Express services connecting Quetta to major cities across the province.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>

  <!-- POPULAR ROUTES -->
  <section class="section" id="routes" style="background:var(--mist-50)">
    <div class="container">
      <div class="section-head">
        <span class="section-tag">Popular this week</span>
        <h2>Book your route</h2>
        <p>Fares shown are the lowest available seat on each route today.</p>
      </div>
      <div class="routes-grid">
        <article class="route-card">
          <div class="route-top">
            <span class="route-op">Faisal Movers</span>
            <span class="route-badge">AC Business</span>
          </div>
          <div class="route-cities">
            <h4>Islamabad</h4><span class="route-arrow">→</span><h4>Muzaffarabad</h4>
          </div>
          <div class="route-tear"></div>
          <div class="route-meta">
            <span>4h 10m · 08:00 AM</span>
            <div class="route-price"><b>Rs 1,450</b><span>per seat</span></div>
          </div>
          <button class="route-cta">Select seats</button>
        </article>
        <article class="route-card">
          <div class="route-top">
            <span class="route-op">Daewoo Express</span>
            <span class="route-badge">Executive</span>
          </div>
          <div class="route-cities">
            <h4>Lahore</h4><span class="route-arrow">→</span><h4>Peshawar</h4>
          </div>
          <div class="route-tear"></div>
          <div class="route-meta">
            <span>5h 45m · 06:30 AM</span>
            <div class="route-price"><b>Rs 2,100</b><span>per seat</span></div>
          </div>
          <button class="route-cta">Select seats</button>
        </article>
        <article class="route-card">
          <div class="route-top">
            <span class="route-op">Skyways</span>
            <span class="route-badge">Sleeper</span>
          </div>
          <div class="route-cities">
            <h4>Karachi</h4><span class="route-arrow">→</span><h4>Multan</h4>
          </div>
          <div class="route-tear"></div>
          <div class="route-meta">
            <span>11h 20m · 09:00 PM</span>
            <div class="route-price"><b>Rs 3,300</b><span>per seat</span></div>
          </div>
          <button class="route-cta">Select seats</button>
        </article>
        <article class="route-card">
          <div class="route-top">
            <span class="route-op">Waraich Coach</span>
            <span class="route-badge">Non-AC</span>
          </div>
          <div class="route-cities">
            <h4>Rawalpindi</h4><span class="route-arrow">→</span><h4>Abbottabad</h4>
          </div>
          <div class="route-tear"></div>
          <div class="route-meta">
            <span>2h 40m · 11:15 AM</span>
            <div class="route-price"><b>Rs 800</b><span>per seat</span></div>
          </div>
          <button class="route-cta">Select seats</button>
        </article>
        <article class="route-card">
          <div class="route-top">
            <span class="route-op">Kohistan Van Service</span>
            <span class="route-badge">Mountain-rated</span>
          </div>
          <div class="route-cities">
            <h4>Mingora</h4><span class="route-arrow">→</span><h4>Kalam</h4>
          </div>
          <div class="route-tear"></div>
          <div class="route-meta">
            <span>2h 15m · 07:45 AM</span>
            <div class="route-price"><b>Rs 950</b><span>per seat</span></div>
          </div>
          <button class="route-cta">Select seats</button>
        </article>
        <article class="route-card">
          <div class="route-top">
            <span class="route-op">NATCO</span>
            <span class="route-badge">Highland</span>
          </div>
          <div class="route-cities">
            <h4>Rawalpindi</h4><span class="route-arrow">→</span><h4>Gilgit</h4>
          </div>
          <div class="route-tear"></div>
          <div class="route-meta">
            <span>18h 00m · 05:00 PM</span>
            <div class="route-price"><b>Rs 4,600</b><span>per seat</span></div>
          </div>
          <button class="route-cta">Select seats</button>
        </article>
      </div>
    </div>
  </section>

  <!-- WHY CHOOSE US -->
  <section class="section" id="why">
    <div class="container">
      <div class="section-head">
        <span class="section-tag">Why Raasta</span>
        <h2>Built for how Pakistan actually travels</h2>
      </div>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">✓</div>
          <h4>Verified operators only</h4>
          <p>Every operator on Raasta is document-checked and route-licensed before they can list a single seat.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🛡</div>
          <h4>Safe &amp; secure journeys</h4>
          <p>GPS-tracked coaches, checked drivers, and an in-app SOS button on every ticket we issue.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">₨</div>
          <h4>Lowest fare, shown upfront</h4>
          <p>No counter mark-ups. The fare you see at search is the fare you pay at checkout.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">📶</div>
          <h4>Works on 3G, no app needed</h4>
          <p>Book from any browser on any network — the app is there if you want it, not if you need it.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- HOW IT WORKS -->
  <section class="section" id="how" style="background:var(--mist-50)">
    <div class="container">
      <div class="section-head">
        <span class="section-tag">Booking in 3 steps</span>
        <h2>From search to seat, in minutes</h2>
      </div>
      <div class="steps-wrap">
        <div class="steps">
          <div class="step">
            <div class="step-num">01</div>
            <h4>Search your route</h4>
            <p>Enter your city pair and travel date — we compare every operator running that day.</p>
          </div>
          <div class="step">
            <div class="step-num">02</div>
            <h4>Pick your seat</h4>
            <p>Choose window or aisle from a live seat map, no phone calls to the counter required.</p>
          </div>
          <div class="step">
            <div class="step-num">03</div>
            <h4>Pay &amp; go</h4>
            <p>Pay by card, JazzCash or Easypaisa and get your e-ticket instantly on WhatsApp.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQS -->
  <section class="section" id="faqs">
    <div class="container">
      <div class="section-head">
        <span class="section-tag">Good to know</span>
        <h2>Frequently asked questions</h2>
      </div>
      <div class="faq-list" id="faqList">
        <div class="faq-item open">
          <button class="faq-q"><span>Do I need to print my ticket, or is a mobile e-ticket enough?</span><span class="plus">+</span></button>
          <div class="faq-a"><p>A mobile e-ticket is enough. Show the SMS or WhatsApp confirmation with your CNIC at boarding — most Raasta operators scan the QR code directly from your phone.</p></div>
        </div>
        <div class="faq-item">
          <button class="faq-q"><span>Is CNIC required to book or board a bus?</span><span class="plus">+</span></button>
          <div class="faq-a"><p>Yes. Pakistani intercity operators require a valid CNIC (or passport for foreign nationals) matching the ticket name at boarding — this is a standard safety requirement, not a Raasta-specific rule.</p></div>
        </div>
        <div class="faq-item">
          <button class="faq-q"><span>Can I book a seat for someone else?</span><span class="plus">+</span></button>
          <div class="faq-a"><p>Yes — enter the passenger's own name and CNIC at checkout, not yours. The ticket boards under whoever's details are on it.</p></div>
        </div>
        <div class="faq-item">
          <button class="faq-q"><span>What happens if my bus is delayed or the route is closed due to weather?</span><span class="plus">+</span></button>
          <div class="faq-a"><p>Hill routes to Muzaffarabad, Swat and Gilgit occasionally close for landslides or snow. You'll get an SMS alert and can rebook the next available departure free of charge, or request a refund.</p></div>
        </div>
        <div class="faq-item">
          <button class="faq-q"><span>Which payment methods does Raasta accept?</span><span class="plus">+</span></button>
          <div class="faq-a"><p>JazzCash, Easypaisa, all major debit/credit cards, and cash-on-counter at select partner terminals in Islamabad, Lahore and Karachi.</p></div>
        </div>
        <div class="faq-item">
          <button class="faq-q"><span>How do I cancel or change my bus ticket?</span><span class="plus">+</span></button>
          <div class="faq-a"><p>Go to "My Bookings" and select cancel or reschedule. Cancellations made more than 6 hours before departure are refunded to your original payment method within 3–5 working days.</p></div>
        </div>
        <div class="faq-item">
          <button class="faq-q"><span>Is my personal information safe with Raasta?</span><span class="plus">+</span></button>
          <div class="faq-a"><p>Your CNIC and payment details are encrypted and only shared with your boarding operator for verification purposes, as required by NADRA and transport authority regulations.</p></div>
        </div>
        <div class="faq-item">
          <button class="faq-q"><span>Are there separate seating rows for female passengers?</span><span class="plus">+</span></button>
          <div class="faq-a"><p>Most operators reserve the front rows for female and family passengers. You can filter for this on the seat map before you pay.</p></div>
        </div>
      </div>
    </div>
  </section>

  <!-- APP BANNER -->
  <section class="section" style="padding-top:0">
    <div class="container">
      <div class="app-banner">
        <div>
          <h2>Your ticket, on your lock screen.</h2>
          <p>Download the Raasta app for live bus tracking, one-tap rebooking, and fare alerts on the routes you travel most.</p>
          <div class="store-badges">
            <span class="store-badge">▶ Google Play</span>
            <span class="store-badge"> App Store</span>
          </div>
        </div>
        <div class="app-mock">
          <img src="Images/prototype.png" alt="Raasta mobile app">
        </div>
      </div>
    </div>
  </section>

  <!-- NEWSLETTER -->
  <section class="newsletter" aria-label="Email newsletter signup">
    <div class="container newsletter-row">
      <div>
        <h3>Premiere alerts, straight to your inbox.</h3>
        <p>One email a week. New releases, events and seat sales — no spam.</p>
      </div>
      <form class="newsletter-form" novalidate>
        <label for="footerEmail" class="sr-only">Your email address</label>
        <input type="email" id="footerEmail" placeholder="you@example.com" required autocomplete="email">
        <button type="submit" class="btn btn-primary">Subscribe</button>
      </form>
    </div>
  </section>

</div> <!-- END HOME CONTENT -->


<!--DYNAMIC CONTENT  -->
<div id="flightsContent" style="display: none;">
    <?php include 'flights.php'; ?>
</div>
<div id="carContent" style="display: none;">
    <?php include 'cars.php'; ?>
</div>
<div id="cinemaContent" style="display: none;">
    <?php include 'cinema.php'; ?>
</div>
<div id="eventsContent" style="display: none;">
    <?php include 'events.php'; ?>
</div>
<div id="attractionsContent" style="display: none;">
    <?php include 'attractions.php'; ?>
</div>


<!-- ===================== SCRIPTS (ALL BOTTOM) ===================== -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
// ============================================================
// 1. SWIPER INITIALIZATION
// ============================================================
document.addEventListener("DOMContentLoaded", function () {
  const regionSwiper = new Swiper(".regionSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    speed: 700,
    autoplay: {
      delay: 3500,
      disableOnInteraction: false,
      pauseOnMouseEnter: true
    },
    pagination: {
      el: ".regionSwiper .swiper-pagination",
      clickable: true
    },
    navigation: {
      nextEl: ".regionSwiper .swiper-button-next",
      prevEl: ".regionSwiper .swiper-button-prev"
    },
    breakpoints: {
      0: { slidesPerView: 1, spaceBetween: 15 },
      600: { slidesPerView: 2, spaceBetween: 20 },
      992: { slidesPerView: 3, spaceBetween: 24 },
      1200: { slidesPerView: 3, spaceBetween: 28 }
    }
  });
});


document.addEventListener("DOMContentLoaded", function () {
    const tabs = document.querySelectorAll('.stub-tabs.main-tabs .stub-tab');
    const allFields = document.querySelectorAll('.stub-field');
    const swapBtn = document.getElementById('swapCities');
    const btnTextSpan = document.getElementById('btnText');
    const homeContent = document.getElementById('homeContent');

    // --- A: Date Validation ---
    const travelDate = document.getElementById("travelDate");
    if (travelDate) {
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, "0");
        const day = String(today.getDate()).padStart(2, "0");
        travelDate.min = `${year}-${month}-${day}`;
    }

    // --- B: Swap Cities Logic ---
    if(document.getElementById('swapCities')){
        document.getElementById('swapCities').addEventListener('click', function() {
            const from = document.getElementById('fromCity');
            const to = document.getElementById('toCity');
            const temp = from.value;
            from.value = to.value;
            to.value = temp;
        });
    }

    // --- C: UNIVERSAL TAB SWITCHING LOGIC ---
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // 1. Visual Active Toggle
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // 2. Get Selected Type and Target ID
            const type = this.dataset.type;
            const targetId = this.dataset.target;

            // 3. Show/Hide Fields Logic (for search card)
            allFields.forEach(field => {
                const showFor = field.dataset.show.split(' ');
                if (showFor.includes(type)) {
                    field.style.display = 'flex';
                } else {
                    field.style.display = 'none';
                }
            });

            // 4. Show/Hide Swap button
            if(type === 'bus' || type === 'flight' || type === 'car') {
                swapBtn.style.display = 'flex';
            } else {
                swapBtn.style.display = 'none';
            }

            // 5. CONDITIONAL RENDERING (HIDE ALL, SHOW TARGET)
            const allDynamicDivs = document.querySelectorAll('[id$="Content"]');
            allDynamicDivs.forEach(div => div.style.display = 'none');
            
            // Hide home content by default
            homeContent.style.display = 'none';

            // Show the correct target
            if (targetId === 'homeContent') {
                homeContent.style.display = 'block';
            } else {
                const targetDiv = document.getElementById(targetId);
                if (targetDiv) {
                    targetDiv.style.display = 'block';
                }
            }

            // 6. Change Search Button Text dynamically
            const btnText = {
                'bus': 'Search buses',
                'flight': 'Search flights',
                'hotel': 'Search hotels',
                'car': 'Rent a car',
                'cinema': 'Find movies',
                'events': 'Find events',
                'attractions': 'Explore attractions'
            };
            btnTextSpan.innerText = btnText[type] || 'Search';
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
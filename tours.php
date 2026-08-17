<?php
require_once __DIR__ . '/includes/data.php';

$currentPage   = 'tours';
$pageTitle     = 'Tours in Pakistan 2026 — Book Guided Tours Online | Raasta';
$pageDesc      = 'Book verified guided tours across Pakistan. Hunza, Lahore, Swat, Karachi and more — adventure, cultural and family tours with guaranteed departures.';
$pageKeywords  = 'tours Pakistan, Hunza tour package, Lahore city tour, Swat tour, adventure tours Pakistan, guided tours Pakistan, Pakistan travel packages';
$pageCanonical = 'https://raasta.pk/tours.php';
$pageImage     = 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?q=80&w=1200';
$breadcrumbs   = [['name' => 'Home', 'url' => '/'], ['name' => 'Tours', 'url' => '/tours.php']];

require_once __DIR__ . '/includes/header.php';
?>

<!-- ── Schema: TouristTrip list ───────────────────────── -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    <?php foreach ($tours as $i => $t): ?>
    {
      "@type": "TouristTrip",
      "name": "<?php echo addslashes($t['title']); ?>",
      "description": "<?php echo addslashes($t['desc']); ?>",
      "image": "<?php echo $t['img']; ?>",
      "offers": {
        "@type": "Offer",
        "price": "<?php echo preg_replace('/[^0-9]/', '', $t['price']); ?>",
        "priceCurrency": "PKR",
        "availability": "https://schema.org/InStock"
      },
      "touristType": "<?php echo addslashes($t['cat']); ?>",
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "<?php echo $t['rating']; ?>",
        "reviewCount": "50"
      }
    }<?php echo $i < count($tours) - 1 ? ',' : ''; ?>
    <?php endforeach; ?>
  ]
}
</script>

<!-- ── Page Hero ──────────────────────────────────────── -->
<section class="page-hero page-hero--tours" aria-labelledby="tours-hero-title">
  <div class="container page-hero-inner">
    <span class="eyebrow">Curated journeys across Pakistan</span>
    <h1 id="tours-hero-title">Pakistan, guided. Book your tour today.</h1>
    <p class="page-hero-sub">Guaranteed departures, expert guides, and all the detail handled — you just show up.</p>

    <form class="search-card search-card--inline" role="search" action="#tours-grid" method="get">
      <div class="search-fields">
        <label class="field">
          <span>Destination</span>
          <select name="dest">
            <option value="">Anywhere</option>
            <option>Hunza Valley</option><option>Swat</option><option>Lahore</option>
            <option>Karachi</option><option>Islamabad</option><option>Fairy Meadows</option>
            <option>Skardu</option><option>Gilgit</option>
          </select>
        </label>
        <label class="field">
          <span>Tour type</span>
          <select name="type">
            <?php foreach ($tour_categories as $c): ?>
              <option><?php echo htmlspecialchars($c); ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="field">
          <span>Duration</span>
          <select name="dur">
            <option value="">Any length</option>
            <option>Day trip</option><option>2–3 days</option>
            <option>4–5 days</option><option>6+ days</option>
          </select>
        </label>
        <button type="submit" class="btn btn-primary btn-search">🔍 Find tours</button>
      </div>
    </form>
  </div>
</section>

<!-- ── Trust Bar ──────────────────────────────────────── -->
<div class="container">
  <div class="trust-bar">
    <div class="trust-item">✔ Verified guides with tourism licenses</div>
    <div class="trust-item">✔ Guaranteed departures</div>
    <div class="trust-item">✔ Free cancellation up to 48 hrs</div>
    <div class="trust-item">✔ 24/7 support on the road</div>
  </div>
</div>

<!-- ── Category Filters ───────────────────────────────── -->
<div class="container filter-strip" role="navigation" aria-label="Filter tours by type">
  <?php foreach ($tour_categories as $cat): ?>
    <button class="pill<?php echo $cat === 'All' ? ' pill--active' : ''; ?>" data-filter="<?php echo htmlspecialchars(strtolower($cat)); ?>">
      <?php echo htmlspecialchars($cat); ?>
    </button>
  <?php endforeach; ?>
</div>

<!-- ── Tours Grid ─────────────────────────────────────── -->
<main class="section" id="tours-grid">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Pakistan's best tours</span>
        <h2>Pick your adventure</h2>
      </div>
      <div class="sort-row">
        <label for="sortTours" class="sr-only">Sort by</label>
        <select id="sortTours" class="sort-select">
          <option>Most popular</option>
          <option>Price: low to high</option>
          <option>Price: high to low</option>
          <option>Duration: shortest first</option>
          <option>Top rated</option>
        </select>
      </div>
    </div>

    <div class="tours-grid" id="toursGrid">
      <?php foreach ($tours as $tour): ?>
        <article class="tour-card" data-cat="<?php echo htmlspecialchars(strtolower($tour['cat'])); ?>" itemscope itemtype="https://schema.org/TouristTrip">
          <div class="tour-card__media">
            <img
              src="<?php echo htmlspecialchars($tour['img']); ?>"
              alt="<?php echo htmlspecialchars($tour['title']); ?>"
              loading="lazy"
              width="400" height="260"
              itemprop="image">
            <span class="tour-card__badge"><?php echo htmlspecialchars($tour['badge']); ?></span>
            <div class="tour-card__rating">
              ★ <?php echo htmlspecialchars($tour['rating']); ?>
            </div>
          </div>
          <div class="tour-card__body">
            <span class="tour-card__cat"><?php echo htmlspecialchars($tour['cat']); ?></span>
            <h3 itemprop="name"><?php echo htmlspecialchars($tour['title']); ?></h3>
            <p class="tour-card__desc" itemprop="description"><?php echo htmlspecialchars($tour['desc']); ?></p>

            <ul class="tour-card__details">
              <li>
                <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.4" fill="none"/><path d="M8 4v4l3 2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <?php echo htmlspecialchars($tour['duration']); ?>
              </li>
              <li>
                <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="6" r="2.5" stroke="currentColor" stroke-width="1.4" fill="none"/><path d="M8 14s-5-4.5-5-8a5 5 0 0110 0c0 3.5-5 8-5 8z" stroke="currentColor" stroke-width="1.4" fill="none"/></svg>
                Starts from <?php echo htmlspecialchars($tour['starts']); ?>
              </li>
              <li>
                <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><path d="M2 8a6 6 0 1012 0A6 6 0 002 8zM8 4v4l2 2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" fill="none"/></svg>
                <?php echo htmlspecialchars($tour['size']); ?>
              </li>
            </ul>

            <div class="tour-card__includes">
              <?php foreach ($tour['includes'] as $inc): ?>
                <span class="include-chip">✓ <?php echo htmlspecialchars($inc); ?></span>
              <?php endforeach; ?>
            </div>

            <div class="tour-card__footer">
              <div class="price-block">
                <span class="price"><?php echo htmlspecialchars($tour['price']); ?></span>
                <span class="price-label"><?php echo htmlspecialchars($tour['per']); ?></span>
              </div>
              <a href="signin.php" class="btn btn-primary">Book tour</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<!-- ── How Tours Work ─────────────────────────────────── -->
<section class="section section-tinted" aria-label="How tours work">
  <div class="container">
    <span class="eyebrow">Simple as 1-2-3</span>
    <h2>From search to summit</h2>
    <div class="steps-row">
      <div class="step">
        <span class="step-no">01</span>
        <h3>Pick your tour</h3>
        <p>Browse by destination, type or duration and compare what's included.</p>
      </div>
      <span class="step-connector" aria-hidden="true"></span>
      <div class="step">
        <span class="step-no">02</span>
        <h3>Reserve your spot</h3>
        <p>Pay securely with JazzCash, Easypaisa or card — your seat is confirmed instantly.</p>
      </div>
      <span class="step-connector" aria-hidden="true"></span>
      <div class="step">
        <span class="step-no">03</span>
        <h3>Show up and enjoy</h3>
        <p>Your guide meets you at the starting point. Everything else is taken care of.</p>
      </div>
    </div>
  </div>
</section>

<!-- ── FAQs ───────────────────────────────────────────── -->
<section class="section" id="tour-faqs" aria-label="Tour FAQs">
  <div class="container">
    <span class="eyebrow">Good to know</span>
    <h2>Tours — FAQs</h2>
    <div class="faq-list">
      <details class="faq-item" open>
        <summary>What's included in the tour price? <span class="faq-icon" aria-hidden="true"></span></summary>
        <p>Every tour listing clearly shows what's included — hotel stays, meals, transport, guide and entry fees are itemised. Nothing is hidden.</p>
      </details>
      <details class="faq-item">
        <summary>Can I cancel or reschedule my tour? <span class="faq-icon" aria-hidden="true"></span></summary>
        <p>Free cancellation is available up to 48 hours before departure. Cancellations within 48 hours are subject to a 25% fee. Full refund if we cancel the tour.</p>
      </details>
      <details class="faq-item">
        <summary>Are the guides certified? <span class="faq-icon" aria-hidden="true"></span></summary>
        <p>Yes. All guides on Raasta hold valid Pakistan Tourism Development Corporation (PTDC) licences and first-aid certifications for trekking routes.</p>
      </details>
      <details class="faq-item">
        <summary>What fitness level do trekking tours require? <span class="faq-icon" aria-hidden="true"></span></summary>
        <p>Each trekking tour is labelled Easy, Moderate or Strenuous. The listing includes altitude, daily walking distance and recommended footwear.</p>
      </details>
      <details class="faq-item">
        <summary>Is travel insurance required? <span class="faq-icon" aria-hidden="true"></span></summary>
        <p>Travel insurance is strongly recommended for trekking and adventure tours. We can connect you with a partner insurer at checkout.</p>
      </details>
    </div>
  </div>
</section>

<!-- ── Newsletter ─────────────────────────────────────── -->
<section class="newsletter">
  <div class="container newsletter-row">
    <div>
      <h3>Early-bird tour deals, every week.</h3>
      <p>New tour packages and seasonal discounts — direct to your inbox.</p>
    </div>
    <form class="newsletter-form" novalidate>
      <label for="nlEmailTours" class="sr-only">Your email address</label>
      <input type="email" id="nlEmailTours" placeholder="you@example.com" required autocomplete="email">
      <button type="submit" class="btn btn-primary">Subscribe</button>
    </form>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script>
document.querySelectorAll('.pill').forEach(function(pill) {
  pill.addEventListener('click', function() {
    document.querySelectorAll('.pill').forEach(function(p) { p.classList.remove('pill--active'); });
    pill.classList.add('pill--active');
    var filter = pill.dataset.filter;
    document.querySelectorAll('.tour-card').forEach(function(card) {
      card.style.display = (filter === 'all' || card.dataset.cat === filter) ? '' : 'none';
    });
  });
});
</script>

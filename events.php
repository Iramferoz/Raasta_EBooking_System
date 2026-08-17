<?php
require_once __DIR__ . '/includes/data.php';

$currentPage    = 'events';
$pageTitle      = 'Events in Pakistan 2026 — Book Tickets Online | Raasta';
$pageDesc       = 'Browse and book tickets for concerts, sports, theatre, festivals and comedy shows across Pakistan. Karachi, Lahore, Islamabad — all in one place.';
$pageKeywords   = 'events Pakistan, concert tickets Pakistan, sports tickets, festival tickets Karachi Lahore Islamabad, book event tickets online';
$pageCanonical  = 'https://raasta.pk/events.php';
$pageImage      = 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?q=80&w=1200';
$breadcrumbs    = [['name' => 'Home', 'url' => '/'], ['name' => 'Events', 'url' => '/events.php']];

// Schema: EventSeries
$eventsSchema = [];
foreach ($events as $ev) {
    $eventsSchema[] = [
        '@type'    => 'Event',
        'name'     => $ev['title'],
        'startDate'=> '2026-08-23',
        'location' => ['@type' => 'Place', 'name' => $ev['venue']],
        'offers'   => ['@type' => 'Offer', 'price' => preg_replace('/[^0-9]/', '', $ev['price']), 'priceCurrency' => 'PKR', 'availability' => 'https://schema.org/InStock'],
        'image'    => $ev['img'],
        'description' => $ev['desc'],
    ];
}
?>

<!-- ── Schema: Events ──────────────────────────────── -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": <?php echo json_encode($eventsSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?>
}
</script>

<!-- ── Page Hero ─────────────────────────────────────── -->
s

<!-- ── Category Filter Pills ─────────────────────────── -->
<div class="container filter-strip" role="navigation" aria-label="Filter events by category">
  <?php foreach ($event_categories as $cat): ?>
    <button class="pill<?php echo $cat === 'All' ? ' pill--active' : ''; ?>" data-filter="<?php echo htmlspecialchars(strtolower($cat)); ?>">
      <?php echo htmlspecialchars($cat); ?>
    </button>
  <?php endforeach; ?>
</div>

<!-- ── Events Grid ───────────────────────────────────── -->
<main class="section" id="events-grid">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Upcoming</span>
        <h2>All events</h2>
      </div>
      <div class="sort-row">
        <label for="sortEvents" class="sr-only">Sort by</label>
        <select id="sortEvents" class="sort-select">
          <option>Date: soonest first</option>
          <option>Price: low to high</option>
          <option>Price: high to low</option>
          <option>Most popular</option>
        </select>
      </div>
    </div>

    <div class="events-grid" id="eventsGrid">
      <?php foreach ($events as $ev): ?>
        <article class="event-card" data-cat="<?php echo htmlspecialchars(strtolower($ev['cat'])); ?>" itemscope itemtype="https://schema.org/Event">
          <div class="event-card__media">
            <img
              src="<?php echo htmlspecialchars($ev['img']); ?>"
              alt="<?php echo htmlspecialchars($ev['title']); ?>"
              loading="lazy"
              width="400" height="240"
              itemprop="image">
            <span class="event-card__badge event-card__badge--<?php echo htmlspecialchars($ev['tag_type']); ?>"><?php echo htmlspecialchars($ev['tag']); ?></span>
            <span class="event-card__cat"><?php echo htmlspecialchars($ev['cat']); ?></span>
          </div>
          <div class="event-card__body">
            <h3 itemprop="name"><?php echo htmlspecialchars($ev['title']); ?></h3>
            <p class="event-card__desc" itemprop="description"><?php echo htmlspecialchars($ev['desc']); ?></p>
            <div class="event-card__meta">
              <span class="meta-item" itemprop="location" itemscope itemtype="https://schema.org/Place">
                <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="6" r="2.5" stroke="currentColor" stroke-width="1.4" fill="none"/><path d="M8 14s-5-4.5-5-8a5 5 0 0110 0c0 3.5-5 8-5 8z" stroke="currentColor" stroke-width="1.4" fill="none"/></svg>
                <span itemprop="name"><?php echo htmlspecialchars($ev['venue']); ?></span>
              </span>
              <span class="meta-item">
                <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><rect x="2" y="3" width="12" height="11" rx="2" stroke="currentColor" stroke-width="1.4" fill="none"/><path d="M5 1v3M11 1v3M2 7h12" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <time itemprop="startDate"><?php echo htmlspecialchars($ev['date']); ?></time>
                &nbsp;·&nbsp;<?php echo htmlspecialchars($ev['time']); ?>
              </span>
            </div>
            <div class="event-card__footer">
              <div class="price-block">
                <span class="price" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                  <span itemprop="price" content="<?php echo preg_replace('/[^0-9]/', '', $ev['price']); ?>"></span>
                  <meta itemprop="priceCurrency" content="PKR">
                  <?php echo htmlspecialchars($ev['price']); ?>
                </span>
                <span class="price-label">onwards</span>
              </div>
              <a href="signin.php" class="btn btn-primary">Book now</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="load-more-row">
      <button class="btn btn-outline" id="loadMoreEvents">Load more events</button>
    </div>
  </div>
</main>

<!-- ── Why Book Events on Raasta ─────────────────────── -->
<section class="section section-tinted" aria-label="Why book events on Raasta">
  <div class="container">
    <span class="eyebrow">The Raasta difference</span>
    <h2>Every ticket, guaranteed</h2>
    <div class="feature-grid feature-grid--4">
      <div class="feature-card">
        <span class="feature-icon" aria-hidden="true">🎟️</span>
        <h3>Instant e-ticket</h3>
        <p>Your ticket is on WhatsApp and SMS the moment you pay — no waiting, no printing.</p>
      </div>
      <div class="feature-card">
        <span class="feature-icon" aria-hidden="true">🔒</span>
        <h3>Secure payment</h3>
        <p>JazzCash, Easypaisa and all major cards — your payment is 3DS secured.</p>
      </div>
      <div class="feature-card">
        <span class="feature-icon" aria-hidden="true">🔄</span>
        <h3>Easy refunds</h3>
        <p>If the event is cancelled, your refund is processed automatically within 48 hours.</p>
      </div>
      <div class="feature-card">
        <span class="feature-icon" aria-hidden="true">📱</span>
        <h3>No app needed</h3>
        <p>Buy and show your ticket from any browser — the app is optional, not required.</p>
      </div>
    </div>
  </div>
</section>

<!-- ── Newsletter ─────────────────────────────────────── -->
<section class="newsletter" aria-label="Subscribe for event alerts">
  <div class="container newsletter-row">
    <div>
      <h3>Never miss a show.</h3>
      <p>Weekly event alerts for your city — no spam, unsubscribe in one click.</p>
    </div>
    <form class="newsletter-form" novalidate>
      <label for="nlEmail" class="sr-only">Your email address</label>
      <input type="email" id="nlEmail" placeholder="you@example.com" required autocomplete="email">
      <button type="submit" class="btn btn-primary">Get alerts</button>
    </form>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script>
// Category filter
document.querySelectorAll('.pill').forEach(function(pill) {
  pill.addEventListener('click', function() {
    document.querySelectorAll('.pill').forEach(function(p) { p.classList.remove('pill--active'); });
    pill.classList.add('pill--active');
    var filter = pill.dataset.filter;
    document.querySelectorAll('.event-card').forEach(function(card) {
      if (filter === 'all' || card.dataset.cat === filter) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  });
});
</script>

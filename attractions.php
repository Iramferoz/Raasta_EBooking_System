<?php
require_once __DIR__ . '/includes/data.php';

$currentPage   = 'attractions';
$pageTitle     = 'Attractions in Pakistan — Book Entry Tickets Online | Raasta';
$pageDesc      = 'Book tickets for Pakistan\'s top attractions: Lahore Fort, Badshahi Mosque, museums, parks, safari parks and more. Skip the queue, book online.';
$pageKeywords  = 'attractions Pakistan, tourist places Pakistan, Lahore Fort tickets, Pakistan museum tickets, book attraction tickets online, tourist sites Karachi Lahore Islamabad';
$pageCanonical = 'https://raasta.pk/attractions.php';
$pageImage     = 'https://images.unsplash.com/photo-1545152090-7b5d7de4e5ea?q=80&w=1200';
$breadcrumbs   = [['name' => 'Home', 'url' => '/'], ['name' => 'Attractions', 'url' => '/attractions.php']];

require_once __DIR__ . '/includes/header.php';
?>

<!-- ── Schema: TouristAttraction list ─────────────────── -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    <?php foreach ($attractions as $i => $a): ?>
    {
      "@type": "TouristAttraction",
      "name": "<?php echo addslashes($a['title']); ?>",
      "description": "<?php echo addslashes($a['desc']); ?>",
      "image": "<?php echo $a['img']; ?>",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "<?php echo addslashes(explode('·', $a['location'])[1] ?? 'Pakistan'); ?>",
        "addressCountry": "PK"
      },
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "<?php echo $a['rating']; ?>",
        "reviewCount": "<?php echo preg_replace('/[^0-9]/', '', $a['reviews']); ?>"
      }
    }<?php echo $i < count($attractions) - 1 ? ',' : ''; ?>
    <?php endforeach; ?>
  ]
}
</script>

<!-- ── Page Hero ──────────────────────────────────────── -->


<!-- ── Category Filter ────────────────────────────────── -->
<div class="container filter-strip" role="navigation" aria-label="Filter attractions by type">
  <?php foreach ($attraction_categories as $cat): ?>
    <button class="pill<?php echo $cat === 'All' ? ' pill--active' : ''; ?>" data-filter="<?php echo htmlspecialchars(strtolower($cat)); ?>">
      <?php echo htmlspecialchars($cat); ?>
    </button>
  <?php endforeach; ?>
</div>

<!-- ── Stats bar ──────────────────────────────────────── -->
<div class="container">
  <div class="stats-bar">
    <div class="stat-item"><strong>200+</strong><span>Attractions listed</span></div>
    <div class="stat-item"><strong>38</strong><span>Cities covered</span></div>
    <div class="stat-item"><strong>4.7★</strong><span>Avg visitor rating</span></div>
    <div class="stat-item"><strong>50K+</strong><span>Tickets booked monthly</span></div>
  </div>
</div>

<!-- ── Attractions Grid ───────────────────────────────── -->
<main class="section" id="attractions-grid">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Explore</span>
        <h2>Top attractions</h2>
      </div>
      <div class="sort-row">
        <label for="sortAttr" class="sr-only">Sort by</label>
        <select id="sortAttr" class="sort-select">
          <option>Most popular</option>
          <option>Price: low to high</option>
          <option>Top rated</option>
        </select>
      </div>
    </div>

    <div class="attractions-grid" id="attractionsGrid">
      <?php foreach ($attractions as $a): ?>
        <article class="attraction-card" data-cat="<?php echo htmlspecialchars(strtolower($a['cat'])); ?>" itemscope itemtype="https://schema.org/TouristAttraction">
          <div class="attraction-card__media">
            <img
              src="<?php echo htmlspecialchars($a['img']); ?>"
              alt="<?php echo htmlspecialchars($a['title']); ?>"
              loading="lazy"
              width="400" height="260"
              itemprop="image">
            <span class="attraction-card__badge"><?php echo htmlspecialchars($a['badge']); ?></span>
            <span class="attraction-card__cat"><?php echo htmlspecialchars($a['cat']); ?></span>
          </div>
          <div class="attraction-card__body">
            <div class="attraction-card__rating" itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
              <span class="stars" aria-label="<?php echo htmlspecialchars($a['rating']); ?> out of 5 stars">
                <meta itemprop="ratingValue" content="<?php echo htmlspecialchars($a['rating']); ?>">
                <meta itemprop="reviewCount" content="<?php echo preg_replace('/[^0-9]/', '', $a['reviews']); ?>">
                ★ <?php echo htmlspecialchars($a['rating']); ?>
              </span>
              <span class="review-count">(<?php echo htmlspecialchars($a['reviews']); ?> reviews)</span>
            </div>
            <h3 itemprop="name"><?php echo htmlspecialchars($a['title']); ?></h3>
            <p class="attraction-card__desc" itemprop="description"><?php echo htmlspecialchars($a['desc']); ?></p>
            <div class="attraction-card__meta">
              <span class="meta-item">
                <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="6" r="2.5" stroke="currentColor" stroke-width="1.4" fill="none"/><path d="M8 14s-5-4.5-5-8a5 5 0 0110 0c0 3.5-5 8-5 8z" stroke="currentColor" stroke-width="1.4" fill="none"/></svg>
                <?php echo htmlspecialchars($a['location']); ?>
              </span>
              <span class="meta-item">
                <svg class="icon" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.4" fill="none"/><path d="M8 4v4l3 2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <?php echo htmlspecialchars($a['hours']); ?>
              </span>
            </div>
            <div class="attraction-card__footer">
              <div class="price-block">
                <span class="price"><?php echo htmlspecialchars($a['price']); ?></span>
                <span class="price-label">per person</span>
              </div>
              <a href="signin.php" class="btn btn-primary">Book entry</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<!-- ── Travel Tips ────────────────────────────────────── -->
<section class="section section-tinted" aria-label="Travel tips">
  <div class="container">
    <span class="eyebrow">Visitor guide</span>
    <h2>Tips before you go</h2>
    <div class="tips-grid">
      <div class="tip-card">
        <span class="tip-icon" aria-hidden="true">🕌</span>
        <h3>Dress respectfully</h3>
        <p>Many historical and religious sites require covered shoulders and knees. Carry a scarf just in case.</p>
      </div>
      <div class="tip-card">
        <span class="tip-icon" aria-hidden="true">🌅</span>
        <h3>Go early or at sunset</h3>
        <p>Most monuments are far less crowded at opening time — and the light is better for photos too.</p>
      </div>
      <div class="tip-card">
        <span class="tip-icon" aria-hidden="true">📱</span>
        <h3>Show e-ticket at entry</h3>
        <p>Your booking confirmation on WhatsApp or SMS is your entry pass — no printing needed.</p>
      </div>
      <div class="tip-card">
        <span class="tip-icon" aria-hidden="true">💧</span>
        <h3>Carry water</h3>
        <p>Pakistan's summer heat is intense. Most open-air heritage sites don't have reliable refreshment stalls.</p>
      </div>
    </div>
  </div>
</section>

<!-- ── Newsletter ─────────────────────────────────────── -->
<section class="newsletter">
  <div class="container newsletter-row">
    <div>
      <h3>Discover hidden gems near you.</h3>
      <p>Weekly picks of under-visited attractions across Pakistan — delivered to your inbox.</p>
    </div>
    <form class="newsletter-form" novalidate>
      <label for="nlEmailAttr" class="sr-only">Your email address</label>
      <input type="email" id="nlEmailAttr" placeholder="you@example.com" required autocomplete="email">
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
    document.querySelectorAll('.attraction-card').forEach(function(card) {
      card.style.display = (filter === 'all' || card.dataset.cat === filter) ? '' : 'none';
    });
  });
});
</script>

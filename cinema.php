<?php
$currentPage   = 'cinema';
$pageTitle     = 'Cinema Tickets Pakistan — Book Movie Tickets Online | Raasta';
$pageDesc      = 'Book verified cinema tickets across Pakistan. Nueplex, Cinepax, Centaurus and 120+ halls. Pick your seat, pay by JazzCash or card — e-ticket on WhatsApp instantly.';
$pageKeywords  = 'cinema tickets Pakistan, movie tickets online, book cinema tickets Karachi Lahore Islamabad, Nueplex tickets, Cinepax tickets, IMAX Pakistan';
$pageCanonical = 'https://raasta.pk/cinema.php';
$pageImage     = 'https://images.unsplash.com/photo-1489599162946-4dc5f36e1024?q=80&w=1200';
$breadcrumbs   = [['name' => 'Home', 'url' => '/'], ['name' => 'Cinema', 'url' => '/cinema.php']];
require_once __DIR__ . '/includes/data.php';

?>

<!-- ── Schema: Movie events ───────────────────────────────── -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    <?php foreach ($showtimes as $i => $s): ?>
    {
      "@type": "ScreeningEvent",
      "name": "<?php echo addslashes($s['movie']); ?>",
      "startDate": "2026-08-17T<?php echo substr($s['time'], -8, 5); ?>:00",
      "location": {
        "@type": "MovieTheater",
        "name": "<?php echo addslashes($s['cinema']); ?>",
        "address": {"@type": "PostalAddress", "addressCountry": "PK"}
      },
      "offers": {
        "@type": "Offer",
        "price": "<?php echo preg_replace('/[^0-9]/', '', $s['price']); ?>",
        "priceCurrency": "PKR"
      },
      "workPresented": {
        "@type": "Movie",
        "name": "<?php echo addslashes($s['movie']); ?>",
        "genre": "<?php echo addslashes($s['tag']); ?>"
      }
    }<?php echo $i < count($showtimes) - 1 ? ',' : ''; ?>
    <?php endforeach; ?>
  ]
}
</script>

<!-- ── Cinema page hero ───────────────────────────────────── -->
<!-- <section class="page-hero page-hero--cinema" aria-labelledby="cinema-hero-title">
  <div class="container page-hero-inner">
    <span class="eyebrow">120+ verified cinemas across Pakistan</span>
    <h1 id="cinema-hero-title">Pick your seat.<br>Pay once. Walk in.</h1>
    <p class="page-hero-sub">No touts, no counters, no guesswork. Your e-ticket arrives on WhatsApp the moment you pay.</p>

    <form class="search-card search-card--inline" role="search" action="#showing" method="get">
      <div class="search-tabs">
        <button type="button" class="tab active">Movie</button>
        <button type="button" class="tab">Cinema</button>
      </div>
      <div class="search-fields">
        <label class="field">
          <span>City</span>
          <input type="text" name="city" value="Islamabad" placeholder="Choose a city" list="cinemaCity">
          <datalist id="cinemaCity">
            <option>Karachi</option><option>Lahore</option><option>Islamabad</option>
            <option>Rawalpindi</option><option>Faisalabad</option><option>Multan</option>
          </datalist>
        </label>
        <span class="field-divider" aria-hidden="true">⇄</span>
        <label class="field">
          <span>Movie or cinema</span>
          <input type="text" name="query" placeholder="Search movies or cinemas">
        </label>
        <label class="field field-date">
          <span>Date</span>
          <input type="date" name="date">
        </label>
        <button type="submit" class="btn btn-primary btn-search">🔍 Search shows</button>
      </div>
    </form>
  </div>
</section> -->

<!-- ── Cinema spotlights ──────────────────────────────────── -->
<section class="section" id="cinemas" aria-labelledby="cinemas-heading">
  <div class="container">
    <span class="eyebrow">Where Raasta screens</span>
    <h2 id="cinemas-heading">From the multiplex to your mohalla</h2>
    <p class="section-sub">Our network reaches the halls people actually watch in — including the local cinemas the big apps skip.</p>

    <div class="spotlight-grid">
      <?php foreach ($spotlights as $spot): ?>
        <article class="spotlight-card" itemscope itemtype="https://schema.org/MovieTheater">
          <img
            src="<?php echo htmlspecialchars($spot['img']); ?>"
            alt="<?php echo htmlspecialchars($spot['title']); ?>"
            loading="lazy" width="400" height="260"
            itemprop="image">
          <div class="spotlight-overlay">
            <span><?php echo htmlspecialchars($spot['city']); ?></span>
            <h3 itemprop="name"><?php echo htmlspecialchars($spot['title']); ?></h3>
            <p itemprop="description"><?php echo htmlspecialchars($spot['desc']); ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Now showing ───────────────────────────────────────── -->
<section class="section section-tinted" id="showing" aria-labelledby="showing-heading">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Now showing</span>
        <h2 id="showing-heading">Book your show</h2>
        <p class="section-sub">Showtimes and the lowest available seat price for each movie, today and tomorrow.</p>
      </div>
      <div class="sort-row">
        <select class="sort-select" aria-label="Filter by format">
          <option>All formats</option>
          <option>2D</option><option>3D</option><option>IMAX</option><option>4DX</option>
        </select>
      </div>
    </div>

    <div class="show-grid">
      <?php foreach ($showtimes as $show): ?>
        <article class="show-card" itemscope itemtype="https://schema.org/ScreeningEvent">
          <div class="show-card-top">
            <div>
              <h3 itemprop="name"><?php echo htmlspecialchars($show['movie']); ?></h3>
              <p class="show-cinema" itemprop="location"><?php echo htmlspecialchars($show['cinema']); ?></p>
            </div>
            <span class="tag"><?php echo htmlspecialchars($show['tag']); ?></span>
          </div>
          <div class="show-card-mid">
            <span><time><?php echo htmlspecialchars($show['time']); ?></time> · <?php echo htmlspecialchars($show['format']); ?></span>
            <div class="price" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
              <span itemprop="price" content="<?php echo preg_replace('/[^0-9]/', '', $show['price']); ?>"></span>
              <meta itemprop="priceCurrency" content="PKR">
              <?php echo htmlspecialchars($show['price']); ?>
              <span>per seat</span>
            </div>
          </div>
          <a href="signin.php" class="btn btn-solid btn-block">Select seats</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Why Raasta ─────────────────────────────────────────── -->
<section class="section" id="why" aria-labelledby="why-heading">
  <div class="container">
    <span class="eyebrow">Why Raasta</span>
    <h2 id="why-heading">Built for how Pakistan actually watches movies</h2>
    <div class="feature-grid">
      <?php foreach ($features as $feature): ?>
        <div class="feature-card">
          <span class="feature-icon" aria-hidden="true">
            <?php
            $icons = ['check' => '✓', 'shield' => '🛡', 'tag' => 'Rs', 'signal' => '📶'];
            echo $icons[$feature['icon']] ?? '★';
            ?>
          </span>
          <h3><?php echo htmlspecialchars($feature['title']); ?></h3>
          <p><?php echo htmlspecialchars($feature['desc']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── How it works ──────────────────────────────────────── -->
<section class="section section-tinted" id="how-it-works" aria-labelledby="how-heading">
  <div class="container">
    <span class="eyebrow">Booking in 3 steps</span>
    <h2 id="how-heading">From search to seat, in minutes</h2>
    <div class="steps-row">
      <?php foreach ($steps as $i => $step): ?>
        <div class="step">
          <span class="step-no"><?php echo htmlspecialchars($step['no']); ?></span>
          <h3><?php echo htmlspecialchars($step['title']); ?></h3>
          <p><?php echo htmlspecialchars($step['desc']); ?></p>
        </div>
        <?php if ($i < count($steps) - 1): ?><span class="step-connector" aria-hidden="true"></span><?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── FAQs ─────────────────────────────────────────────── -->
<section class="section" id="faqs" aria-labelledby="faq-heading">
  <div class="container">
    <span class="eyebrow">Good to know</span>
    <h2 id="faq-heading">Frequently asked questions</h2>
    <div class="faq-list" itemscope itemtype="https://schema.org/FAQPage">
      <?php foreach ($faqs as $i => $faq): ?>
        <details class="faq-item" <?php echo $i === 0 ? 'open' : ''; ?> itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <summary>
            <span itemprop="name"><?php echo htmlspecialchars($faq['q']); ?></span>
            <span class="faq-icon" aria-hidden="true"></span>
          </summary>
          <div itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
            <p itemprop="text"><?php echo htmlspecialchars($faq['a']); ?></p>
          </div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
// Default SEO values — override by setting these before requiring header.php
$pageTitle       = $pageTitle       ?? 'Raasta — Book Tickets Online in Pakistan | Cinema, Events, Tours & Attractions';
$pageDesc        = $pageDesc        ?? 'Raasta is Pakistan\'s trusted e-ticketing platform. Book cinema tickets, event passes, attraction entries and tour packages online. Secure payment via JazzCash, Easypaisa & cards.';
$pageKeywords    = $pageKeywords    ?? 'book tickets Pakistan, cinema tickets, events Pakistan, attractions Pakistan, tours Pakistan, online ticket booking, JazzCash tickets';
$pageCanonical   = $pageCanonical   ?? 'https://raasta.pk/' . basename($_SERVER['PHP_SELF']);
$pageImage       = $pageImage       ?? 'https://raasta.pk/assets/img/og-default.jpg';
$pageType        = $pageType        ?? 'website';
$breadcrumbs     = $breadcrumbs     ?? [['name' => 'Home', 'url' => '/']];
$currentPage     = $currentPage     ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- ── Primary Meta ─────────────────────────────────── -->
<title><?php echo htmlspecialchars($pageTitle); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($pageDesc); ?>">
<meta name="keywords"    content="<?php echo htmlspecialchars($pageKeywords); ?>">
<meta name="author"      content="Raasta Pakistan">
<meta name="robots"      content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<link rel="canonical"    href="<?php echo htmlspecialchars($pageCanonical); ?>">

<!-- ── Open Graph ───────────────────────────────────── -->
<meta property="og:type"        content="<?php echo htmlspecialchars($pageType); ?>">
<meta property="og:title"       content="<?php echo htmlspecialchars($pageTitle); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
<meta property="og:image"       content="<?php echo htmlspecialchars($pageImage); ?>">
<meta property="og:url"         content="<?php echo htmlspecialchars($pageCanonical); ?>">
<meta property="og:site_name"   content="Raasta Pakistan">
<meta property="og:locale"      content="en_PK">

<!-- ── Twitter Card ─────────────────────────────────── -->
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:title"       content="<?php echo htmlspecialchars($pageTitle); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
<meta name="twitter:image"       content="<?php echo htmlspecialchars($pageImage); ?>">
<meta name="twitter:site"        content="@RaastaPK">

<!-- ── Schema.org JSON-LD ───────────────────────────── -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Raasta Pakistan",
  "url": "https://raasta.pk",
  "logo": "https://raasta.pk/assets/img/logo.svg",
  "description": "<?php echo addslashes($pageDesc); ?>",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+92-300-0000000",
    "contactType": "Customer Service",
    "areaServed": "PK",
    "availableLanguage": ["English", "Urdu"]
  },
  "sameAs": [
    "https://facebook.com/RaastaPK",
    "https://instagram.com/RaastaPK",
    "https://twitter.com/RaastaPK"
  ]
}
</script>

<?php if (!empty($breadcrumbs)): ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    <?php foreach ($breadcrumbs as $i => $crumb): ?>
    {
      "@type": "ListItem",
      "position": <?php echo $i + 1; ?>,
      "name": "<?php echo addslashes($crumb['name']); ?>",
      "item": "https://raasta.pk<?php echo addslashes($crumb['url']); ?>"
    }<?php echo $i < count($breadcrumbs) - 1 ? ',' : ''; ?>
    <?php endforeach; ?>
  ]
}
</script>
<?php endif; ?>

<!-- ── Performance: Preconnects ─────────────────────── -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://images.unsplash.com">

<!-- ── Fonts: display=swap for performance ──────────── -->
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,500&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- ── CSS ──────────────────────────────────────────── -->
<link rel="stylesheet" href="assets/css/style.css">

<!-- ── Favicon ──────────────────────────────────────── -->
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'><path d='M8 28 L20 8 L32 28' stroke='%23E7A33E' stroke-width='3' stroke-linecap='round' stroke-linejoin='round' fill='none'/><circle cx='20' cy='20' r='4.5' fill='%231F4D3D'/></svg>">

<!-- ── Theme Color ──────────────────────────────────── -->
<meta name="theme-color" content="#122E24">
</head>
<body>

<div class="topstrip">
  Cinema week special — flat 20% off Thursday &amp; Friday shows · use code <strong>SCREEN20</strong>
</div>

<header class="nav" role="banner">
  <div class="container">
    <a href="index.php" class="brand" aria-label="Raasta Pakistan — Home">
      <svg class="brand-mark" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" width="40" height="40">
        <path d="M8 28 L20 8 L32 28" stroke="#E7A33E" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="20" cy="20" r="4.5" fill="#1F4D3D"/>
        <path d="M12 30h16" stroke="#1F4D3D" stroke-width="3" stroke-linecap="round"/>
      </svg>
      <span class="brand-name">Raa<em>sta</em></span>
      <span class="brand-tag">Pakistan</span>
    </a>

    <div class="nav-cta">
        <a href="partner.php" class="btn btn-ghost">Become a Partner</a>
      <a href="signin.php" class="btn btn-ghost">Sign in</a>
      <a href="signup.php" class="btn btn-primary">Sign up</a>
    </div>
  </div>
</header>

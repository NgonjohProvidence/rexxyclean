<?php
declare(strict_types=1);

require_once __DIR__ . '/config/security.php';
start_secure_session();
$services = require __DIR__ . '/config/services.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#08295f">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="description" content="Request a custom cleaning quote for your home, office, or rental in Ottawa or Gatineau. Bexxy will discuss scope and pricing with you.">
    <title>Custom Cleaning Quotes | Ottawa &amp; Gatineau | Bexxy</title>
    <link rel="canonical" href="https://bexxycareandclean.ca/pricing.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_CA">
    <meta property="og:site_name" content="Bexxy Care and Clean">
    <meta property="og:title" content="Custom Cleaning Quotes | Ottawa &amp; Gatineau">
    <meta property="og:description" content="Request a custom quote based on your space, priorities, and preferred cleaning schedule.">
    <meta property="og:url" content="https://bexxycareandclean.ca/pricing.php">
    <meta property="og:image" content="https://bexxycareandclean.ca/image/bexxy-room.png">
    <meta property="og:image:alt" content="A professional cleaner carefully cleaning a bright window">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css?v=15">
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {"@type": "WebPage", "@id": "https://bexxycareandclean.ca/pricing.php#webpage", "url": "https://bexxycareandclean.ca/pricing.php", "name": "Custom Cleaning Quotes", "about": {"@id": "https://bexxycareandclean.ca/#organization"}, "inLanguage": "en-CA"},
        {"@type": "BreadcrumbList", "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://bexxycareandclean.ca/"},
          {"@type": "ListItem", "position": 2, "name": "Custom quotes", "item": "https://bexxycareandclean.ca/pricing.php"}
        ]}
      ]
    }
    </script>
</head>
<body>
    <header class="site-header site-header--public">
        <a class="brand" href="index.php" aria-label="Bexxy Care and Clean home">
            <img src="image/download.png" alt="Bexxy Care and Clean" width="1200" height="350">
        </a>
        <button class="nav-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false" aria-label="Toggle navigation menu">
            <span class="nav-toggle-icon" aria-hidden="true"></span>
        </button>
        <nav class="primary-nav" id="primary-navigation" aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="pricing.php" aria-current="page">Pricing</a>
            <a href="index.php#contact">Contact</a>
            <a class="nav-cta" href="booking.php">Book now <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main class="content-page page-shell">
        <section class="content-hero">
            <div class="eyebrow"><span class="eyebrow-star" aria-hidden="true">✳</span> A quote made for you</div>
            <h1>Cleaning that fits<br><span class="headline-accent">your preferences.</span></h1>
            <p>There are no fixed prices listed. Tell us about your space, the tasks you want, and what matters to you. Bexxy will contact you to discuss the details and agree on a custom quote before confirming your service.</p>
            <a class="button button-primary" href="booking.php">Request a custom quote <span aria-hidden="true">↗</span></a>
        </section>

        <section class="content-section" aria-labelledby="quote-services-heading">
            <div class="eyebrow">Services</div>
            <h2 id="quote-services-heading">Tell us what<br><span class="headline-accent">you have in mind.</span></h2>
            <div class="pricing-grid">
                <?php foreach ($services as $slug => $label): ?>
                    <article class="pricing-card">
                        <h3><?= escape_html($label) ?></h3>
                        <p>Share your space, priorities, and preferred timing. We’ll discuss the scope and pricing with you directly.</p>
                        <a class="text-link" href="booking.php?service=<?= rawurlencode((string) $slug) ?>">Request this service <span aria-hidden="true">↗</span></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="content-section content-process" aria-labelledby="quote-process-heading">
            <div>
                <div class="eyebrow">A straightforward conversation</div>
                <h2 id="quote-process-heading">Your needs,<br><span class="headline-accent">your quote.</span></h2>
            </div>
            <div class="content-copy">
                <p>Use the booking form to describe your space, preferred service, priorities, and any extra tasks. You can also call or email Bexxy directly.</p>
                <p>Bexxy will contact you to discuss your preferences, the work involved, availability, and pricing. No service is confirmed until you have discussed and agreed on the details.</p>
                <p>Submitting a request does not confirm an appointment or take payment.</p>
                <a class="text-link" href="index.php#contact">Contact Bexxy <span aria-hidden="true">↗</span></a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-bottom page-shell">
            <p>© 2026 Bexxy Care and Clean</p>
            <a class="footer-phone" href="tel:+16132291045">+1 613-229-1045</a>
            <nav class="footer-page-links" aria-label="Footer navigation">
                <a href="services.php">Services</a>
                <a href="booking.php">Book a cleaning</a>
                <a href="privacy.php">Privacy notice</a>
            </nav>
        </div>
    </footer>
    <script src="navigation.js?v=3" defer></script>
    <script src="language.js?v=13" defer></script>
</body>
</html>

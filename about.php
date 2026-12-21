<?php
declare(strict_types=1);

require_once __DIR__ . '/config/security.php';
start_secure_session();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#08295f">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="description" content="Learn about Bexxy Care and Clean’s residential, commercial, deep, move, rental, and recurring cleaning services in Ottawa and Gatineau.">
    <title>About Bexxy — Bexxy Care and Clean</title>
    <link rel="canonical" href="https://bexxycareandclean.ca/about.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_CA">
    <meta property="og:site_name" content="Bexxy Care and Clean">
    <meta property="og:title" content="About Bexxy Care and Clean">
    <meta property="og:description" content="Learn about Bexxy's cleaning services for homes, workplaces, and rentals in Ottawa and Gatineau.">
    <meta property="og:url" content="https://bexxycareandclean.ca/about.php">
    <meta property="og:image" content="https://bexxycareandclean.ca/image/bexxy-room.png">
    <meta property="og:image:alt" content="A professional cleaner carefully cleaning a bright window">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="apple-touch-icon" sizes="180x180" href="image/bexxy-logo.png">
    <link rel="icon" type="image/png" sizes="32x32" href="image/bexxy-logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css?v=15">
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {"@type": "AboutPage", "@id": "https://bexxycareandclean.ca/about.php#webpage", "url": "https://bexxycareandclean.ca/about.php", "name": "About Bexxy Care and Clean", "about": {"@id": "https://bexxycareandclean.ca/#organization"}, "inLanguage": "en-CA"},
        {"@type": "BreadcrumbList", "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://bexxycareandclean.ca/"},
          {"@type": "ListItem", "position": 2, "name": "About", "item": "https://bexxycareandclean.ca/about.php"}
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
            <a href="about.php" aria-current="page">About</a>
            <a href="services.php">Services</a>
            <a href="pricing.php">Pricing</a>
            <a href="index.php#contact">Contact</a>
            <a class="nav-cta" href="booking.php">Book now <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main class="content-page about-page page-shell">
        <section class="content-hero about-hero">
            <div class="about-hero-copy">
                <div class="eyebrow"><span class="eyebrow-star" aria-hidden="true">✳</span> About Bexxy Care and Clean</div>
                <h1>Thoughtful cleaning<br>for <span class="headline-accent">everyday spaces.</span></h1>
                <p>Bexxy Care and Clean provides cleaning for homes, workplaces, and short-term rentals in Ottawa and Gatineau. From regular upkeep to deep and move-related cleaning, tell us about your space and we’ll help you plan the right service.</p>
                <div class="about-hero-actions">
                    <a class="button button-primary" href="booking.php">Request a cleaning <span aria-hidden="true">↗</span></a>
                    <a class="text-link" href="#about-approach">How we work <span aria-hidden="true">↓</span></a>
                </div>
            </div>
            <figure class="about-hero-image">
                <img src="image/bexxy-room.png" alt="A Bexxy cleaner carefully cleaning a bright window" width="768" height="1152" fetchpriority="high">
                <figcaption>Care for the spaces you use every day.</figcaption>
            </figure>
        </section>

        <section class="about-intro content-section" aria-labelledby="about-intro-heading">
            <div class="eyebrow">Who we are</div>
            <h2 id="about-intro-heading">A clean that fits<br><span class="headline-accent">your real life.</span></h2>
            <p class="about-intro-copy">Every home, workplace, and rental has different needs. Bexxy offers a range of cleaning services, so you can describe the space, the areas to focus on, and the timing you have in mind. We’ll review your request and discuss the details with you before an appointment is confirmed.</p>
        </section>

        <section class="content-section about-services" aria-labelledby="about-spaces-heading">
            <div class="eyebrow">Cleaning services</div>
            <h2 id="about-spaces-heading">Support for the spaces<br><span class="headline-accent">that matter to you.</span></h2>
            <div class="content-card-grid">
                <article class="content-card">
                    <span class="about-card-label">At home</span>
                    <h3>Residential and deep cleaning</h3>
                    <p>Request cleaning for a house or apartment, from regular upkeep to a more detailed clean. Tell us which rooms need attention and share any priorities.</p>
                </article>
                <article class="content-card">
                    <span class="about-card-label">At work</span>
                    <h3>Commercial spaces</h3>
                    <p>Describe your office or business space, the areas to be cleaned, and the schedule you would like to discuss.</p>
                </article>
                <article class="content-card">
                    <span class="about-card-label">Moving and hosting</span>
                    <h3>Move and rental cleaning</h3>
                    <p>Plan a clean before or after a move, between short-term rental stays, or ahead of a guest’s arrival. Include any timing details in your request.</p>
                </article>
                <article class="content-card">
                    <span class="about-card-label">Ongoing care</span>
                    <h3>Regular maintenance</h3>
                    <p>Ask about recurring cleaning to help keep your space in good shape. Share whether you are considering weekly or monthly visits.</p>
                </article>
            </div>
            <a class="text-link about-services-link" href="services.php">Explore each service in detail <span aria-hidden="true">↗</span></a>
        </section>

        <section class="about-approach content-section" id="about-approach" aria-labelledby="about-process-heading">
            <div class="about-approach-intro">
                <div class="eyebrow">A clear, simple process</div>
                <h2 id="about-process-heading">Start with what<br><span class="headline-accent">you need.</span></h2>
                <p>We make it easy to explain the job before deciding on a service.</p>
                <a class="text-link" href="pricing.php">Learn about custom quotes <span aria-hidden="true">↗</span></a>
            </div>
            <ol class="about-steps">
                <li>
                    <span class="about-step-number">01</span>
                    <div><h3>Tell us about your space</h3><p>Choose a service and share the rooms, priorities, and preferred date in your request.</p></div>
                </li>
                <li>
                    <span class="about-step-number">02</span>
                    <div><h3>Discuss the details</h3><p>We’ll follow up to discuss the scope, availability, and any extra tasks or custom quotes.</p></div>
                </li>
                <li>
                    <span class="about-step-number">03</span>
                    <div><h3>Confirm before we schedule</h3><p>Your request is not an appointment or a payment. The appointment and final price are confirmed with you first.</p></div>
                </li>
            </ol>
        </section>

        <section class="about-contact content-contact" aria-labelledby="about-contact-heading">
            <div>
                <div class="eyebrow">Ottawa and Gatineau</div>
                <h2 id="about-contact-heading">Let’s talk about your space.</h2>
                <p>Have a question before you send a request? Call or email Bexxy Care and Clean.</p>
                <div class="about-contact-links">
                    <a href="tel:+16132291045">+1 613-229-1045</a>
                    <a href="mailto:bexxycare.and.clean26@gmail.com">bexxycare.and.clean26@gmail.com</a>
                </div>
            </div>
            <a class="button button-dark" href="booking.php">Send a request <span aria-hidden="true">↗</span></a>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-content page-shell">
            <div class="footer-intro">
                <a class="brand footer-brand" href="index.php" aria-label="Bexxy Care and Clean home"><img src="image/download.png" alt="" width="1200" height="350"></a>
                <p>Cleaning for homes, workplaces, and short-term rentals in Ottawa and Gatineau.</p>
            </div>
            <section class="footer-column" aria-labelledby="about-footer-contact-heading">
                <h2 id="about-footer-contact-heading">Contact</h2>
                <a href="tel:+16132291045">+1 613-229-1045</a>
                <a href="mailto:bexxycare.and.clean26@gmail.com">bexxycare.and.clean26@gmail.com</a>
            </section>
            <section class="footer-column" aria-labelledby="about-footer-links-heading">
                <h2 id="about-footer-links-heading">Explore</h2>
                <a href="services.php">Cleaning services</a>
                <a href="pricing.php">Custom quotes</a>
                <a href="booking.php">Send a request</a>
            </section>
        </div>
        <div class="footer-bottom page-shell">
            <p>© <span id="copyright-year">2026</span> Bexxy Care and Clean</p>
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

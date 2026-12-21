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
    <meta name="description" content="Explore residential, deep, commercial, move-in, rental, and recurring cleaning in Ottawa and Gatineau. Request a custom quote from Bexxy.">
    <title>Cleaning Services in Ottawa &amp; Gatineau | Bexxy Care and Clean</title>
    <link rel="canonical" href="https://bexxycareandclean.ca/services.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_CA">
    <meta property="og:site_name" content="Bexxy Care and Clean">
    <meta property="og:title" content="Cleaning Services in Ottawa &amp; Gatineau">
    <meta property="og:description" content="Residential, deep, commercial, move-in, rental, and recurring cleaning from Bexxy Care and Clean.">
    <meta property="og:url" content="https://bexxycareandclean.ca/services.php">
    <meta property="og:image" content="https://bexxycareandclean.ca/image/services/residential-cleaning.jpg">
    <meta property="og:image:width" content="700">
    <meta property="og:image:height" content="467">
    <meta property="og:image:alt" content="Professional residential cleaning service">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css?v=15">
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "CollectionPage",
          "@id": "https://bexxycareandclean.ca/services.php#webpage",
          "url": "https://bexxycareandclean.ca/services.php",
          "name": "Cleaning Services in Ottawa and Gatineau",
          "description": "Residential, deep, commercial, move-in, rental, and recurring cleaning services.",
          "about": {"@id": "https://bexxycareandclean.ca/#organization"},
          "inLanguage": "en-CA"
        },
        {
          "@type": "BreadcrumbList",
          "itemListElement": [
            {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://bexxycareandclean.ca/"},
            {"@type": "ListItem", "position": 2, "name": "Cleaning services", "item": "https://bexxycareandclean.ca/services.php"}
          ]
        },
        {
          "@type": "ItemList",
          "name": "Bexxy cleaning services",
          "itemListElement": [
            {"@type": "ListItem", "position": 1, "item": {"@type": "Service", "name": "Residential cleaning", "url": "https://bexxycareandclean.ca/services.php#residential"}},
            {"@type": "ListItem", "position": 2, "item": {"@type": "Service", "name": "Deep cleaning", "url": "https://bexxycareandclean.ca/services.php#deep"}},
            {"@type": "ListItem", "position": 3, "item": {"@type": "Service", "name": "Commercial cleaning", "url": "https://bexxycareandclean.ca/services.php#commercial"}},
            {"@type": "ListItem", "position": 4, "item": {"@type": "Service", "name": "Move-in and move-out cleaning", "url": "https://bexxycareandclean.ca/services.php#move"}},
            {"@type": "ListItem", "position": 5, "item": {"@type": "Service", "name": "Short-term rental cleaning", "url": "https://bexxycareandclean.ca/services.php#rental"}},
            {"@type": "ListItem", "position": 6, "item": {"@type": "Service", "name": "Regular maintenance cleaning", "url": "https://bexxycareandclean.ca/services.php#maintenance"}}
          ]
        }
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
            <a href="services.php" aria-current="page">Services</a>
            <a href="pricing.php">Pricing</a>
            <a href="index.php#contact">Contact</a>
            <a class="nav-cta" href="booking.php">Book now <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main class="content-page services-page page-shell">
        <section class="services-page-hero">
            <div class="eyebrow"><span class="eyebrow-star" aria-hidden="true">✳</span> Cleaning for Ottawa and Gatineau</div>
            <h1>Find the clean<br>that fits <span class="headline-accent">your space.</span></h1>
            <p>From regular home care to detailed cleans for a move or guest changeover, explore the services Bexxy Care and Clean offers. Every space is different, so share your priorities and we’ll discuss the scope with you.</p>
            <div class="services-page-actions">
                <a class="button button-primary" href="booking.php">Request a cleaning <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="pricing.php">Learn about custom quotes <span aria-hidden="true">↗</span></a>
            </div>
            <nav class="services-jump-links" aria-label="Jump to a cleaning service">
                <a href="#residential">Residential</a>
                <a href="#deep">Deep clean</a>
                <a href="#commercial">Commercial</a>
                <a href="#move">Move cleaning</a>
                <a href="#rental">Rental turnover</a>
                <a href="#maintenance">Regular maintenance</a>
            </nav>
        </section>

        <div class="service-detail-list">
            <article class="service-detail" id="residential">
                <figure class="service-detail-image">
                    <img src="image/services/residential-cleaning.jpg" alt="A clean living room in a home" width="700" height="467" loading="lazy">
                    <figcaption>01 · At home</figcaption>
                </figure>
                <div class="service-detail-copy">
                    <div class="eyebrow">Everyday home care</div>
                    <h2>Residential cleaning.</h2>
                    <p>Keep a house or apartment feeling comfortable with cleaning planned around the rooms and tasks that matter to you. Let us know whether you’re looking for a general refresh, help with selected areas, or a more detailed clean.</p>
                    <h3>Talk with us about</h3>
                    <ul>
                        <li>Which rooms and surfaces you’d like included</li>
                        <li>High-priority areas such as kitchens, bathrooms, and floors</li>
                        <li>Any household routines, access details, or timing preferences</li>
                    </ul>
                    <p class="service-detail-fit"><strong>A good fit for:</strong> houses and apartments needing a one-time clean or help maintaining a tidy space.</p>
                    <div class="service-detail-actions">
                        <a class="button button-primary" href="booking.php?service=residential">Request residential cleaning <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </article>

            <article class="service-detail service-detail-reverse" id="deep">
                <figure class="service-detail-image">
                    <img src="image/services/deep-cleaning.jpg" alt="A gloved hand scrubbing a bathroom fixture" width="700" height="1050" loading="lazy">
                    <figcaption>02 · Extra attention</figcaption>
                </figure>
                <div class="service-detail-copy">
                    <div class="eyebrow">A more detailed clean</div>
                    <h2>Deep cleaning.</h2>
                    <p>When a space needs more attention than a regular tidy, a deep clean gives you a chance to identify the areas you want prioritized. Tell us what has been missed, what needs extra care, and whether you’d like to discuss any optional tasks.</p>
                    <h3>Areas to prioritize can include</h3>
                    <ul>
                        <li>Kitchen and bathroom surfaces that need a detailed clean</li>
                        <li>Built-up dust or dirt in the areas you point out</li>
                        <li>Optional tasks such as oven or fridge cleaning, discussed with you</li>
                    </ul>
                    <p class="service-detail-fit"><strong>A good fit for:</strong> seasonal refreshes, first visits, or spaces where selected areas need extra care.</p>
                    <div class="service-detail-actions">
                        <a class="button button-primary" href="booking.php?service=deep">Request deep cleaning <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </article>

            <article class="service-detail" id="commercial">
                <figure class="service-detail-image">
                    <img src="image/services/commercial-cleaning.jpg" alt="A team cleaning a commercial dining space" width="700" height="467" loading="lazy">
                    <figcaption>03 · At work</figcaption>
                </figure>
                <div class="service-detail-copy">
                    <div class="eyebrow">For workplaces</div>
                    <h2>Commercial cleaning.</h2>
                    <p>Cleaning for offices and business spaces can be discussed around the layout, areas in use, and timing that suits your operations. Include the size and type of workplace and the tasks you’d like considered so the request can be reviewed accurately.</p>
                    <h3>Help us plan by sharing</h3>
                    <ul>
                        <li>The areas to cover and how the space is used</li>
                        <li>Your preferred visit timing or recurring schedule</li>
                        <li>Any access arrangements or workplace priorities</li>
                    </ul>
                    <p class="service-detail-fit"><strong>A good fit for:</strong> offices and other business spaces looking to discuss one-time or ongoing cleaning.</p>
                    <div class="service-detail-actions">
                        <a class="button button-primary" href="booking.php?service=commercial">Request commercial cleaning <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </article>

            <article class="service-detail service-detail-reverse" id="move">
                <figure class="service-detail-image">
                    <img src="image/services/move-cleaning.jpg" alt="A cleaner vacuuming a bright interior" width="700" height="1050" loading="lazy">
                    <figcaption>04 · Moving day</figcaption>
                </figure>
                <div class="service-detail-copy">
                    <div class="eyebrow">A fresh start or finish</div>
                    <h2>Move-in / move-out cleaning.</h2>
                    <p>Moving can leave a lot to coordinate. Request cleaning before settling into a new place or after belongings have been moved out. Describe the home’s condition, the rooms to focus on, and your move timeline so the team can discuss what is practical.</p>
                    <h3>Useful details to include</h3>
                    <ul>
                        <li>Whether the clean is before move-in or after move-out</li>
                        <li>How many rooms or areas need attention</li>
                        <li>Your preferred date and any time-sensitive handover</li>
                    </ul>
                    <p class="service-detail-fit"><strong>A good fit for:</strong> tenants, homeowners, or anyone preparing a space for its next occupant.</p>
                    <div class="service-detail-actions">
                        <a class="button button-primary" href="booking.php?service=move">Request move cleaning <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </article>

            <article class="service-detail" id="rental">
                <figure class="service-detail-image">
                    <img src="image/services/rental-cleaning.jpg" alt="Fresh bedding prepared for a short-term rental guest" width="700" height="1050" loading="lazy">
                    <figcaption>05 · Between stays</figcaption>
                </figure>
                <div class="service-detail-copy">
                    <div class="eyebrow">Ready for the next guest</div>
                    <h2>Short-term rental cleaning.</h2>
                    <p>Prepare a short-term rental between guest stays or ahead of an arrival. Share the property layout, the time available between bookings, and any turnover priorities. Guest-ready extras or laundry requirements can be discussed and quoted separately.</p>
                    <h3>Include in your request</h3>
                    <ul>
                        <li>Property size and the rooms or areas to prepare</li>
                        <li>Your preferred date and turnover timing</li>
                        <li>Whether you’d like to discuss laundry or other extras</li>
                    </ul>
                    <p class="service-detail-fit"><strong>A good fit for:</strong> hosts preparing a furnished rental for an upcoming guest.</p>
                    <div class="service-detail-actions">
                        <a class="button button-primary" href="booking.php?service=rental">Request rental cleaning <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </article>

            <article class="service-detail service-detail-reverse" id="maintenance">
                <figure class="service-detail-image">
                    <img src="image/services/regular-maintenance.jpg" alt="A cleaner wiping a kitchen surface" width="700" height="1050" loading="lazy">
                    <figcaption>06 · Ongoing care</figcaption>
                </figure>
                <div class="service-detail-copy">
                    <div class="eyebrow">Keep things feeling fresh</div>
                    <h2>Regular maintenance.</h2>
                    <p>Arrange recurring cleaning to help keep your home or workplace in good shape. Tell us which tasks should be part of the routine, how often you’re considering a visit, and whether priorities change from one visit to another.</p>
                    <h3>Plan a routine around</h3>
                    <ul>
                        <li>Weekly or monthly visits to discuss</li>
                        <li>The rooms and recurring tasks that matter most</li>
                        <li>Any occasional extras you’d like to request separately</li>
                    </ul>
                    <p class="service-detail-fit"><strong>A good fit for:</strong> busy households or workplaces looking to discuss a regular cleaning rhythm.</p>
                    <div class="service-detail-actions">
                        <a class="button button-primary" href="booking.php?service=maintenance">Request regular maintenance <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </article>
        </div>

        <section class="services-page-note">
            <div>
                <div class="eyebrow">Before your clean</div>
                <h2>A request is the<br><span class="headline-accent">first conversation.</span></h2>
            </div>
            <div>
                <p>Use the booking form to share your service, space, preferred date, and priorities. Bexxy will follow up to discuss your preferences, the scope, availability, and a custom price before confirming anything. Sending a request does not confirm an appointment or take payment.</p>
                <a class="text-link" href="pricing.php">Learn about custom quotes <span aria-hidden="true">↗</span></a>
            </div>
        </section>

        <section class="services-page-contact" aria-labelledby="services-contact-heading">
            <div>
                <div class="eyebrow">Ottawa and Gatineau</div>
                <h2 id="services-contact-heading">Ready to tell us what you need?</h2>
                <p>Choose a service and send a request. We’ll discuss the details with you.</p>
            </div>
            <a class="button button-dark" href="booking.php">Request a cleaning <span aria-hidden="true">↗</span></a>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-content page-shell">
            <div class="footer-intro">
                <a class="brand footer-brand" href="index.php" aria-label="Bexxy Care and Clean home"><img src="image/download.png" alt="" width="1200" height="350"></a>
                <p>Cleaning for homes, workplaces, and short-term rentals in Ottawa and Gatineau.</p>
            </div>
            <section class="footer-column" aria-labelledby="services-footer-contact-heading">
                <h2 id="services-footer-contact-heading">Contact</h2>
                <a href="tel:+16132291045">+1 613-229-1045</a>
                <a href="mailto:bexxycare.and.clean26@gmail.com">bexxycare.and.clean26@gmail.com</a>
            </section>
            <section class="footer-column" aria-labelledby="services-footer-links-heading">
                <h2 id="services-footer-links-heading">Explore</h2>
                <a href="about.php">About Bexxy</a>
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

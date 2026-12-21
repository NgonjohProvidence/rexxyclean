<?php
declare(strict_types=1);

header('X-Robots-Tag: index, follow');
header('Vary: Accept');
header('Link: <https://bexxycareandclean.ca/llms.txt>; rel="alternate"; type="text/plain"');

$acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
if (stripos($acceptHeader, 'text/markdown') !== false) {
    header('Content-Type: text/markdown; charset=UTF-8');
    readfile(__DIR__ . '/index.md');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#08295f">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="description" content="Residential, deep, office, move-in and rental cleaning in Ottawa and Gatineau. Request a custom cleaning quote from Bexxy Care and Clean.">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_CA">
    <meta property="og:site_name" content="Bexxy Care and Clean">
    <meta property="og:title" content="Bexxy Care and Clean | Cleaning in Ottawa &amp; Gatineau">
    <meta property="og:description" content="Residential, deep, office, move-in and rental cleaning in Ottawa and Gatineau. Request a custom cleaning quote.">
    <meta property="og:url" content="https://bexxycareandclean.ca/">
    <meta property="og:image" content="https://bexxycareandclean.ca/image/services/residential-cleaning.jpg">
    <meta property="og:image:width" content="700">
    <meta property="og:image:height" content="467">
    <meta property="og:image:alt" content="Professional residential cleaning service">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Bexxy Care and Clean | Cleaning in Ottawa &amp; Gatineau">
    <meta name="twitter:description" content="Residential, deep, office, move-in and rental cleaning in Ottawa and Gatineau.">
    <meta name="twitter:image" content="https://bexxycareandclean.ca/image/services/residential-cleaning.jpg">
    <title>Bexxy Care and Clean | Cleaning in Ottawa &amp; Gatineau</title>
    <link rel="canonical" href="https://bexxycareandclean.ca/">
    <link rel="shortcut icon" href="image/bexxy-logo.png" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="image/bexxy-logo.png">
    <link rel="icon" type="image/png" sizes="32x32" href="image/bexxy-logo.png">
    <link rel="preload" as="image" href="image/bexxy-room.png" fetchpriority="high">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css?v=15">
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": ["Organization", "LocalBusiness"],
          "@id": "https://bexxycareandclean.ca/#organization",
          "name": "Bexxy Care and Clean",
          "url": "https://bexxycareandclean.ca/",
          "description": "Cleaning services for homes, workplaces, and short-term rentals in Ottawa and Gatineau.",
          "telephone": "+16132291045",
          "email": "bexxycare.and.clean26@gmail.com",
          "logo": "https://bexxycareandclean.ca/image/bexxy-logo.png",
          "image": "https://bexxycareandclean.ca/image/bexxy-room.png",
          "knowsLanguage": ["en", "fr"],
          "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            "opens": "00:00",
            "closes": "23:59"
          },
          "areaServed": [
            {"@type": "City", "name": "Ottawa"},
            {"@type": "City", "name": "Gatineau"}
          ],
          "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "customer service",
            "telephone": "+16132291045",
            "email": "bexxycare.and.clean26@gmail.com",
            "availableLanguage": ["English", "French"]
          },
          "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Cleaning services",
            "itemListElement": [
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Residential cleaning"}},
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Deep cleaning"}},
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Commercial cleaning"}},
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Move-in and move-out cleaning"}},
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Short-term rental cleaning"}},
              {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Regular maintenance cleaning"}}
            ]
          }
        },
        {
          "@type": "WebSite",
          "@id": "https://bexxycareandclean.ca/#website",
          "url": "https://bexxycareandclean.ca/",
          "name": "Bexxy Care and Clean",
          "publisher": {"@id": "https://bexxycareandclean.ca/#organization"},
          "inLanguage": "en-CA"
        },
        {
          "@type": "Service",
          "@id": "https://bexxycareandclean.ca/services.php#services",
          "name": "Cleaning services in Ottawa and Gatineau",
          "serviceType": [
            "Residential cleaning",
            "Deep cleaning",
            "Commercial cleaning",
            "Move-in and move-out cleaning",
            "Short-term rental cleaning",
            "Regular maintenance cleaning"
          ],
          "provider": {"@id": "https://bexxycareandclean.ca/#organization"},
          "areaServed": [
            {"@type": "City", "name": "Ottawa"},
            {"@type": "City", "name": "Gatineau"}
          ],
          "url": "https://bexxycareandclean.ca/services.php"
        },
        {
          "@type": "FAQPage",
          "@id": "https://bexxycareandclean.ca/#faq",
          "mainEntity": [
            {
              "@type": "Question",
              "name": "Which areas does Bexxy serve?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "Bexxy Care and Clean serves Ottawa and Gatineau. Include your service location in the booking request so the team can discuss availability."
              }
            },
            {
              "@type": "Question",
              "name": "Is cleaning available 24/7?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Service is available 24 hours a day, seven days a week. Send your preferred date and arrival time; Bexxy will confirm the appointment with you."
              }
            },
            {
              "@type": "Question",
              "name": "Can I ask for particular rooms or extra tasks?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Describe the rooms, priorities, and any extra tasks in your request. Bexxy will discuss your preferences and pricing with you directly."
              }
            },
            {
              "@type": "Question",
              "name": "Does the booking form confirm my appointment?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "No. The form sends a cleaning request, not a confirmed appointment or payment. Bexxy will discuss the scope, availability, and final price with you first."
              }
            }
          ]
        }
      ]
    }
    </script>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <header class="site-header site-header--public">
        <a class="brand" href="#home" aria-label="Bexxy Care and Clean home">
            <img src="image/download.png" alt="Bexxy Care and Clean" width="1200" height="350">
        </a>
        <button class="nav-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false" aria-label="Toggle navigation menu">
            <span class="nav-toggle-icon" aria-hidden="true"></span>
        </button>
        <nav class="primary-nav" id="primary-navigation" aria-label="Main navigation">
            <a href="#home" aria-current="page">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="pricing.php">Pricing</a>
            <a href="#contact">Contact</a>
            <a class="nav-cta" href="booking.php">Book now <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main id="main-content">
        <section class="hero page-shell" id="home">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-star" aria-hidden="true">✳</span>Professional cleaning · Ottawa &amp; Gatineau</div>
                <h1>Your space,<br><span class="headline-accent">our priority.</span></h1>
                <p class="hero-description">Professional cleaning for homes, offices, and short-term rentals across Ottawa and Gatineau. Tell us what you need and we’ll help plan the right clean.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="booking.php">Book now <span aria-hidden="true">↗</span></a>
                    <a class="text-link" href="#services">Explore our services <span aria-hidden="true">↓</span></a>
                </div>
                <ul class="hero-proof-list" aria-label="Service highlights">
                    <li><span aria-hidden="true">&#10003;</span> Custom quotes</li>
                    <li><span aria-hidden="true">&#10003;</span> English &amp; French</li>
                    <li><span aria-hidden="true">&#10003;</span> Seven days a week</li>
                </ul>
            </div>
            <div class="hero-art">
                <div class="art-orbit orbit-one" aria-hidden="true"></div>
                <div class="art-orbit orbit-two" aria-hidden="true"></div>
                <div class="sparkle sparkle-one" aria-hidden="true">✳</div>
                <div class="sparkle sparkle-two" aria-hidden="true">✦</div>
                <div class="sparkle sparkle-three" aria-hidden="true">✧</div>
                <div class="art-label"><span class="label-dot"></span> A little care goes a long way</div>
                <img class="room-photo" src="image/bexxy-room.png" alt="Bexxy cleaning team member carefully cleaning a bright window" width="768" height="1152" fetchpriority="high">
                <div class="clean-card">
                    <span class="clean-card-icon" aria-hidden="true">✧</span>
                    <span><strong>That just-cleaned feeling</strong><small>It’s a Bexxy kind of day</small></span>
                    <span class="clean-card-check" aria-hidden="true">✓</span>
                </div>
            </div>
        </section>

        <section class="trust-bar page-shell" aria-label="Our promises">
            <p>Fast, flexible service.<br><strong>Available 24 hours a day, seven days a week.</strong></p>
            <div class="trust-item"><span aria-hidden="true">✓</span> Ottawa &amp; Gatineau</div>
            <div class="trust-item"><span aria-hidden="true">7</span> Days a week</div>
            <div class="trust-item"><span aria-hidden="true">✓</span> Homes and businesses</div>
        </section>

        <section class="services-section page-shell" id="services">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">Our services</div>
                    <h2>Good work.<br><span class="headline-accent">Clean spaces.</span></h2>
                </div>
                <p>Homes, offices, rentals, and regular upkeep — explore each service and see what to include in a request.</p>
                <a class="text-link home-all-services" href="services.php">View detailed service guide <span aria-hidden="true">↗</span></a>
            </div>
            <div class="service-grid">
                <article class="service-card service-pink">
                    <span class="service-number">01</span>
                    <div class="service-copy">
                        <h3>Residential cleaning</h3>
                        <div class="service-popover">
                            <img src="image/services/residential-cleaning.jpg" alt="Cleaners caring for a living room floor" width="700" height="467" loading="lazy">
                            <p>Keep your house or apartment fresh with cleaning tailored to your home.</p>
                        </div>
                    </div>
                    <a href="booking.php?service=residential" aria-label="Book residential cleaning"><span aria-hidden="true">↗</span></a>
                </article>
                <article class="service-card service-green">
                    <span class="service-number">02</span>
                    <div class="service-copy">
                        <h3>Deep cleaning</h3>
                        <div class="service-popover">
                            <img src="image/services/deep-cleaning.jpg" alt="A gloved hand scrubbing a bathroom fixture" width="700" height="1050" loading="lazy">
                            <p>A detailed clean for the areas that need extra care and attention.</p>
                        </div>
                    </div>
                    <a href="booking.php?service=deep" aria-label="Book deep cleaning"><span aria-hidden="true">↗</span></a>
                </article>
                <article class="service-card service-blue">
                    <span class="service-number">03</span>
                    <div class="service-copy">
                        <h3>Commercial cleaning</h3>
                        <div class="service-popover">
                            <img src="image/services/commercial-cleaning.jpg" alt="A team cleaning a commercial dining space" width="700" height="467" loading="lazy">
                            <p>Cleaning for offices and commercial spaces to help keep your workplace tidy.</p>
                        </div>
                    </div>
                    <a href="booking.php?service=commercial" aria-label="Book commercial cleaning"><span aria-hidden="true">↗</span></a>
                </article>
                <article class="service-card service-pink">
                    <span class="service-number">04</span>
                    <div class="service-copy">
                        <h3>Move-in / move-out cleaning</h3>
                        <div class="service-popover">
                            <img src="image/services/move-cleaning.jpg" alt="A cleaner vacuuming a bright interior" width="700" height="1050" loading="lazy">
                            <p>Get your place ready for a new arrival or leave it fresh when you move out.</p>
                        </div>
                    </div>
                    <a href="booking.php?service=move" aria-label="Book move-in or move-out cleaning"><span aria-hidden="true">↗</span></a>
                </article>
                <article class="service-card service-green">
                    <span class="service-number">05</span>
                    <div class="service-copy">
                        <h3>Short-term rental cleaning</h3>
                        <div class="service-popover">
                            <img src="image/services/rental-cleaning.jpg" alt="Fresh bedding being prepared for a guest" width="700" height="1050" loading="lazy">
                            <p>Cleaning for short-term rental properties, including Airbnb listings.</p>
                        </div>
                    </div>
                    <a href="booking.php?service=rental" aria-label="Book short-term rental cleaning"><span aria-hidden="true">↗</span></a>
                </article>
                <article class="service-card service-blue">
                    <span class="service-number">06</span>
                    <div class="service-copy">
                        <h3>Regular maintenance</h3>
                        <div class="service-popover">
                            <img src="image/services/regular-maintenance.jpg" alt="A cleaner wiping a kitchen surface" width="700" height="1050" loading="lazy">
                            <p>Choose weekly or monthly visits to keep your space in good shape.</p>
                        </div>
                    </div>
                    <a href="booking.php?service=maintenance" aria-label="Book regular maintenance cleaning"><span aria-hidden="true">↗</span></a>
                </article>
            </div>
        </section>

        <section class="how-section page-shell" id="about">
            <div class="how-intro">
                <div class="eyebrow">How it works</div>
                <h2>Simple from<br><span class="headline-accent">the start.</span></h2>
                <p>Tell us about your home, office, or rental. We’ll talk through the details and help you choose the right service.</p>
                <a class="button button-dark" href="about.php" data-page-transition>About Bexxy <span aria-hidden="true">↗</span></a>
            </div>
            <div class="steps">
                <a class="step" href="about.php" data-page-transition aria-label="Learn about Bexxy and the cleaning services it offers">
                    <span class="step-number">01</span>
                    <div><h3>About Bexxy</h3><p>Learn about the company and the spaces we clean.</p></div>
                    <span class="step-symbol" aria-hidden="true">↗</span>
                </a>
                <a class="step" href="booking.php" data-page-transition aria-label="Choose a service and send a booking request">
                    <span class="step-number">02</span>
                    <div><h3>Choose your service</h3><p>Tell us what you need and request a preferred date.</p></div>
                    <span class="step-symbol" aria-hidden="true">↗</span>
                </a>
                <a class="step" href="pricing.php" data-page-transition aria-label="Learn how custom cleaning quotes work">
                    <span class="step-number">03</span>
                    <div><h3>Discuss your quote</h3><p>We’ll discuss your preferences and agree on pricing directly.</p></div>
                    <span class="step-symbol" aria-hidden="true">↗</span>
                </a>
            </div>
        </section>

        <section class="content-section home-service-guide page-shell" aria-labelledby="home-service-guide-heading">
            <div class="eyebrow">Cleaning for real-life spaces</div>
            <h2 id="home-service-guide-heading">The right clean<br><span class="headline-accent">for your space.</span></h2>
            <p class="home-section-intro">From lived-in homes and busy workplaces to rental turnovers and moving days, Bexxy Care and Clean serves Ottawa and Gatineau. Choose the type of cleaning you need, then tell us which rooms, priorities, and preferred date to consider.</p>
            <div class="content-card-grid">
                <article class="content-card">
                    <span class="about-card-label">At home</span>
                    <h3>Make home feel fresh</h3>
                    <p>Request residential cleaning for a house or apartment, a deeper clean for areas that need extra attention, or regular maintenance on a weekly or monthly schedule.</p>
                </article>
                <article class="content-card">
                    <span class="about-card-label">At work</span>
                    <h3>Care for your workplace</h3>
                    <p>Arrange commercial cleaning for an office or business space. Share the areas to cover and the schedule you have in mind so the requested service can be discussed.</p>
                </article>
                <article class="content-card">
                    <span class="about-card-label">Between stays</span>
                    <h3>Prepare for a new arrival</h3>
                    <p>Request a short-term rental clean between guests, or cleaning before or after a move. Include the timing and any priorities that will help describe the space.</p>
                </article>
            </div>
        </section>

        <section class="home-work-showcase page-shell" aria-labelledby="home-work-heading">
            <div class="work-showcase-heading">
                <div>
                    <div class="eyebrow">Bathroom cleaning</div>
                    <h2 id="home-work-heading">Care in the<br><span class="headline-accent">details.</span></h2>
                </div>
                <p>A closer look at the setup and bathroom details that help leave sinks, counters, and fixtures feeling fresh.</p>
            </div>
            <div class="home-work-gallery">
                <figure>
                    <img src="bex/materials-disinfectant.jpeg" alt="Cleaning products arranged beside a bathroom sink" width="1600" height="900" loading="lazy" decoding="async">
                    <figcaption>Bathroom cleaning setup</figcaption>
                </figure>
                <figure>
                    <img src="bex/sink.jpeg" alt="Bathroom sink and vanity with a clear, wiped surface" width="1600" height="900" loading="lazy" decoding="async">
                    <figcaption>A fresh sink and vanity</figcaption>
                </figure>
                <figure>
                    <img src="bex/toilet-after.jpeg" alt="Clean toilet and tiled bathroom floor" width="900" height="1600" loading="lazy" decoding="async">
                    <figcaption>Freshened bathroom fixture</figcaption>
                </figure>
            </div>
        </section>

        <section class="content-section home-faq page-shell" aria-labelledby="home-faq-heading">
            <div class="eyebrow">Helpful details</div>
            <h2 id="home-faq-heading">Before you<br><span class="headline-accent">send a request.</span></h2>
            <div class="home-faq-list">
                <details>
                    <summary>Which areas does Bexxy serve?</summary>
                    <p>Bexxy Care and Clean serves Ottawa and Gatineau. Include your service location in the booking request so the team can discuss availability.</p>
                </details>
                <details>
                    <summary>Is cleaning available 24/7?</summary>
                    <p>Yes. Service is available 24 hours a day, seven days a week. Send your preferred date and arrival time; Bexxy will confirm the appointment with you.</p>
                </details>
                <details>
                    <summary>Can I ask for particular rooms or extra tasks?</summary>
                    <p>Yes. Describe the rooms, priorities, and any extra tasks in your request. Bexxy will discuss your preferences and pricing with you directly.</p>
                </details>
                <details>
                    <summary>Does the booking form confirm my appointment?</summary>
                    <p>No. The form sends a cleaning request, not a confirmed appointment or payment. Bexxy will discuss the scope, availability, and final price with you first.</p>
                </details>
            </div>
            <a class="text-link home-faq-pricing" href="pricing.php">Learn about custom quotes <span aria-hidden="true">↗</span></a>
        </section>

        <section class="content-contact home-contact page-shell" id="contact" aria-labelledby="home-contact-heading">
            <div>
                <div class="eyebrow">Serving Ottawa and Gatineau · available 24/7</div>
                <h2 id="home-contact-heading">Let’s talk about<br>your cleaning needs.</h2>
                <p>Call or email Bexxy Care and Clean with a question, or send a booking request with details about your space.</p>
                <div class="home-contact-links">
                    <a href="tel:+16132291045" aria-label="Call Bexxy Care and Clean at +1 613-229-1045">+1 613-229-1045</a>
                    <a href="mailto:bexxycare.and.clean26@gmail.com">bexxycare.and.clean26@gmail.com</a>
                </div>
            </div>
            <a class="button button-dark" href="booking.php">Request a cleaning <span aria-hidden="true">↗</span></a>
        </section>

    </main>

    <footer class="site-footer">
        <div class="footer-content page-shell">
            <div class="footer-intro">
                <a class="brand footer-brand" href="#home" aria-label="Bexxy Care and Clean home"><img src="image/download.png" alt="" width="1200" height="350"></a>
                <p>Reliable home, office, and rental cleaning in Ottawa and Gatineau. From regular upkeep to deep and move-related cleans, Bexxy helps keep your space fresh.</p>
            </div>
            <section class="footer-column" aria-labelledby="footer-contact-heading">
                <h2 id="footer-contact-heading">Contact</h2>
                <a href="tel:+16132291045">+1 613-229-1045</a>
                <a href="mailto:bexxycare.and.clean26@gmail.com">bexxycare.and.clean26@gmail.com</a>
            </section>
            <section class="footer-column" aria-labelledby="footer-hours-heading">
                <h2 id="footer-hours-heading">Service availability</h2>
                <p>24 hours a day</p>
                <p>Seven days a week</p>
                <p>Ottawa &amp; Gatineau</p>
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

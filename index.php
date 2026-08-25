<?php

session_start();

require __DIR__ . '/shop/db.php';

require __DIR__ . '/lang/config.php';

// Use prepared statement to prevent SQL injection

$stmt = $pdo->prepare("SELECT * FROM products WHERE active = 1 LIMIT 1");

$stmt->execute();

$product = $stmt->fetch();

?><!DOCTYPE html>

<html lang="<?= get_current_language() ?>">

<head>

  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Essential SEO Meta Tags -->

  <meta name="description" content="OnaTrack: Professional motorcycle datalogger with GPS lap timing & real-time telemetry. Pre-order now with 15% discount.">

  <meta name="keywords" content="motorcycle datalogger, track day telemetry, GPS lap timer, motorcycle performance, track data analysis, motorcycle racing, lap timing system, motorcycle telemetry">

  <meta name="author" content="Onatech BV">

  <meta name="robots" content="index, follow">

  <meta name="HandheldFriendly" content="True">

  <meta name="MobileOptimized" content="320">

  <link rel="alternate" hreflang="en" href="https://onatrack.eu/" />

  <link rel="alternate" hreflang="nl" href="https://onatrack.eu/nl/" />

  <!-- Open Graph / Facebook -->

  <meta property="og:type" content="website">

  <meta property="og:url" content="https://onatrack.eu/">

  <meta property="og:title" content="OnaTrack - <?= __('hero_tagline') ?>">

  <meta property="og:description" content="Master every corner with data. Professional motorcycle telemetry for track enthusiasts with GPS lap timing, G-force analysis, and real-time performance insights.">

  <meta property="og:image" content="https://onatrack.eu/assets/images/onatrack_og_image.jpg">

  <meta property="og:video" content="https://onatrack.eu/assets/videos/onatrack-app-demo.mp4">

  <meta property="og:video:type" content="video/mp4">

  <meta property="og:video:width" content="1280">

  <meta property="og:video:height" content="720">

  <!-- Twitter -->

  <meta property="twitter:card" content="summary_large_image">

  <meta property="twitter:url" content="https://onatrack.eu/">

  <meta property="twitter:title" content="OnaTrack - <?= __('hero_tagline') ?>">

  <meta property="twitter:description" content="Master every corner with data. Professional motorcycle telemetry for track enthusiasts.">

  <meta property="twitter:image" content="https://onatrack.eu/assets/images/onatrack_og_image.jpg">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <!-- Canonical URL -->

  <link rel="canonical" href="https://onatrack.eu/">

  <!-- CSRF Protection -->

  <?php

  if (session_status() === PHP_SESSION_NONE) session_start();

  if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

  echo '<meta name="csrf-token" content="' . htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') . '">';

  ?>

  <!-- Language -->

  <meta http-equiv="content-language" content="en">

  <title>OnaTrack - Master Every Corner With Data</title>

  <link rel="icon" href="assets/images/onatrack_logo_flat_light_cyan_notext.png">

  <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32x32.png">

  <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">

  <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">

  <!-- Fonts -->

  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<script defer src="https://cloud.umami.is/script.js" data-website-id="36b1608c-d3f2-43fb-9c99-fe3342a8ab62"></script>

  <!-- Styles -->

  <link rel="stylesheet" href="css/style.css"><!-- Preload critical assets -->

  <link rel="preload" href="assets/images/onatrack_background.png" as="image">

  <link rel="preload" href="css/style.css" as="style">

  <link rel="preload" href="js/main.js" as="script">

  <script type="application/ld+json">

{

  "@context": "https://schema.org",

  "@type": "Product",

  "name": "OnaTrack Motorcycle Datalogger",

  "description": "Professional-grade motorcycle data acquisition device with GPS lap timing, 9-axis IMU sensor, and real-time telemetry for track enthusiasts.",

  "brand": {

    "@type": "Brand",

    "name": "OnaTrack"

  },

  "manufacturer": {

    "@type": "Organization",

    "name": "Onatech BV",

    "url": "https://onatrack.eu"

  },

  "offers": {

    "@type": "Offer",

    "availability": "https://schema.org/PreOrder",

    "priceValidUntil": "2025-12-31",

    "url": "https://onatrack.eu/#interestForm"

  },

  "aggregateRating": {

    "@type": "AggregateRating",

    "ratingValue": "5",

    "reviewCount": "1"

  }

}

</script>

  <script type="application/ld+json">

{

  "@context": "https://schema.org",

  "@type": "Organization",

  "name": "Onatech BV",

  "legalName": "Onatech BV",

  "url": "https://onatrack.eu",

  "logo": "https://onatrack.eu/assets/images/onatrack_logo_cyan.png",

  "foundingDate": "2025",

  "address": {

    "@type": "PostalAddress",

    "addressCountry": "BE"

  },

  "contactPoint": {

    "@type": "ContactPoint",

    "email": "info@onatrack.eu",

    "contactType": "Customer Service"

  },

  "sameAs": []

}

</script>

  <script type="application/ld+json">

{

  "@context": "https://schema.org",

  "@type": "BreadcrumbList",

  "itemListElement": [{

    "@type": "ListItem",

    "position": 1,

    "name": "Home",

    "item": "https://onatrack.eu/"

  },{

    "@type": "ListItem",

    "position": 2,

    "name": "Product",

    "item": "https://onatrack.eu/index.php#product"

  },{

    "@type": "ListItem",

    "position": 3,

    "name": "App",

    "item": "https://onatrack.eu/index.php#app"

  },{

    "@type": "ListItem",

    "position": 4,

    "name": "Data",

    "item": "https://onatrack.eu/index.php#data"

  },{

    "@type": "ListItem",

    "position": 5,

    "name": "FAQ",

    "item": "https://onatrack.eu/index.php#faq"

  }]

}

</script>

  <script type="application/ld+json">

{

  "@context": "https://schema.org",

  "@type": "FAQPage",

  "mainEntity": [{

    "@type": "Question",

    "name": "What motorcycles is OnaTrack compatible with?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "<?= __('faq_a1') ?>"

    }

  },{

    "@type": "Question",

    "name": "How accurate is the GPS timing?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "OnaTrack provides professional-grade timing accuracy of 0.01 seconds (10 milliseconds), which is comparable to dedicated racing timing systems."

    }

  },{

    "@type": "Question",

    "name": "How long does the battery last?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "The battery lasts over 12 hours of continuous use, which covers a full day at the track. It charges via USB-C and takes approximately 2 hours for a full charge."

    }

  },{

    "@type": "Question",

    "name": "Can I use OnaTrack in the rain?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "<?= __('faq_a4') ?>"

    }

  },{

    "@type": "Question",

    "name": "Do I need my phone during track sessions?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "No. OnaTrack records all data internally during your session. After you are done, you can connect via Bluetooth to transfer the data to your phone for analysis."

    }

  },{

    "@type": "Question",

    "name": "What tracks does OnaTrack support?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "OnaTrack automatically detects most major racing circuits worldwide. If you are at a track that is not pre-loaded, the device will create a custom track map based on your session."

    }

  },{

    "@type": "Question",

    "name": "Can I compare my data with friends?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "Yes! The OnaTrack app allows you to export and share your session data. You can compare lap times, racing lines, and telemetry data with other riders."

    }

  },{

    "@type": "Question",

    "name": "When will OnaTrack be available?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "We are currently in the final development phase. <?= __('register_interest') ?> to be notified as soon as OnaTrack launches."

    }

  }]

}

</script>

</head>

<body id="top">

  <div class="loading-overlay" id="loadingOverlay">

    <div class="loading-content">

      <div class="spinner"></div>

      <div class="loading-text">Processing your registration...</div>

      <div class="loading-subtext">Please wait</div>

    </div>

  </div>

  <a href="#main" class="skip-to-main">Skip to main content</a>

  <?php include __DIR__ . '/shop/header.php'; ?>

  <main id="main">

    <!-- Hero Section -->

    <section class="hero">

      <div class="hero-bg"></div>

      <div class="track-lines"></div>

      <div class="hero-content">

        <h1><?= __('hero_title') ?></h1>

        <p class="hero-tagline" style="font-size: 1.3rem; color: #22d3ee; font-weight: 600; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 1px;">

          <?= __('hero_tagline') ?>

        </p>

        <p><?= __('hero_description') ?> <a href="#data"><?= __('hero_link_data') ?></a> <?= __('and') ?> <a href="#app"><?= __('hero_link_app') ?></a>.</p>

        <a href="#product" class="cta-button"><?= __('learn_more') ?></a>

        <a href="#interestForm" class="cta-button"><?= __('register_interest') ?></a>

        <a class="cta-button" href="#product" style="margin-top: 1rem;"><?= __('the_product') ?></a>

      </div>

      <div class="stats-bar">

        <div class="stats-container">

          <div class="stat-item">

            <div class="stat-value">0.01s</div>

            <div class="stat-label"><?= __('timing_accuracy') ?></div>

          </div>

          <div class="stat-item">

            <div class="stat-value">100Hz</div>

            <div class="stat-label"><?= __('data_sampling') ?></div>

          </div>

          <div class="stat-item">

            <div class="stat-value">12+ hrs</div>

            <div class="stat-label"><?= __('battery_life_stats') ?></div>

          </div>

          <div class="stat-item">

            <div class="stat-value">9-axis</div>

            <div class="stat-label"><?= __('imu_sensor') ?></div>

          </div>

        </div>

      </div>

    </section>

    <!-- Product Showcase Section -->

    <section class="product-showcase" id="product">

      <div class="product-container">

        <div class="product-content">

          <div class="product-text">

            <span class="product-label">THE PRODUCT</span>

            <h2><?= __('meet_onatrack') ?></h2>

            <p><?= __('product_description') ?></p>

            <div class="product-features-list">

              <div class="product-feature-item">

                <span class="check-icon">&#10003;</span>

                <span><?= __('feature_high_precision_gps') ?></span>

              </div>

              <div class="product-feature-item">

                <span class="check-icon">&#10003;</span>

                <span><?= __('feature_battery_life') ?></span>

              </div>

              <div class="product-feature-item">

                <span class="check-icon">&#10003;</span>

                <span><?= __('feature_wireless') ?></span>

              </div>

            </div>

            <a href="#interestForm" class="cta-button" style="margin-top: 1rem;">

              <?= __('product_cta_preorder') ?>

            </a>

            <a class="shop-button" href="/shop/add-to-cart.php?id=<?= $product['id'] ?>" onclick="showAddedPopup(event)">

              <?= __('add_to_cart') ?>

            </a>

            <a class="cta-button" href="/shop/product.php" style="margin-top: 1rem;"><?= __('the_product') ?></a>

          </div>

          <div class="product-media">

            <figure class="product-image-placeholder" aria-label="OnaTrack render">

              <img src="assets/images/render_doos.png" alt="OnaTrack motorcycle datalogger device - professional GPS telemetry for track days" width="1200" height="900" class="product-image" loading="lazy" decoding="async" />

              <figcaption class="placeholder-note"><?= __('product_image_note') ?></figcaption>

            </figure>

          </div>

        </div>

      </div>

    </section>

    <!-- App Showcase Section -->

    <section class="app-showcase" id="app">

      <div class="app-showcase-container">

        <!-- Introduction -->

        <div class="app-showcase-intro scroll-animate">

          <h2><?= __('app_title') ?></h2>

          <p><?= __('app_description') ?></p>

        </div>

        <!-- Main Feature with Video -->

        <div class="app-feature-display">

          <div class="app-video-container">

            <video controls poster="assets/images/app-video-poster.jpg" preload="metadata">

              <source src="assets/videos/onatrack-app-demo.mp4" type="video/mp4">

              <source src="assets/videos/onatrack-app-demo.webm" type="video/webm">

              <p>Your browser doesn't support video. <a href="assets/videos/onatrack-app-demo.mp4">Download the video</a>.</p>

            </video>

          </div>

          <div class="app-feature-text">

            <span class="app-feature-label"><?= __('app_feature_label') ?></span>

            <h3><?= __('app_feature_title') ?></h3>

            <p><?= __('app_feature_desc') ?></p>

            <div class="app-features-list">

              <div class="app-feature-item">

                <span class="app-feature-icon">&#10003;</span>

                <span><?= __('app_feature_monitoring') ?></span>

              </div>

              <div class="app-feature-item">

                <span class="app-feature-icon">&#10003;</span>

                <span><?= __('app_feature_comparison') ?></span>

              </div>

              <div class="app-feature-item">

                <span class="app-feature-icon">&#10003;</span>

                <span><?= __('app_feature_maps') ?></span>

              </div>

              <div class="app-feature-item">

                <span class="app-feature-icon">&#10003;</span>

                <span><?= __('app_feature_share') ?></span>

              </div>

            </div>

          </div>

        </div>

        <!-- App Screenshots Gallery with Carousel -->

        <div class="app-gallery">

          <div class="app-gallery-header scroll-animate">

            <h3><?= __('app_gallery_title') ?></h3>

            <p><?= __('app_gallery_subtitle') ?></p>

          </div>

          <div class="carousel-container">

            <div class="carousel-wrapper">

              <!-- Previous Button -->

              <button class="carousel-btn prev" aria-label="Previous slide">&#9668;</button>

              <!-- Carousel Track -->

              <div class="carousel-track">

                <!-- Screenshot 1 -->

                <div class="carousel-slide active">

                  <div class="app-screenshot">

                    <img src="assets/images/app-screenshot-1.jpg" alt="OnaTrack App - Dashboard" loading="lazy">

                    <div class="app-screenshot-caption"><?= __('app_screenshot_dashboard') ?></div>

                  </div>

                </div>

                <!-- Screenshot 2 -->

                <div class="carousel-slide">

                  <div class="app-screenshot">

                    <img src="assets/images/app-screenshot-2.jpg" alt="OnaTrack App - Lap Analysis" loading="lazy">

                    <div class="app-screenshot-caption"><?= __('app_screenshot_lap') ?></div>

                  </div>

                </div>

                <!-- Screenshot 3 -->

                <div class="carousel-slide">

                  <div class="app-screenshot">

                    <img src="assets/images/app-screenshot-3.jpg" alt="OnaTrack App - Track Map" loading="lazy">

                    <div class="app-screenshot-caption"><?= __('app_screenshot_track') ?></div>

                  </div>

                </div>

                <!-- Screenshot 4 -->

                <div class="carousel-slide">

                  <div class="app-screenshot">

                    <img src="assets/images/app-screenshot-4.jpg" alt="OnaTrack App - Telemetry" loading="lazy">

                    <div class="app-screenshot-caption"><?= __('app_screenshot_telemetry') ?></div>

                  </div>

                </div>

              </div>

              <!-- Next Button -->

              <button class="carousel-btn next" aria-label="Next slide">&#9658;</button>

            </div>

            <!-- Carousel Indicators -->

            <div class="carousel-indicators">

              <button class="carousel-indicator active" aria-label="Go to slide 1"></button>

              <button class="carousel-indicator" aria-label="Go to slide 2"></button>

              <button class="carousel-indicator" aria-label="Go to slide 3"></button>

              <button class="carousel-indicator" aria-label="Go to slide 4"></button>

            </div>

          </div>

        </div>

      </div>

    </section>

    <!-- Optional: Lightbox overlay for full-screen image viewing -->

    <div class="lightbox-overlay" id="lightboxOverlay"></div>

    <!-- Performance Section -->

    <section class="performance-visual" id="performance">

      <div class="performance-content">

        <div class="performance-text">

          <h2><?= __('performance_title') ?></h2>

          <p><?= __('performance_desc1') ?></p>

          <p><?= __('performance_desc2') ?></p>

        </div>

        <div class="performance-image">

          <div class="telemetry-viz">

            <div class="chart-line">

              <div class="bar"></div>

              <div class="bar"></div>

              <div class="bar"></div>

              <div class="bar"></div>

              <div class="bar"></div>

              <div class="bar"></div>

              <div class="bar"></div>

              <div class="bar"></div>

            </div>

            <div class="data-points">

              <div class="data-point">

                <div class="data-point-value">1:32.4</div>

                <div class="data-point-label"><?= __('best_lap') ?></div>

              </div>

              <div class="data-point">

                <div class="data-point-value">248</div>

                <div class="data-point-label"><?= __('max_speed') ?></div>

              </div>

              <div class="data-point">

                <div class="data-point-value">1.8G</div>

                <div class="data-point-label"><?= __('max_gforce') ?></div>

              </div>

            </div>

          </div>

        </div>

      </div>

    </section>

    <!-- Testimonials Section -->

    <!-- <section class="testimonials" id="testimonials">

      <div class="testimonials-container">

        <h2 class="section-title"><?= __('testimonials_title') ?></h2>

        <p class="section-subtitle"><?= __('testimonials_subtitle') ?></p>

        <div class="testimonials-grid">

          <div class="testimonial-card" itemscope itemtype="https://schema.org/Review">

            <div class="testimonial-content">

              <p itemprop="reviewBody">"<?= __('testimonial_1_text') ?>"</p>

            </div>

            <div class="testimonial-author">

              <span itemprop="author"><?= __('testimonial_1_author') ?></span>

              <span class="testimonial-rating" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">

                <span itemprop="ratingValue">5</span>/<span itemprop="bestRating">5</span>

              </span>

            </div>

          </div>

          <div class="testimonial-card" itemscope itemtype="https://schema.org/Review">

            <div class="testimonial-content">

              <p itemprop="reviewBody">"<?= __('testimonial_2_text') ?>"</p>

            </div>

            <div class="testimonial-author">

              <span itemprop="author"><?= __('testimonial_2_author') ?></span>

              <span class="testimonial-rating" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">

                <span itemprop="ratingValue">5</span>/<span itemprop="bestRating">5</span>

              </span>

            </div>

          </div>

          <div class="testimonial-card" itemscope itemtype="https://schema.org/Review">

            <div class="testimonial-content">

              <p itemprop="reviewBody">"<?= __('testimonial_3_text') ?>"</p>

            </div>

            <div class="testimonial-author">

              <span itemprop="author"><?= __('testimonial_3_author') ?></span>

              <span class="testimonial-rating" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">

                <span itemprop="ratingValue">5</span>/<span itemprop="bestRating">5</span>

              </span>

            </div>

          </div>

        </div>

      </div>

    </section> -->

    <!-- Data Showcase -->

    <section class="data-showcase" id="data">

      <h2 class="section-title"><?= __('data_title') ?></h2>

      <p class="section-subtitle"><?= __('data_subtitle') ?></p>

      <div class="data-grid">

        <div class="data-category">

          <h3><?= __('data_timing_title') ?></h3>

          <ul>

            <li><?= __('data_timing_gps') ?></li>

            <li><?= __('data_timing_auto_lap') ?></li>

            <li><?= __('data_timing_sector') ?></li>

            <li><?= __('data_timing_racing_line') ?></li>

            <li><?= __('data_timing_track_map') ?></li>

            <li><?= __('data_timing_coordinates') ?></li>

          </ul>

        </div>

        <div class="data-category">

          <h3><?= __('data_speed_title') ?></h3>

          <ul>

            <li><?= __('data_speed_realtime') ?></li>

            <li><?= __('data_speed_max_lap') ?></li>

            <li><?= __('data_speed_average') ?></li>

            <li><?= __('data_speed_accel') ?></li>

            <li><?= __('data_speed_decel') ?></li>

            <li><?= __('data_speed_corners') ?></li>

          </ul>

        </div>

        <div class="data-category">

          <h3><?= __('data_gforce_title') ?></h3>

          <ul>

            <li><?= __('data_gforce_longitudinal') ?></li>

            <li><?= __('data_gforce_lateral') ?></li>

            <li><?= __('data_gforce_combined') ?></li>

            <li><?= __('data_gforce_braking') ?></li>

            <li><?= __('data_gforce_cornering') ?></li>

            <li><?= __('data_gforce_heatmap') ?></li>

          </ul>

        </div>

        <div class="data-category">

          <h3><?= __('data_lean_title') ?></h3>

          <ul>

            <li><?= __('data_lean_realtime') ?></li>

            <li><?= __('data_lean_max_corner') ?></li>

            <li><?= __('data_lean_distribution') ?></li>

            <li><?= __('data_lean_progression') ?></li>

            <li><?= __('data_lean_position') ?></li>

            <li><?= __('data_lean_gyro') ?></li>

          </ul>

        </div>

        <div class="data-category">

          <h3><?= __('data_analysis_title') ?></h3>

          <ul>

            <li><?= __('data_analysis_session') ?></li>

            <li><?= __('data_analysis_best_lap') ?></li>

            <li><?= __('data_analysis_sector') ?></li>

            <li><?= __('data_analysis_trends') ?></li>

            <li><?= __('data_analysis_braking') ?></li>

            <li><?= __('data_analysis_corner_speed') ?></li>

          </ul>

        </div>

        <div class="data-category">

          <h3><?= __('data_tech_title') ?></h3>

          <ul>

            <li><?= __('data_tech_logging') ?></li>

            <li><?= __('data_tech_battery') ?></li>

            <li><?= __('data_tech_charging') ?></li>

            <li><?= __('data_tech_connectivity') ?></li>

          </ul>

        </div>

      </div>

    </section>

    <!-- Steps -->

    <section class="steps">

      <h2 class="section-title"><?= __('steps_title') ?></h2>

      <p class="section-subtitle"><?= __('steps_subtitle') ?></p>

      <div class="steps-container">

        <div class="step">

          <div class="step-number">1</div>

          <h3><?= __('step1_title') ?></h3>

          <p><?= __('step1_desc') ?></p>

        </div>

        <div class="step">

          <div class="step-number">2</div>

          <h3><?= __('step2_title') ?></h3>

          <p><?= __('step2_desc') ?></p>

        </div>

        <div class="step">

          <div class="step-number">3</div>

          <h3><?= __('step3_title') ?></h3>

          <p><?= __('step3_desc') ?></p>

        </div>

      </div>

    </section>

    <!-- FAQ Section -->

    <section class="faq-section" id="faq" aria-labelledby="faq-heading">

      <div class="faq-container">

        <h2 id="faq-heading" class="section-title scroll-animate"><?= __('faq_title') ?></h2>

        <p class="section-subtitle scroll-animate"><?= __('faq_subtitle') ?></p>

        <div class="faq-grid">

          <div class="faq-item scroll-animate">

            <button class="faq-question" aria-expanded="false" aria-controls="faq1">

              <h3><?= __('faq_q1') ?></h3>

              <span class="faq-icon" aria-hidden="true">+</span>

            </button>

            <div class="faq-answer" id="faq1" hidden aria-hidden="true">

              <p><?= __('faq_a1') ?></p>

            </div>

          </div>

          <div class="faq-item scroll-animate">

            <button class="faq-question" aria-expanded="false" aria-controls="faq2">

              <h3><?= __('faq_q2') ?></h3>

              <span class="faq-icon" aria-hidden="true">+</span>

            </button>

            <div class="faq-answer" id="faq2" hidden aria-hidden="true">

              <p><?= __('faq_a2') ?></p>

            </div>

          </div>

          <div class="faq-item scroll-animate">

            <button class="faq-question" aria-expanded="false" aria-controls="faq3">

              <h3><?= __('faq_q3') ?></h3>

              <span class="faq-icon" aria-hidden="true">+</span>

            </button>

            <div class="faq-answer" id="faq3" hidden aria-hidden="true">

              <p><?= __('faq_a3') ?></p>

            </div>

          </div>

          <div class="faq-item scroll-animate">

            <button class="faq-question" aria-expanded="false" aria-controls="faq4">

              <h3><?= __('faq_q4') ?></h3>

              <span class="faq-icon" aria-hidden="true">+</span>

            </button>

            <div class="faq-answer" id="faq4" hidden aria-hidden="true">

              <p><?= __('faq_a4') ?></p>

            </div>

          </div>

          <div class="faq-item scroll-animate">

            <button class="faq-question" aria-expanded="false" aria-controls="faq5">

              <h3><?= __('faq_q5') ?></h3>

              <span class="faq-icon" aria-hidden="true">+</span>

            </button>

            <div class="faq-answer" id="faq5" hidden aria-hidden="true">

              <p><?= __('faq_a5') ?></p>

            </div>

          </div>

          <div class="faq-item scroll-animate">

            <button class="faq-question" aria-expanded="false" aria-controls="faq6">

              <h3><?= __('faq_q6') ?></h3>

              <span class="faq-icon" aria-hidden="true">+</span>

            </button>

            <div class="faq-answer" id="faq6" hidden aria-hidden="true">

              <p><?= __('faq_a6') ?></p>

            </div>

          </div>

          <div class="faq-item scroll-animate">

            <button class="faq-question" aria-expanded="false" aria-controls="faq7">

              <h3><?= __('faq_q7') ?></h3>

              <span class="faq-icon" aria-hidden="true">+</span>

            </button>

            <div class="faq-answer" id="faq7" hidden aria-hidden="true">

              <p><?= __('faq_a7') ?></p>

            </div>

          </div>

          <div class="faq-item scroll-animate">

            <button class="faq-question" aria-expanded="false" aria-controls="faq8">

              <h3><?= __('faq_q8') ?></h3>

              <span class="faq-icon" aria-hidden="true">+</span>

            </button>

            <div class="faq-answer" id="faq8" hidden aria-hidden="true">

              <p><?= __('faq_a8') ?></p>

            </div>

          </div>

        </div>

      </div>

    </section>

    <!-- CTA Form -->

    <section class="final-cta" id="interestForm">

      <h2><?= __('cta_title') ?></h2>

      <p><?= __('cta_description') ?></p>

      <div class="interest-form">

        <form id="registerForm" method="POST">
              <input type="hidden" name="source" value="homepage">

          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

          <div class="form-group">

            <label for="name"><?= __('form_name') ?></label>

            <input type="text" id="name" name="name" required placeholder="<?= __('form_name_placeholder') ?>">

          </div>

          <div class="form-group">

            <label for="email"><?= __('form_email') ?></label>

            <input type="email" id="email" name="email" required placeholder="<?= __('form_email_placeholder') ?>">

          </div>

          <div class="form-group">

            <label for="country"><?= __('form_country') ?></label>

            <select id="country" name="country" required>

              <option value=""><?= __('form_select_country') ?></option>

              <option value="AT">Austria</option>

              <option value="BE">Belgium</option>

              <option value="BG">Bulgaria</option>

              <option value="HR">Croatia</option>

              <option value="CY">Cyprus</option>

              <option value="CZ">Czechia</option>

              <option value="DK">Denmark</option>

              <option value="EE">Estonia</option>

              <option value="FI">Finland</option>

              <option value="FR">France</option>

              <option value="DE">Germany</option>

              <option value="GR">Greece</option>

              <option value="HU">Hungary</option>

              <option value="IE">Ireland</option>

              <option value="IT">Italy</option>

              <option value="LV">Latvia</option>

              <option value="LT">Lithuania</option>

              <option value="LU">Luxembourg</option>

              <option value="MT">Malta</option>

              <option value="NL">Netherlands</option>

              <option value="PL">Poland</option>

              <option value="PT">Portugal</option>

              <option value="RO">Romania</option>

              <option value="SK">Slovakia</option>

              <option value="SI">Slovenia</option>

              <option value="ES">Spain</option>

              <option value="SE">Sweden</option>

              <option value="OTHER">Other</option>

            </select>

          </div>

          <button type="submit" class="submit-btn"><?= __('form_submit') ?></button>

          <p class="form-note"><?= __('form_note') ?></p>

        </form>

      </div>

    </section>

  </main>

  <!-- Footer -->

  <?php include __DIR__ . '/shop/footer.php'; ?>

  <script>

    // Hamburger menu functionality

    const hamburger = document.getElementById('hamburger');

    const navMenu = document.getElementById('navMenu');

    if (hamburger && navMenu) {

      hamburger.addEventListener('click', () => {

        hamburger.classList.toggle('active');

        navMenu.classList.toggle('active');

      });

      // Close menu when clicking on a link

      const navLinks = document.querySelectorAll('.nav-menu a');

      navLinks.forEach(link => {

        link.addEventListener('click', () => {

          hamburger.classList.remove('active');

          navMenu.classList.remove('active');

        });

      });

      // Close menu when clicking outside

      document.addEventListener('click', (e) => {

        if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {

          hamburger.classList.remove('active');

          navMenu.classList.remove('active');

        }

      });

    }

  </script>

  <script src="js/main.js"></script>

  <script src="js/faq.js"></script>

  <script src="js/app-showcase.js"></script>

</body>

</html>


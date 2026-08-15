<?php
require_once __DIR__ . '/../includes/form-security.php';
$formCsrfToken = pfg_form_csrf_token();
$turnstileSiteKey = pfg_turnstile_site_key();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Home | PFG ASSURE SERVICES SARL DRC</title>
  <meta name="description" content="PFG ASSURE SERVICES SARL supports businesses in the DRC with digital solutions, human resources, construction, logistics and strategic consulting.">
  <link rel="canonical" href="https://www.pfgassureservices.com/en/">
  <link rel="alternate" hreflang="fr" href="https://www.pfgassureservices.com/">
  <link rel="alternate" hreflang="en" href="https://www.pfgassureservices.com/en/">
  <link rel="alternate" hreflang="x-default" href="https://www.pfgassureservices.com/">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_US">
  <meta property="og:locale:alternate" content="fr_CD">
  <meta property="og:title" content="Home | PFG ASSURE SERVICES SARL DRC">
  <meta property="og:description" content="PFG ASSURE SERVICES SARL supports businesses in the DRC with digital solutions, human resources, construction, logistics and strategic consulting.">
  <meta property="og:url" content="https://www.pfgassureservices.com/en/">
  <meta property="og:image" content="https://www.pfgassureservices.com/assets/img/construction/debut.JPG">

  <!-- Favicons -->
  <link href="../assets/img/mon_ico.ico" rel="icon">
  <link href="../assets/img/LOGO-PNG-2.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../assets/css/main.css" rel="stylesheet">
  <link href="../assets/css/custom.css" rel="stylesheet">

   <style>

        /* FIX ABSOLU TITRE – MOBILE */
      @media (max-width: 768px) {

        h2 {
          line-height: 1.4 !important;
          height: auto !important;
          min-height: auto !important;
          white-space: normal !important;
          transform: none !important;
        }

      }


      </style>
</head>

<body class="index-page">

  <?php include 'includes/header.php'; ?>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">
      <video class="hero-bg-video" autoplay muted loop playsinline preload="auto" poster="../assets/img/construction/backindex.gif" aria-hidden="true">
        <source src="../assets/img/ind1.mp4" type="video/mp4">
      </video>
      <div class="container" data-aos="fade-up">

        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="hero-content">

              <span class="subtitle">Multisector Professional Solutions in the DRC</span>
              <h1>PFG ASSURE SERVICES SARL</h1>

              <p>
                Company based in Kolwezi, specialized in strategic consulting,
                construction works, logistics, international trade, digital solutions
                and business support in the Democratic Republic of the Congo.
              </p>

              <div class="hero-buttons">
                <a href="quote.php?page=contact" class="btn-primary">Request a Quote</a>
                <a href="services.php?page=services" class="btn-secondary">Discover Our Services</a>
              </div>

              <div class="trust-badges">

                <div class="badge-item">
                  <i class="bi bi-building-check"></i>
                  <div class="badge-text">
                    <span class="count">6+</span>
                    <span class="label">Areas of Expertise</span>
                  </div>
                </div>

                <div class="badge-item">
                  <i class="bi bi-briefcase"></i>
                  <div class="badge-text">
                    <span class="count">DRC</span>
                    <span class="label">Main Area of Operation</span>
                  </div>
                </div>

                <div class="badge-item">
                  <i class="bi bi-people"></i>
                  <div class="badge-text">
                    <span class="count">Professional</span>
                    <span class="label">Structured Support</span>
                  </div>
                </div>

              </div>
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-left">
            <div class="hero-image">
              <img src="../assets/img/construction/debut.JPG"
                   alt="PFG ASSURE SERVICES - Professional Solutions"
                   class="img-fluid">

              <div class="image-badge">
                <span>SARL</span>
                <p>Company registered in the DRC</p>
              </div>
            </div>
          </div>

        </div>

      </div>
    </section>
    <!-- /Hero Section -->


    <!-- Testimonials Section -->
<section id="testimonials" class="testimonials section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="testimonials-slider swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": 1,
          "spaceBetween": 30,
          "pagination": {
            "el": ".swiper-pagination",
            "type": "bullets",
            "clickable": true
          },
          "navigation": {
            "nextEl": ".swiper-button-next",
            "prevEl": ".swiper-button-prev"
          }
        }
      </script>

      <div class="swiper-wrapper">

        <div class="swiper-slide">
          <div class="testimonial-slide" data-aos="fade-up" data-aos-delay="200">
            <div class="testimonial-header">
              <div class="stars-rating">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
              </div>
              <div class="quote-icon">
                <i class="bi bi-quote"></i>
              </div>
            </div>

            <div class="testimonial-body">
              <p>
                "The quality of the services and the professional approach of PFG ASSURE SERVICES
                have significantly improved our internal organization. Their expertise enabled us
                to optimize our operations and strengthen our overall performance."
              </p>
            </div>

            <div class="testimonial-footer">
              <div class="author-info">
                <img src="../assets/img/person/person-f-12.png" alt="Author" class="author-avatar">
                <div class="author-details">
                  <h4>Grace Kalala</h4>
                  <span class="role">Operations Director</span>
                  <span class="company">Lualaba Mining Company</span>
                </div>
              </div>
            </div>

          </div>
        </div>

        <div class="swiper-slide">
          <div class="testimonial-slide" data-aos="fade-up" data-aos-delay="300">
            <div class="testimonial-header">
              <div class="stars-rating">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
              </div>
              <div class="quote-icon">
                <i class="bi bi-quote"></i>
              </div>
            </div>

            <div class="testimonial-body">
              <p>
                "The strategic support and technical expertise of PFG ASSURE SERVICES
                helped improve our execution timelines while ensuring high standards
                of quality in the delivery of our projects."
              </p>
            </div>

            <div class="testimonial-footer">
              <div class="author-info">
                <img src="../assets/img/person/person-m-14.png" alt="Author" class="author-avatar">
                <div class="author-details">
                  <h4>Patrick Mulumba</h4>
                  <span class="role">Project Manager</span>
                  <span class="company">Congo Business Solutions SARL</span>
                </div>
              </div>
            </div>

          </div>
        </div>

        <div class="swiper-slide">
          <div class="testimonial-slide" data-aos="fade-up" data-aos-delay="400">
            <div class="testimonial-header">
              <div class="stars-rating">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
              </div>
              <div class="quote-icon">
                <i class="bi bi-quote"></i>
              </div>
            </div>

            <div class="testimonial-body">
              <p>
                "The strategic collaboration with PFG ASSURE SERVICES facilitated our
                digital transformation. Their innovative approach allowed us to enhance
                our operational efficiency and achieve measurable results in terms of
                performance and growth."
              </p>
            </div>

            <div class="testimonial-footer">
              <div class="author-info">
                <img src="../assets/img/person/person-f-11.png" alt="Author" class="author-avatar">
                <div class="author-details">
                  <h4>Esther Kabongo</h4>
                  <span class="role">Digital Transformation Manager</span>
                  <span class="company">Lualaba Digital Services</span>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>

      <div class="swiper-navigation-wrapper">
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
      </div>

    </div>

  </div>

</section>
<!-- /Testimonials Section -->


  <!-- Certifications Section -->
<section id="certifications" class="certifications section">

  <!-- Section Title -->
  <div class="container section-title">
    <h2>Reliable & Professional Company</h2>
    <p>
      PFG ASSURE SERVICES SARL is committed to delivering structured solutions,
      compliant with professional standards and adapted to the economic realities
      of the Democratic Republic of the Congo.
    </p>
  </div>
  <!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row align-items-center mb-5 content">
      <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
        <h2>Professional Commitment & Regulatory Compliance</h2>
        <p>
          PFG ASSURE SERVICES SARL is a limited liability company registered
          in the Democratic Republic of the Congo, operating in accordance
          with applicable legal requirements. We apply strict standards
          of quality, safety and management across all our multisector activities.
        </p>
      </div>

      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
        <div class="badge-highlight">
          <img src="../assets/img/construction/badge-5.webp"
               alt="Company registered in the DRC"
               class="img-fluid">
          <div class="badge-content">
            <h4>Registered & Compliant Company</h4>
            <p>
              Legally recognized structure committed to professional
              standards and local regulatory requirements.
            </p>
          </div>
        </div>
      </div>
    </div>

    <h2>Our Areas of Expertise</h2>
    <p>
      PFG ASSURE SERVICES supports companies and organizations with
      professional and innovative solutions.
    </p>

    <div class="certification-grid" data-aos="fade-up" data-aos-delay="400">

      <div class="cert-card" data-aos="flip-left" data-aos-delay="100">
        <div class="cert-icon">
          <img src="../assets/img/construction/badge-1.webp" alt="Digital Solutions" class="img-fluid">
        </div>
        <div class="cert-details">
          <h5>Digital Solutions</h5>
          <span class="cert-category">IT & Digital</span>
          <p>
            Web and mobile application development, digital solutions
            and support for business digital transformation.
          </p>
        </div>
      </div>

      <div class="cert-card" data-aos="flip-left" data-aos-delay="200">
        <div class="cert-icon">
          <img src="../assets/img/construction/badge-2.webp" alt="Human Resources" class="img-fluid">
        </div>
        <div class="cert-details">
          <h5>Human Resources Management</h5>
          <span class="cert-category">HR & Organization</span>
          <p>
            Organizational structuring, job description development,
            recruitment and workforce management support.
          </p>
        </div>
      </div>

      <div class="cert-card" data-aos="flip-left" data-aos-delay="300">
        <div class="cert-icon">
          <img src="../assets/img/construction/badge-3.webp" alt="Strategic Consulting" class="img-fluid">
        </div>
        <div class="cert-details">
          <h5>Consulting & Management</h5>
          <span class="cert-category">Business Support</span>
          <p>
            Strategic support for organizations and SMEs to improve
            performance, internal management and sustainable growth.
          </p>
        </div>
      </div>

      <div class="cert-card" data-aos="flip-left" data-aos-delay="400">
        <div class="cert-icon">
          <img src="../assets/img/construction/badge-4.webp" alt="Construction & Technical Works" class="img-fluid">
        </div>
        <div class="cert-details">
          <h5>Construction & Technical Works</h5>
          <span class="cert-category">Infrastructure & Maintenance</span>
          <p>
            Execution of technical works, electrical installations,
            maintenance and rehabilitation of professional infrastructure.
          </p>
        </div>
      </div>

      <div class="cert-card" data-aos="flip-left" data-aos-delay="500">
        <div class="cert-icon">
          <img src="../assets/img/construction/badge-6.webp" alt="Logistics & Transport" class="img-fluid">
        </div>
        <div class="cert-details">
          <h5>Logistics & Transport</h5>
          <span class="cert-category">Flow Management</span>
          <p>
            Logistics solutions, inventory management, transport organization
            and supply chain optimization.
          </p>
        </div>
      </div>

      <div class="cert-card" data-aos="flip-left" data-aos-delay="600">
        <div class="cert-icon">
          <img src="../assets/img/construction/badge-7.webp" alt="Marketing & Communication" class="img-fluid">
        </div>
        <div class="cert-details">
          <h5>Marketing & Communication</h5>
          <span class="cert-category">Branding & Visibility</span>
          <p>
            Visual identity design, digital marketing, SEO optimization
            and corporate communication strategies.
          </p>
        </div>
      </div>

    </div>

    <div class="achievements-banner" data-aos="zoom-in" data-aos-delay="700">
      <div class="row text-center">

        <div class="col-lg-3 col-sm-6">
          <div class="achievement-item">
            <i class="bi bi-award"></i>
            <h3>5+</h3>
            <p>Professional Awards</p>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6">
          <div class="achievement-item">
            <i class="bi bi-shield-check"></i>
            <h3>Zero</h3>
            <p>Security Incidents</p>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6">
          <div class="achievement-item">
            <i class="bi bi-clock-history"></i>
            <h3>2</h3>
            <p>Years of Experience</p>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6">
          <div class="achievement-item">
            <i class="bi bi-people"></i>
            <h3>150+</h3>
            <p>Satisfied Clients</p>
          </div>
        </div>

      </div>
    </div>

  </div>

</section>
<!-- /Certifications Section -->


   <!-- Call To Action Section -->
<section id="call-to-action" class="call-to-action section light-background">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row g-5 align-items-center">

      <div class="col-lg-6">
        <div class="cta-hero-content" data-aos="fade-right" data-aos-delay="200">
          <div class="badge-wrapper">
            <span class="cta-badge">
              <i class="bi bi-shield-check"></i>
              Company registered in the DRC
            </span>
          </div>

          <h2>Develop Your Projects with Professional Multiservice Expertise</h2>
          <p>
            PFG ASSURE SERVICES SARL supports you in your projects involving
            information technology, human resources, construction works,
            logistics and strategic consulting, with a structured and
            performance‑driven approach.
          </p>

          <div class="feature-highlights">
            <div class="highlight-item">
              <i class="bi bi-check-circle-fill"></i>
              <span>Free consultation and personalized needs assessment</span>
            </div>
            <div class="highlight-item">
              <i class="bi bi-check-circle-fill"></i>
              <span>Solutions adapted to local economic realities</span>
            </div>
            <div class="highlight-item">
              <i class="bi bi-check-circle-fill"></i>
              <span>Professional support and rigorous follow‑up</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="cta-form-section" data-aos="fade-left" data-aos-delay="300">
          <div class="form-container">
            <div class="form-header">
              <h3>Request Your Free Quote</h3>
              <p>Start your project with PFG ASSURE SERVICES today</p>
            </div>

            <form action="../forms/get-a-quote.php" method="post" class="php-email-form">
              <input type="hidden" name="csrf_token" value="<?php echo pfg_form_escape($formCsrfToken); ?>">
              <div class="pfg-honeypot" aria-hidden="true">
                <label for="en-home-company-website">Do not fill in this field</label>
                <input type="text" id="en-home-company-website" name="company_website" tabindex="-1" autocomplete="off">
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Your name" maxlength="120" required="">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Your email" maxlength="254" required="">
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group">
                    <input type="tel" name="phone" class="form-control" placeholder="Phone number" maxlength="50" required="">
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group">
                    <select name="type" class="form-control" required="">
                      <option value="">Select the type of service</option>

                      <option value="it">IT & Digital</option>
                      <option value="application-mobile">Mobile Application Development</option>
                      <option value="rh">Human Resources</option>
                      <option value="btp">Construction & Technical Works</option>
                      <option value="logistique">Logistics & Transport</option>
                      <option value="conseil">Consulting & Management</option>

                      <option value="marketing">Marketing & Advertising</option>
                      <option value="branding">Branding & Visual Identity</option>
                      <option value="seo">SEO & Digital Visibility</option>
                      <option value="coaching-universitaire">University Coaching & Support</option>

                      <option value="autre">Other</option>
                    </select>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group">
                    <textarea name="message" class="form-control" rows="4" placeholder="Project details" maxlength="5000" required=""></textarea>
                  </div>
                </div>
              </div>

              <div class="cf-turnstile" data-sitekey="<?php echo pfg_form_escape($turnstileSiteKey); ?>"></div>

              <div class="loading">Sending...</div>
              <div class="error-message"></div>
              <div class="sent-message">Your quote request has been sent successfully.</div>

              <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-send"></i>
                  Submit Request
                </button>

                <div class="contact-alternative">
                  <span>Or call us directly:</span>
                  <a href="tel:+243821222509" class="phone-link">
                    <i class="bi bi-telephone-fill"></i>
                    +243 821 222 509
                  </a>
                </div>
              </div>
            </form>
          </div>

          <div class="trust-indicators" data-aos="fade-up" data-aos-delay="400">
            <div class="row g-3">
              <div class="col-4">
                <div class="trust-item">
                  <div class="trust-icon">
                    <i class="bi bi-clock"></i>
                  </div>
                  <div class="trust-content">
                    <span class="trust-number">24h</span>
                    <span class="trust-label">Response Time</span>
                  </div>
                </div>
              </div>
              <div class="col-4">
                <div class="trust-item">
                  <div class="trust-icon">
                    <i class="bi bi-star-fill"></i>
                  </div>
                  <div class="trust-content">
                    <span class="trust-number">4.9</span>
                    <span class="trust-label">Customer Satisfaction</span>
                  </div>
                </div>
              </div>
              <div class="col-4">
                <div class="trust-item">
                  <div class="trust-icon">
                    <i class="bi bi-briefcase-fill"></i>
                  </div>
                  <div class="trust-content">
                    <span class="trust-number">50+</span>
                    <span class="trust-label">Completed Projects</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

  </div>

</section>
<!-- /Call To Action Section -->


  </main>

  <?php include 'includes/footer.php'; ?>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  <script src="../assets/vendor/php-email-form/validate.js"></script>
  <script src="../assets/vendor/aos/aos.js"></script>
  <script src="../assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="../assets/js/main.js"></script>

</body>
</html>

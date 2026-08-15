<?php
require_once __DIR__ . '/includes/form-security.php';
$formCsrfToken = pfg_form_csrf_token();
$turnstileSiteKey = pfg_turnstile_site_key();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
<title> Accueil | PFG ASSURE SERVICES SARL RDC</title>
  <meta name="description" content="PFG ASSURE SERVICES SARL accompagne les entreprises en RDC dans le numérique, les ressources humaines, le BTP, la logistique et le conseil.">
  <link rel="canonical" href="https://www.pfgassureservices.com/">
  <link rel="alternate" hreflang="fr" href="https://www.pfgassureservices.com/">
  <link rel="alternate" hreflang="en" href="https://www.pfgassureservices.com/en/">
  <link rel="alternate" hreflang="x-default" href="https://www.pfgassureservices.com/">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="fr_CD">
  <meta property="og:locale:alternate" content="en_US">
  <meta property="og:title" content="Accueil | PFG ASSURE SERVICES SARL RDC">
  <meta property="og:description" content="PFG ASSURE SERVICES SARL accompagne les entreprises en RDC dans le numérique, les ressources humaines, le BTP, la logistique et le conseil.">
  <meta property="og:url" content="https://www.pfgassureservices.com/">
  <meta property="og:image" content="https://www.pfgassureservices.com/assets/img/construction/debut.JPG">
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "PFG ASSURE SERVICES SARL",
    "url": "https://www.pfgassureservices.com/",
    "logo": "https://www.pfgassureservices.com/assets/img/LOGO-PNG-2.png",
    "email": "contact@pfgassureservices.com",
    "telephone": "+243 821 222 509",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "02 Avenue Fridolin Mutunda, Quartier Joli Site, Commune de Manika",
      "addressLocality": "Kolwezi",
      "addressCountry": "CD"
    },
    "sameAs": [
      "https://x.com/PfgSarl5761",
      "https://www.facebook.com/profile.php?id=61579455038407",
      "https://www.instagram.com/pfg.assure.services/",
      "https://www.linkedin.com/company/pfg-assure-services-sarl/?viewAsMember=true"
    ]
  }
  </script>
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/mon_ico.ico" rel="icon">
  <link href="assets/img/LOGO-PNG-2.png" rel="LOGO-ASSURE-SERVICES">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
<link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="assets/vendor/aos/aos.css" rel="stylesheet">
<link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

<!-- Main CSS File -->
<link href="assets/css/main.css" rel="stylesheet">

<!-- Custom CSS (toujours en dernier) -->
<link href="assets/css/custom.css" rel="stylesheet">




  <!-- =======================================================
  * Template Name: Constructo
  * Template URL: https://bootstrapmade.com/constructo-bootstrap-construction-template/
  * Updated: Aug 30 2025 with Bootstrap v5.3.8
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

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

  <video class="hero-bg-video" autoplay muted loop playsinline preload="auto" poster="assets/img/construction/backindex.gif" aria-hidden="true">
    <source src="assets/img/ind1.mp4" type="video/mp4">
  </video>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="hero-content" data-aos="fade-right" data-aos-delay="200">

          <span class="subtitle">Solutions Professionnelles Multisectorielles en RDC</span>

          <h1>PFG ASSURE SERVICES SARL</h1>

          <p>
            Entreprise basée à Kolwezi, spécialisée en conseil stratégique, 
            BTP, logistique, commerce international, solutions numériques 
            et accompagnement des entreprises en République Démocratique du Congo.
          </p>

          <div class="hero-buttons">
            <a href="quote.php?page=contact" class="btn-primary">Demander un devis</a>
            <a href="services.php?page=services" class="btn-secondary">Découvrir nos services</a>
          </div>

          <div class="trust-badges">

            <div class="badge-item">
              <i class="bi bi-building-check"></i>
              <div class="badge-text">
                <span class="count">6+</span>
                <span class="label">Domaines d’intervention</span>
              </div>
            </div>

            <div class="badge-item">
              <i class="bi bi-briefcase"></i>
              <div class="badge-text">
                <span class="count">RDC</span>
                <span class="label">Zone d’intervention principale</span>
              </div>
            </div>

            <div class="badge-item">
              <i class="bi bi-people"></i>
              <div class="badge-text">
                <span class="count">Professionnel</span>
                <span class="label">Accompagnement structuré</span>
              </div>
            </div>

          </div>
        </div>
      </div>

     
      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
        <div class="hero-image">
          <img src="assets/img/construction/debut.JPG" 
               alt="PFG ASSURE SERVICES - Solutions professionnelles" 
               class="img-fluid">

          <div class="image-badge">
            <span>SARL</span>
            <p>Entreprise enregistrée en RDC</p>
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
                  "La qualité des services et l’approche professionnelle de PFG ASSURE SERVICES 
                  ont significativement amélioré notre organisation interne. Leur expertise 
                  nous a permis d’optimiser nos opérations et de renforcer notre performance globale."
                </p>
              </div>
              <div class="testimonial-footer">
                <div class="author-info">
                  <img src="assets/img/person/person-f-12.png" alt="Auteur" class="author-avatar">
                  <div class="author-details">
                    <h4>Grace Kalala</h4>
                    <span class="role">Directrice des Opérations</span>
                    <span class="company">Entreprise Minière du Lualaba</span>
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
                  "L’accompagnement stratégique et l’expertise technique de PFG ASSURE SERVICES 
                  ont permis d’améliorer nos délais d’exécution tout en garantissant des standards 
                  élevés de qualité dans la réalisation de nos projets."
                </p>
              </div>
              <div class="testimonial-footer">
                <div class="author-info">
                  <img src="assets/img/person/person-m-14.png" alt="Auteur" class="author-avatar">
                  <div class="author-details">
                    <h4>Patrick Mulumba</h4>
                    <span class="role">Chef de Projet</span>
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
                    "La collaboration stratégique avec PFG ASSURE SERVICES a facilité notre 
                    transformation digitale. Leur approche innovante nous a permis d’améliorer 
                    notre efficacité opérationnelle et d’obtenir des résultats mesurables 
                    en matière de performance et de croissance."
                  </p>
                </div>
                <div class="testimonial-footer">
                  <div class="author-info">
                    <img src="assets/img/person/person-f-11.png" alt="Auteur" class="author-avatar">
                    <div class="author-details">
                      <h4>Esther Kabongo</h4>
                      <span class="role">Responsable Transformation Digitale</span>
                      <span class="company">Lualaba Digital Services</span>
                    </div>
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

    </section><!-- /Testimonials Section -->

    <!-- Certifications Section -->
    <section id="certifications" class="certifications section">

      <!-- Section Title -->
  <div class="container section-title">
  <h2>Entreprise Fiable & Professionnelle</h2>
  <p>
    PFG ASSURE SERVICES SARL s’engage à fournir des solutions structurées, 
    conformes aux standards professionnels et adaptées aux réalités 
    économiques de la République Démocratique du Congo.
  </p>
</div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center mb-5 content">
  <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
    <h2>Engagement Professionnel & Conformité Réglementaire</h2>
    <p>
      PFG ASSURE SERVICES SARL est une société à responsabilité limitée 
      enregistrée en République Démocratique du Congo, opérant conformément 
      aux dispositions légales en vigueur. Nous appliquons des standards 
      rigoureux de qualité, de sécurité et de gestion dans l’ensemble 
      de nos interventions multisectorielles.
    </p>
  </div>

  <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
    <div class="badge-highlight">
      <img src="assets/img/construction/badge-5.webp" 
           alt="Entreprise enregistrée RDC" 
           class="img-fluid">
      <div class="badge-content">
        <h4>Société enregistrée & conforme</h4>
        <p>
          Structure légale reconnue, engagée dans le respect des normes 
          professionnelles et des exigences réglementaires locales.
        </p>
      </div>
    </div>
  </div>
</div>


  <h2>Nos domaines d’expertise</h2>
<p>PFG ASSURE SERVICES accompagne les entreprises et organisations avec des solutions professionnelles et innovantes.</p>
  <div class="certification-grid" data-aos="fade-up" data-aos-delay="400">

  <div class="cert-card" data-aos="flip-left" data-aos-delay="100">
    <div class="cert-icon">
      <img src="assets/img/construction/badge-1.webp" alt="Solutions Numériques" class="img-fluid">
    </div>
    <div class="cert-details">
      <h5>Solutions Numériques</h5>
      <span class="cert-category">Informatique & Digital</span>
      <p>Développement d’applications web et mobiles, solutions digitales et accompagnement des entreprises dans leur transformation numérique.</p>
    </div>
  </div>

  <div class="cert-card" data-aos="flip-left" data-aos-delay="200">
    <div class="cert-icon">
      <img src="assets/img/construction/badge-2.webp" alt="Ressources Humaines" class="img-fluid">
    </div>
    <div class="cert-details">
      <h5>Gestion des Ressources Humaines</h5>
      <span class="cert-category">RH & Organisation</span>
      <p>Mise en place d’organigrammes, création de fiches de poste, recrutement et accompagnement des entreprises dans la gestion du personnel.</p>
    </div>
  </div>

  <div class="cert-card" data-aos="flip-left" data-aos-delay="300">
    <div class="cert-icon">
      <img src="assets/img/construction/badge-3.webp" alt="Conseil Stratégique" class="img-fluid">
    </div>
    <div class="cert-details">
      <h5>Conseil & Gestion</h5>
      <span class="cert-category">Accompagnement</span>
      <p>Appui stratégique aux organisations et PME pour améliorer leur performance, leur gestion interne et leur développement.</p>
    </div>
  </div>

  <div class="cert-card" data-aos="flip-left" data-aos-delay="400">
    <div class="cert-icon">
      <img src="assets/img/construction/badge-4.webp" alt="BTP Travaux Techniques" class="img-fluid">
    </div>
    <div class="cert-details">
      <h5>BTP & Travaux Techniques</h5>
      <span class="cert-category">Infrastructure & Maintenance</span>
      <p>Réalisation de travaux techniques, installation électrique, maintenance et réhabilitation d’infrastructures professionnelles.</p>
    </div>
  </div>

  <div class="cert-card" data-aos="flip-left" data-aos-delay="500">
    <div class="cert-icon">
      <img src="assets/img/construction/badge-6.webp" alt="Logistique Transport" class="img-fluid">
    </div>
    <div class="cert-details">
      <h5>Logistique & Transport</h5>
      <span class="cert-category">Gestion des flux</span>
      <p>Solutions logistiques, gestion des stocks, organisation des transports et optimisation des chaînes d’approvisionnement.</p>
    </div>
  </div>

  <div class="cert-card" data-aos="flip-left" data-aos-delay="600">
    <div class="cert-icon">
      <img src="assets/img/construction/badge-7.webp" alt="Marketing Digital" class="img-fluid">
    </div>
    <div class="cert-details">
      <h5>Marketing & Communication</h5>
      <span class="cert-category">Branding & Visibilité</span>
      <p>Création d’identité visuelle, marketing digital, référencement SEO et stratégies de communication pour les entreprises.</p>
    </div>
  </div>

</div>

       <div class="achievements-banner" data-aos="zoom-in" data-aos-delay="700">
  <div class="row text-center">

    <div class="col-lg-3 col-sm-6">
      <div class="achievement-item">
        <i class="bi bi-award"></i>
        <h3>5+</h3>
        <p>Distinctions professionnelles</p>
      </div>
    </div>

    <div class="col-lg-3 col-sm-6">
      <div class="achievement-item">
        <i class="bi bi-shield-check"></i>
        <h3>Zéro</h3>
        <p>Incident de sécurité</p>
      </div>
    </div>

    <div class="col-lg-3 col-sm-6">
      <div class="achievement-item">
        <i class="bi bi-clock-history"></i>
        <h3>2</h3>
        <p>Années d’expérience</p>
      </div>
    </div>

    <div class="col-lg-3 col-sm-6">
      <div class="achievement-item">
        <i class="bi bi-people"></i>
        <h3>150+</h3>
        <p>Clients satisfaits</p>
      </div>
    </div>

  </div>
</div>

      </div>

    </section><!-- /Certifications Section -->



   <!-- Call To Action Section -->
<section id="call-to-action" class="call-to-action section light-background">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row g-5 align-items-center">

      <div class="col-lg-6">
        <div class="cta-hero-content" data-aos="fade-right" data-aos-delay="200">
          <div class="badge-wrapper">
            <span class="cta-badge">
              <i class="bi bi-shield-check"></i>
              Société enregistrée en RDC
            </span>
          </div>

          <h2>Développez vos projets avec une expertise multiservices professionnelle</h2>
          <p>
            PFG ASSURE SERVICES SARL vous accompagne dans vos projets en 
            informatique, ressources humaines, BTP, logistique et conseil 
            stratégique, avec une approche structurée et orientée performance.
          </p>

          <div class="feature-highlights">
            <div class="highlight-item">
              <i class="bi bi-check-circle-fill"></i>
              <span>Consultation gratuite et analyse personnalisée de votre besoin</span>
            </div>
            <div class="highlight-item">
              <i class="bi bi-check-circle-fill"></i>
              <span>Solutions adaptées aux réalités économiques locales</span>
            </div>
            <div class="highlight-item">
              <i class="bi bi-check-circle-fill"></i>
              <span>Accompagnement professionnel et suivi rigoureux</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="cta-form-section" data-aos="fade-left" data-aos-delay="300">
          <div class="form-container">
            <div class="form-header">
              <h3>Demandez votre devis gratuit</h3>
              <p>Démarrez votre projet avec PFG ASSURE SERVICES dès aujourd’hui</p>
            </div>

            <form action="forms/get-a-quote.php" method="post" class="php-email-form">
              <input type="hidden" name="csrf_token" value="<?php echo pfg_form_escape($formCsrfToken); ?>">
              <div class="pfg-honeypot" aria-hidden="true">
                <label for="home-company-website">Ne pas remplir ce champ</label>
                <input type="text" id="home-company-website" name="company_website" tabindex="-1" autocomplete="off">
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Votre nom" maxlength="120" required="">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Votre email" maxlength="254" required="">
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group">
                    <input type="tel" name="phone" class="form-control" placeholder="Numéro de téléphone" maxlength="50" required="">
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group">
                    <select name="type" class="form-control" required="">
                    <option value="">Sélectionnez le type de service</option>

                    <option value="it">Informatique & Numérique</option>
                    <option value="application-mobile">Développement d’Applications Mobiles</option>
                    <option value="rh">Ressources Humaines</option>
                    <option value="btp">BTP & Travaux Techniques</option>
                    <option value="logistique">Logistique & Transport</option>
                    <option value="conseil">Conseil & Gestion</option>

                    <option value="marketing">Marketing & Publicité</option>
                    <option value="branding">Branding & Identité Visuelle</option>
                    <option value="seo">Référencement SEO & Visibilité Digitale</option>
                    <option value="coaching-universitaire">Coaching & Accompagnement Universitaire</option>

                    <option value="autre">Autre</option>
                  </select>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group">
                    <textarea name="message" class="form-control" rows="4" placeholder="Détails de votre projet" maxlength="5000" required=""></textarea>
                  </div>
                </div>
              </div>

              <div class="cf-turnstile" data-sitekey="<?php echo pfg_form_escape($turnstileSiteKey); ?>"></div>

              <div class="loading">Envoi en cours...</div>
              <div class="error-message"></div>
              <div class="sent-message">Votre demande de devis a été envoyée avec succès.</div>

              <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-send"></i>
                  Envoyer la demande
                </button>

                <div class="contact-alternative">
                  <span>Ou appelez-nous directement :</span>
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
                    <span class="trust-label">Délai de réponse</span>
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
                    <span class="trust-label">Satisfaction client</span>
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
                    <span class="trust-label">Projets réalisés</span>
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
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>

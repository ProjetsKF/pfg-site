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
  <title> Contact | PFG ASSURE SERVICES SARL RDC</title>
  <meta name="description" content="Contactez PFG ASSURE SERVICES SARL à Kolwezi pour présenter votre besoin, poser une question ou échanger sur un projet professionnel.">
  <link rel="canonical" href="https://www.pfgassureservices.com/contact.php">
  <link rel="alternate" hreflang="fr" href="https://www.pfgassureservices.com/contact.php">
  <link rel="alternate" hreflang="en" href="https://www.pfgassureservices.com/en/contact.php">
  <link rel="alternate" hreflang="x-default" href="https://www.pfgassureservices.com/contact.php">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="fr_CD">
  <meta property="og:locale:alternate" content="en_US">
  <meta property="og:title" content="Contact | PFG ASSURE SERVICES SARL RDC">
  <meta property="og:description" content="Contactez PFG ASSURE SERVICES SARL à Kolwezi pour présenter votre besoin, poser une question ou échanger sur un projet professionnel.">
  <meta property="og:url" content="https://www.pfgassureservices.com/contact.php">
  <meta property="og:image" content="https://www.pfgassureservices.com/assets/img/construction/debut.JPG">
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
    <link href="assets/css/custom.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Constructo
  * Template URL: https://bootstrapmade.com/constructo-bootstrap-construction-template/
  * Updated: Aug 30 2025 with Bootstrap v5.3.8
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="contact-page">

   <?php include 'includes/header.php'; ?>

 <main class="main">

  <!-- Page Title -->
  <div class="page-title light-background">
    <div class="container d-lg-flex justify-content-between align-items-center">
      <h1 class="mb-2 mb-lg-0">Contact</h1>
      <nav class="breadcrumbs">
        <ol>
          <li><a href="index.php">Accueil</a></li>
          <li class="current">Contact</li>
        </ol>
      </nav>
    </div>
  </div><!-- End Page Title -->


  <!-- Contact Section -->
  <section id="contact" class="contact section">

    <div class="container">
      <div class="contact-wrapper">

        <!-- Left Panel -->
        <div class="contact-info-panel">
          <div class="contact-info-header">
            <h3>PFG ASSURE SERVICES SARL</h3>
            <p>
              Société multiservices basée à Kolwezi, spécialisée en conseil, 
              BTP, logistique, ressources humaines, commerce et solutions numériques.
            </p>
          </div>

          <div class="contact-info-cards">

            <div class="info-card">
              <div class="icon-container">
                <i class="bi bi-pin-map-fill"></i>
              </div>
              <div class="card-content">
                <h4>Notre Localisation</h4>
                <p>
                  02 Avenue Fridolin Mutunda<br>
                  Quartier Joli Site<br>
                  Commune de Manika<br>
                  Kolwezi – RDC
                </p>
              </div>
            </div>

            <div class="info-card">
              <div class="icon-container">
                <i class="bi bi-envelope-open"></i>
              </div>
              <div class="card-content">
                <h4>Email</h4>
                <p>contact@pfgassureservices.com</p>
              </div>
            </div>

            <div class="info-card">
              <div class="icon-container">
                <i class="bi bi-telephone-fill"></i>
              </div>
              <div class="card-content">
                <h4>Téléphone</h4>
                <p>+243 821 222 509</p>
              </div>
            </div>

            <div class="info-card">
              <div class="icon-container">
                <i class="bi bi-clock-history"></i>
              </div>
              <div class="card-content">
                <h4>Heures d’ouverture</h4>
                <p>Lundi - Samedi : 08h00 - 18h00</p>
              </div>
            </div>

          </div>

          <div class="social-links-panel">
            <h5>Suivez-nous</h5>
            <div class="social-icons">
              <a href="#"><i class="bi bi-facebook"></i></a>
              <a href="#"><i class="bi bi-linkedin"></i></a>
              <a href="#"><i class="bi bi-instagram"></i></a>
              <a href="#"><i class="bi bi-youtube"></i></a>
            </div>
          </div>
        </div>


        <!-- Right Panel -->
        <div class="contact-form-panel">

          <div class="map-container">
            <iframe 
              src="https://www.google.com/maps?q=Kolwezi,RDC&output=embed" 
              width="100%" 
              height="100%" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy">
            </iframe>
          </div>

          <div class="form-container">
            <h3>Envoyez-nous un message</h3>
            <p>
              Contactez PFG ASSURE SERVICES pour toute demande d’information, 
              devis ou collaboration professionnelle.
            </p>

            <form action="forms/contact.php" method="post" class="php-email-form">
              <input type="hidden" name="csrf_token" value="<?php echo pfg_form_escape($formCsrfToken); ?>">
              <div class="pfg-honeypot" aria-hidden="true">
                <label for="contact-company-website">Ne pas remplir ce champ</label>
                <input type="text" id="contact-company-website" name="company_website" tabindex="-1" autocomplete="off">
              </div>

              <div class="form-floating mb-3">
                <input type="text" class="form-control" id="nameInput" name="name" placeholder="Nom complet" maxlength="120" required="">
                <label for="nameInput">Nom complet</label>
              </div>

              <div class="form-floating mb-3">
                <input type="email" class="form-control" id="emailInput" name="email" placeholder="Adresse Email" maxlength="254" required="">
                <label for="emailInput">Adresse Email</label>
              </div>

              <div class="form-floating mb-3">
                <input type="text" class="form-control" id="subjectInput" name="subject" placeholder="Sujet" maxlength="150" required="">
                <label for="subjectInput">Sujet</label>
              </div>

              <div class="form-floating mb-3">
                <textarea class="form-control" id="messageInput" name="message" rows="5" placeholder="Votre message" style="height: 150px" maxlength="5000" required=""></textarea>
                <label for="messageInput">Votre message</label>
              </div>

              <div class="cf-turnstile" data-sitekey="<?php echo pfg_form_escape($turnstileSiteKey); ?>"></div>

              <div class="my-3">
                <div class="loading">Envoi en cours...</div>
                <div class="error-message"></div>
                <div class="sent-message">Votre message a été envoyé avec succès.</div>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn-submit">
                  Envoyer le message <i class="bi bi-send-fill ms-2"></i>
                </button>
              </div>

            </form>
          </div>
        </div>

      </div>
    </div>

  </section><!-- /Contact Section -->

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

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>

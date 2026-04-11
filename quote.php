<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Demande de Devis - PFG ASSURE SERVICES</title>
  <meta name="description" content="">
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
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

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

<body class="quote-page">

    <?php include 'includes/header.php'; ?>

  <main class="main">

    <!-- Page Title -->
<div class="page-title light-background">
  <div class="container d-lg-flex justify-content-between align-items-center">
    <h1 class="mb-2 mb-lg-0">Demande de Devis</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="index.php">Accueil</a></li>
        <li class="current">Demande de Devis</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->


<!-- Quote Section -->
<section id="quote" class="quote section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="quote-form-container">
          <div class="row g-0">

            <!-- Left Info -->
            <div class="col-lg-6">
              <div class="quote-info">
                <div class="quote-content">
                  <h3>Prêt à concrétiser votre projet ?</h3>
                  <p>
                    PFG ASSURE SERVICES SARL vous accompagne dans vos projets 
                    en informatique, ressources humaines, BTP, logistique 
                    et conseil stratégique avec une approche professionnelle 
                    et des solutions adaptées à vos besoins.
                  </p>

                  <div class="contact-items">

                    <div class="contact-item">
                      <div class="contact-icon">
                        <i class="bi bi-telephone"></i>
                      </div>
                      <div class="contact-details">
                        <h4>Appelez-nous directement</h4>
                        <p>+243 821 222 509</p>
                      </div>
                    </div>

                    <div class="contact-item">
                      <div class="contact-icon">
                        <i class="bi bi-envelope"></i>
                      </div>
                      <div class="contact-details">
                        <h4>Email</h4>
                        <p>ndosamuna@pfgassureservices.com</p>
                      </div>
                    </div>

                    <div class="contact-item">
                      <div class="contact-icon">
                        <i class="bi bi-clock"></i>
                      </div>
                      <div class="contact-details">
                        <h4>Délai de réponse</h4>
                        <p>Sous 24 heures</p>
                      </div>
                    </div>

                  </div>

                  <div class="trust-badges">
                    <div class="trust-badge">
                      <i class="bi bi-shield-check"></i>
                      <span>Société enregistrée en RDC</span>
                    </div>
                    <div class="trust-badge">
                      <i class="bi bi-briefcase"></i>
                      <span>Expertise multiservices</span>
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <!-- Right Form -->
            <div class="col-lg-6">
              <div class="quote-form-wrapper">
                <form action="forms/quote.php" method="post" class="php-email-form">

                  <div class="form-header">
                    <h4>Demandez votre devis gratuit</h4>
                    <p>Remplissez le formulaire ci-dessous et nous vous répondrons rapidement.</p>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Votre nom" required="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Votre email" required="">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <input type="tel" name="phone" class="form-control" placeholder="Votre téléphone" required="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <select name="type" class="form-control" required="">
                          <option value="">Sélectionnez le type de service</option>
                          <option value="it">Informatique & Numérique</option>
                          <option value="rh">Ressources Humaines</option>
                          <option value="btp">BTP & Travaux Techniques</option>
                          <option value="logistique">Logistique & Transport</option>
                          <option value="conseil">Conseil & Gestion</option>
                          <option value="autre">Autre</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <select name="timeline" class="form-control" required="">
                          <option value="">Délai souhaité</option>
                          <option value="urgent">Urgent</option>
                          <option value="1-3mois">1 à 3 mois</option>
                          <option value="3-6mois">3 à 6 mois</option>
                          <option value="6-12mois">6 à 12 mois</option>
                          <option value="planification">En phase de planification</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <input type="text" name="budget" class="form-control" placeholder="Budget estimatif (optionnel)">
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <textarea class="form-control" name="message" rows="5" placeholder="Détails du projet - Décrivez vos besoins et exigences spécifiques..." required=""></textarea>
                  </div>

                  <div class="loading">Envoi en cours...</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Votre demande de devis a été envoyée avec succès. Nous vous contacterons sous 24 heures.</div>

                  <div class="text-center">
                    <button type="submit">Obtenir un devis gratuit</button>
                  </div>

                </form>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>

</section>
<!-- /Quote Section -->

  </main>

<?php include 'includes/footer.php'; ?>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>
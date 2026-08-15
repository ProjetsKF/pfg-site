<?php
http_response_code(410);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Projet non disponible | PFG ASSURE SERVICES SARL RDC</title>
  <meta name="description" content="Cette ancienne page de détail de projet n’est plus disponible. Consultez les projets de PFG ASSURE SERVICES SARL.">
  <meta name="robots" content="noindex, follow">

  <link href="assets/img/mon_ico.ico" rel="icon">
  <link href="assets/img/LOGO-PNG-2.png" rel="apple-touch-icon">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/custom.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="project-details-page">
  <?php include 'includes/header.php'; ?>

  <main class="main">
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Projet non disponible</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Accueil</a></li>
            <li class="current">Projet non disponible</li>
          </ol>
        </nav>
      </div>
    </div>

    <section class="section">
      <div class="container text-center" data-aos="fade-up">
        <div class="mx-auto p-4 p-md-5 bg-light rounded-4" style="max-width: 760px;">
          <i class="bi bi-exclamation-circle display-3 text-primary"></i>
          <h2 class="mt-4">Projet non disponible</h2>
          <p class="lead mb-4">Cette ancienne page de détail de projet n’est plus disponible. Vous pouvez consulter nos projets actuellement présentés sur le site.</p>
          <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
            <a href="projects.php" class="btn btn-primary"><i class="bi bi-house-door me-2"></i>Voir nos projets</a>
            <a href="index.php" class="btn btn-outline-primary">Retour à l’accueil</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <div id="preloader"></div>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/js/main.js"></script>
</body>

</html>

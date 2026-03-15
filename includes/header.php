<header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com">contact@pfgassureservices.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+243 821 222 509</span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-cente">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.php" class="logo d-flex align-items-center">
        <img src="assets/img/LOGO-PNG-1.PNG" alt="PFG ASSURE SERVICES Logo" style="max-height: 60px;">
      </a>

<?php $p = basename($_SERVER['PHP_SELF']); ?>
        <nav id="navmenu" class="navmenu">
  <ul class="nav-menu">

          <li><a href="index.php" class="<?= $p=='index.php'?'active':'' ?>">
            <i class="bi bi-house"></i><span>Accueil</span></a></li>

          <li><a href="about.php" class="<?= $p=='about.php'?'active':'' ?>">
            <i class="bi bi-building"></i><span>À propos</span></a></li>

          <li><a href="services.php" class="<?= $p=='services.php'?'active':'' ?>">
            <i class="bi bi-briefcase"></i><span>Services</span></a></li>

          <li><a href="projects.php" class="<?= $p=='projects.php'?'active':'' ?>">
            <i class="bi bi-kanban"></i><span>Projets</span></a></li>

          <li><a href="team.php" class="<?= $p=='team.php'?'active':'' ?>">
            <i class="bi bi-people"></i><span>Équipe</span></a></li>

          <li class="dropdown">
          <a href="#"><i class="bi bi-grid"></i><span>Plus</span><i class="bi bi-chevron-down ms-auto"></i></a>
          <ul class="dropdown-menu">      
          <li><a href="quote.php" class="<?= $p=='quote.php'?'active':'' ?>">Demande de devis</a></li>
          <li><a href="terms.php" class="<?= $p=='terms.php'?'active':'' ?>">Conditions</a></li>
          <li><a href="privacy.php" class="<?= $p=='privacy.php'?'active':'' ?>">Confidentialité</a></li>
          </ul>
          </li>

          <li><a href="contact.php" class="contact-btn <?= $p=='contact.php'?'active':'' ?>"><i class="bi bi-telephone"></i><span>Contact</span></a></li>

          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>

      </div>

    </div>

  </header>

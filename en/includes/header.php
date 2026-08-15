<header id="header" class="header sticky-top">

  <div class="topbar d-flex align-items-center dark-background">
    <div class="container d-flex justify-content-center justify-content-md-between">
      <div class="contact-info d-flex align-items-center">
        <i class="bi bi-envelope d-flex align-items-center">
          <a href="mailto:contact@pfgassureservices.com">contact@pfgassureservices.com</a>
        </i>
        <i class="bi bi-phone d-flex align-items-center ms-4">
          <span>+243 821 222 509</span>
        </i>
      </div>

      <div class="social-links d-none d-md-flex align-items-center">
        <a href="https://x.com/PfgSarl5761" target="_blank" class="twitter">
          <i class="bi bi-twitter-x"></i>
        </a>
        <a href="https://www.facebook.com/profile.php?id=61579455038407" target="_blank" class="facebook">
          <i class="bi bi-facebook"></i>
        </a>
        <a href="https://www.instagram.com/pfg.assure.services/" target="_blank" class="instagram">
          <i class="bi bi-instagram"></i>
        </a>
        <a href="https://www.linkedin.com/company/pfg-assure-services-sarl/?viewAsMember=true" target="_blank" class="linkedin">
          <i class="bi bi-linkedin"></i>
        </a>
      </div>
    </div>
  </div>
  <!-- End Top Bar -->

  <div class="branding d-flex align-items-center">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <!-- ✅ Logo → Home EN -->
      <a href="index.php" class="logo d-flex align-items-center">
        <img src="../assets/img/LOGO-PNG-1.png" alt="PFG ASSURE SERVICES Logo" style="max-height: 60px;">
      </a>

<?php $p = basename($_SERVER['PHP_SELF']); ?>
      <nav id="navmenu" class="navmenu">
        <ul class="nav-menu">

          <li>
            <a href="index.php" class="<?= $p=='index.php'?'active':'' ?>">
              <i class="bi bi-house"></i><span>Home</span>
            </a>
          </li>

          <li>
            <a href="about.php" class="<?= $p=='about.php'?'active':'' ?>">
              <i class="bi bi-building"></i><span>About Us</span>
            </a>
          </li>

          <li>
            <a href="services.php" class="<?= $p=='services.php'?'active':'' ?>">
              <i class="bi bi-briefcase"></i><span>Services</span>
            </a>
          </li>

          <li>
            <a href="projects.php" class="<?= $p=='projects.php'?'active':'' ?>">
              <i class="bi bi-kanban"></i><span>Projects</span>
            </a>
          </li>

          <li>
            <a href="team.php" class="<?= $p=='team.php'?'active':'' ?>">
              <i class="bi bi-people"></i><span>Team</span>
            </a>
          </li>

          <li class="dropdown">
            <a href="#" class="toggle-dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="bi bi-grid"></i><span>More</span>
              <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul class="dropdown-menu">
              <li><a href="quote.php" class="<?= $p=='quote.php'?'active':'' ?>">Request a Quote</a></li>
              <li><a href="terms.php" class="<?= $p=='terms.php'?'active':'' ?>">Terms & Conditions</a></li>
              <li><a href="privacy.php" class="<?= $p=='privacy.php'?'active':'' ?>">Privacy Policy</a></li>
            </ul>
          </li>

          <li>
            <a href="contact.php" class="contact-btn <?= $p=='contact.php'?'active':'' ?>">
              <i class="bi bi-telephone"></i><span>Contact</span>
            </a>
          </li>

        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <!-- ===== Language Menu ===== -->
    <div class="lang-toggle">
  <a href="../index.php" class="lang-option">
    <img src="https://flagcdn.com/w20/fr.png" alt="FR"> FR
  </a>
  <a href="#" class="lang-option active">
    <img src="https://flagcdn.com/w20/us.png" alt="EN"> EN
  </a>
</div>



        <style>
/* === Toggle langue - couleurs logo PFG ASSURE === */

.lang-toggle {
  display: flex;
  background-color: #0d5aa7; /* bleu principal */
  border-radius: 30px;
  padding: 3px;
  width: fit-content;
}

.lang-option {
  border: none;
  background: transparent !important;
  color: #ffffff !important;
  font-size: 13px;
  font-weight: 600;
  padding: 6px 14px;
  border-radius: 25px;
  cursor: pointer;
  transition: all 0.25s ease-in-out;
}

/* ✅ Partie ACTIVE = ROUGE LOGO + TEXTE BLANC */
.lang-option.active {
  background-color: #c8232c !important; /* rouge du logo */
  color: #ffffff !important;
}

/* Hover léger */
.lang-option:not(.active):hover {
  background-color: rgba(255, 255, 255, 0.15);
}

/* === Réduction toggle langue sur mobile === */
@media (max-width: 768px) {

  .lang-toggle {
    padding: 2px;
    border-radius: 22px;
  }

  .lang-option {
    font-size: 11px;
    padding: 4px 10px;
    border-radius: 20px;
  }

}

/*--------------------------------------------------------------
# Navigation Menu
--------------------------------------------------------------*/
/* Navmenu - Desktop */
@media (min-width: 1200px) {
  .navmenu {
    padding: 0;
  }

  .navmenu ul {
    margin: 0;
    padding: 0;
    display: flex;
    list-style: none;
    align-items: center;
  }

  .navmenu li {
    position: relative;
  }

  .navmenu a,
  .navmenu a:focus {
    color: var(--nav-color);
    padding: 18px 15px;
    font-size: 16px;
    font-family: var(--nav-font);
    font-weight: 400;
    display: flex;
    align-items: center;
    justify-content: space-between;
    white-space: nowrap;
    transition: 0.3s;
  }

  .navmenu a i,
  .navmenu a:focus i {
    font-size: 12px;
    line-height: 0;
    margin-left: 5px;
    transition: 0.3s;
  }

  .navmenu li:last-child a {
    padding-right: 0;
  }

  .navmenu li:hover>a,
  .navmenu .active,
  .navmenu .active:focus {
    color: var(--nav-hover-color);
  }

  .navmenu .dropdown ul {
    margin: 0;
    padding: 10px 0;
    background: var(--nav-dropdown-background-color);
    display: block;
    position: absolute;
    visibility: hidden;
    left: 14px;
    top: 130%;
    opacity: 0;
    transition: 0.3s;
    border-radius: 4px;
    z-index: 99;
    box-shadow: 0px 0px 30px rgba(0, 0, 0, 0.1);
  }

  .navmenu .dropdown ul li {
    min-width: 200px;
  }

  .navmenu .dropdown ul a {
    padding: 10px 20px;
    font-size: 15px;
    text-transform: none;
    color: var(--nav-dropdown-color);
  }

  .navmenu .dropdown ul a i {
    font-size: 12px;
  }

  .navmenu .dropdown ul a:hover,
  .navmenu .dropdown ul .active:hover,
  .navmenu .dropdown ul li:hover>a {
    color: var(--nav-dropdown-hover-color);
  }

  .navmenu .dropdown:hover>ul {
    opacity: 1;
    top: 100%;
    visibility: visible;
  }

  .navmenu .dropdown .dropdown ul {
    top: 0;
    left: -90%;
    visibility: hidden;
  }

  .navmenu .dropdown .dropdown:hover>ul {
    opacity: 1;
    top: 0;
    left: -100%;
    visibility: visible;
  }
}
/* Navmenu - Mobile */
@media (max-width: 1199px) {
  .mobile-nav-toggle {
    color: var(--nav-color);
    font-size: 28px;
    line-height: 0;
    margin-right: 10px;
    cursor: pointer;
    transition: color 0.3s;
  }

  .navmenu {
    padding: 0;
    z-index: 9997;
  }

  .navmenu ul {
    display: none;
    list-style: none;
    position: absolute;
    inset: 60px 20px 20px 20px;
    padding: 10px 0;
    margin: 0;
    border-radius: 6px;
    background-color: var(--nav-mobile-background-color);
    overflow-y: auto;
    transition: 0.3s;
    z-index: 9998;
    box-shadow: 0px 0px 30px rgba(0, 0, 0, 0.1);
  }

  /* ===== CORRECTION ICI ===== */
  .navmenu a,
  .navmenu a:focus {
    color: var(--nav-dropdown-color);
    padding: 10px 20px;
    font-family: var(--nav-font);
    font-size: 17px;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: flex-start; /* ✅ AU LIEU DE space-between */
    gap: 12px; /* ✅ espace icône/texte */
    white-space: nowrap;
    transition: 0.3s;
  }

  .navmenu a i,
  .navmenu a:focus i {
    font-size: 12px;
    line-height: 0;
    margin-left: 0; /* ✅ correction */
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: 0.3s;
    background-color: color-mix(in srgb, var(--accent-color), transparent 90%);
    flex-shrink: 0;
  }

  /* ✅ Chevron dropdown repoussé à droite */
  .navmenu a .bi-chevron-down {
    margin-left: auto;
  }

  .navmenu a:hover,
  .navmenu .active,
  .navmenu .active:focus {
    color: var(--nav-dropdown-hover-color);
  }

  .navmenu .active i,
  .navmenu .active:focus i {
    background-color: var(--accent-color);
    color: var(--contrast-color);
  }

  .navmenu .dropdown ul {
    position: static;
    display: none;
    z-index: 99;
    padding: 10px 0;
    margin: 10px 20px;
    background-color: var(--nav-dropdown-background-color);
    border: 1px solid color-mix(in srgb, var(--default-color), transparent 90%);
    box-shadow: none;
    transition: all 0.5s ease-in-out;
  }

  .navmenu .dropdown ul ul {
    background-color: rgba(33, 37, 41, 0.1);
  }

  .navmenu .dropdown>.dropdown-active {
    display: block;
    background-color: rgba(33, 37, 41, 0.03);
  }

  .mobile-nav-active {
    overflow: hidden;
  }

  .mobile-nav-active .mobile-nav-toggle {
    color: #fff;
    position: absolute;
    font-size: 32px;
    top: 15px;
    right: 15px;
    margin-right: 0;
    z-index: 9999;
  }

  .mobile-nav-active .navmenu {
    position: fixed;
    overflow: hidden;
    inset: 0;
    background: rgba(33, 37, 41, 0.8);
    transition: 0.3s;
  }

  .mobile-nav-active .navmenu>ul {
    display: block;
  }
}


</style>

</div>  <!-- fin .container -->
  </div>      <!-- fin .branding -->
</header>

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

    <title>Contact | PFG ASSURE SERVICES SARL DRC</title>
    <meta name="description" content="Contact PFG ASSURE SERVICES for consulting, construction, logistics, HR and digital solutions.">
    <link rel="canonical" href="https://www.pfgassureservices.com/en/contact.php">
    <link rel="alternate" hreflang="fr" href="https://www.pfgassureservices.com/contact.php">
    <link rel="alternate" hreflang="en" href="https://www.pfgassureservices.com/en/contact.php">
    <link rel="alternate" hreflang="x-default" href="https://www.pfgassureservices.com/contact.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <meta property="og:locale:alternate" content="fr_CD">
    <meta property="og:title" content="Contact | PFG ASSURE SERVICES SARL DRC">
    <meta property="og:description" content="Contact PFG ASSURE SERVICES for consulting, construction, logistics, HR and digital solutions.">
    <meta property="og:url" content="https://www.pfgassureservices.com/en/contact.php">
    <meta property="og:image" content="https://www.pfgassureservices.com/assets/img/construction/debut.JPG">
    <meta name="keywords" content="contact, consulting, logistics, IT, construction, services">

    <!-- Favicons -->
    <link href="../assets/img/mon_ico.ico" rel="icon">
    <link href="../assets/img/LOGO-PNG-2.png" rel="LOGO-ASSURE-SERVICES">

    <!-- Vendor CSS -->
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/custom.css" rel="stylesheet">
    <link href="../assets/vendor/aos/aos.css" rel="stylesheet">

    <!-- Main CSS -->
    <link href="../assets/css/main.css" rel="stylesheet">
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
                    <li><a href="index.php">Home</a></li>
                    <li class="current">Contact</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="container">
            <div class="contact-wrapper">

                <!-- Left Panel -->
                <div class="contact-info-panel">

                    <div class="contact-info-header">
                        <h3>PFG ASSURE SERVICES SARL</h3>
                        <p>
                            A multi-service company based in Kolwezi, specializing in consulting,
                            construction, logistics, human resources, trade, and digital solutions.
                        </p>
                    </div>

                    <div class="contact-info-cards">

                        <div class="info-card">
                            <div class="icon-container">
                                <i class="bi bi-pin-map-fill"></i>
                            </div>
                            <div class="card-content">
                                <h4>Our Location</h4>
                                <p>
                                    02 Fridolin Mutunda Avenue<br>
                                    Joli Site District<br>
                                    Manika Municipality<br>
                                    Kolwezi – DRC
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
                                <h4>Phone</h4>
                                <p>+243 821 222 509</p>
                            </div>
                        </div>

                        <div class="info-card">
                            <div class="icon-container">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div class="card-content">
                                <h4>Opening Hours</h4>
                                <p>Monday - Saturday: 08:00 AM - 06:00 PM</p>
                            </div>
                        </div>

                    </div>

                    <div class="social-links-panel">
                        <h5>Follow Us</h5>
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
                            src="https://www.google.com/maps?q=Kolwezi,DRC&output=embed"
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen 
                            loading="lazy">
                        </iframe>
                    </div>

                    <div class="form-container">
                        <h3>Send Us a Message</h3>
                        <p>
                            Contact PFG ASSURE SERVICES for any inquiries,
                            quote requests, or professional collaborations.
                        </p>

                        <form action="../forms/contact.php" method="post" class="php-email-form">
                            <input type="hidden" name="csrf_token" value="<?php echo pfg_form_escape($formCsrfToken); ?>">
                            <div class="pfg-honeypot" aria-hidden="true">
                                <label for="en-contact-company-website">Do not fill in this field</label>
                                <input type="text" id="en-contact-company-website" name="company_website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="nameInput" name="name" placeholder="Full Name" maxlength="120" required>
                                <label for="nameInput">Full Name</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="emailInput" name="email" placeholder="Email Address" maxlength="254" required>
                                <label for="emailInput">Email Address</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="subjectInput" name="subject" placeholder="Subject" maxlength="150" required>
                                <label for="subjectInput">Subject</label>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="messageInput" name="message" placeholder="Your Message" style="height: 150px" maxlength="5000" required></textarea>
                                <label for="messageInput">Your Message</label>
                            </div>

                            <div class="cf-turnstile" data-sitekey="<?php echo pfg_form_escape($turnstileSiteKey); ?>"></div>

                            <div class="my-3">
                                <div class="loading">Sending...</div>
                                <div class="error-message"></div>
                                <div class="sent-message">Your message has been sent successfully.</div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn-submit">
                                    Send My Message <i class="bi bi-send-fill ms-2"></i>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

<!-- JS -->
<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<script src="../assets/vendor/php-email-form/validate.js"></script>
<script src="../assets/vendor/aos/aos.js"></script>
<script src="../assets/js/main.js"></script>

</body>
</html>

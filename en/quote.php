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

    <title>Request a Quote - PFG ASSURE SERVICES</title>
    <meta name="description" content="Request a professional quote for IT, HR, construction, logistics and consulting services.">
    <link rel="canonical" href="https://www.pfgassureservices.com/en/quote.php">
    <link rel="alternate" hreflang="fr" href="https://www.pfgassureservices.com/quote.php">
    <link rel="alternate" hreflang="en" href="https://www.pfgassureservices.com/en/quote.php">
    <link rel="alternate" hreflang="x-default" href="https://www.pfgassureservices.com/quote.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <meta property="og:locale:alternate" content="fr_CD">
    <meta property="og:title" content="Request a Quote - PFG ASSURE SERVICES">
    <meta property="og:description" content="Request a professional quote for IT, HR, construction, logistics and consulting services.">
    <meta property="og:url" content="https://www.pfgassureservices.com/en/quote.php">
    <meta property="og:image" content="https://www.pfgassureservices.com/assets/img/construction/debut.JPG">
    <meta name="keywords" content="quote, request, services, IT, HR, construction, logistics">

    <!-- Favicons -->
    <link href="../assets/img/mon_ico.ico" rel="icon">
    <link href="../assets/img/LOGO-PNG-2.png" rel="LOGO-ASSURE-SERVICES">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900&display=swap" rel="stylesheet">

    <!-- Vendor CSS -->
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/custom.css" rel="stylesheet">
    <link href="../assets/vendor/aos/aos.css" rel="stylesheet">

    <!-- Main CSS -->
    <link href="../assets/css/main.css" rel="stylesheet">
</head>

<body class="quote-page">

    <?php include 'includes/header.php'; ?>

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Request a Quote</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Request a Quote</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->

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

                                            <h3>Ready to bring your project to life?</h3>

                                            <p>
                                                PFG ASSURE SERVICES SARL supports you in your projects
                                                in IT, human resources, construction, logistics,
                                                and strategic consulting with a professional approach
                                                and solutions tailored to your needs.
                                            </p>

                                            <div class="contact-items">

                                                <div class="contact-item">
                                                    <div class="contact-icon">
                                                        <i class="bi bi-telephone"></i>
                                                    </div>

                                                    <div class="contact-details">
                                                        <h4>Call us directly</h4>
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
                                                    <h4>Response Time</h4>
                                                    <p>Within 24 hours</p>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="trust-badges">
                                            <div class="trust-badge">
                                                <i class="bi bi-shield-check"></i>
                                                <span>Registered company in DRC</span>
                                            </div>
                                            <div class="trust-badge">
                                                <i class="bi bi-briefcase"></i>
                                                <span>Multi-service expertise</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Right Form -->
                            <div class="col-lg-6">
                                <div class="quote-form-wrapper">

                                    <form action="../forms/quote.php" method="post" class="php-email-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo pfg_form_escape($formCsrfToken); ?>">
                                        <div class="pfg-honeypot" aria-hidden="true">
                                            <label for="en-quote-company-website">Do not fill in this field</label>
                                            <input type="text" id="en-quote-company-website" name="company_website" tabindex="-1" autocomplete="off">
                                        </div>

                                        <div class="form-header">
                                            <h4>Request Your Free Quote</h4>
                                            <p>Fill out the form below and we will get back to you shortly.</p>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" name="name" class="form-control" placeholder="Your Name" maxlength="120" required>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="email" name="email" class="form-control" placeholder="Your Email" maxlength="254" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="tel" name="phone" class="form-control" placeholder="Your Phone Number" maxlength="50" required>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <select name="type" class="form-control" required>
                                                        <option value="">Select service type</option>
                                                        <option value="it">IT & Digital</option>
                                                        <option value="rh">Human Resources</option>
                                                        <option value="btp">Construction & Technical Works</option>
                                                        <option value="logistique">Logistics & Transport</option>
                                                        <option value="conseil">Consulting & Management</option>
                                                        <option value="autre">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <select name="timeline" class="form-control" required>
                                                        <option value="">Desired timeline</option>
                                                        <option value="urgent">Urgent</option>
                                                        <option value="1-3months">1 to 3 months</option>
                                                        <option value="3-6months">3 to 6 months</option>
                                                        <option value="6-12months">6 to 12 months</option>
                                                        <option value="planning">Planning phase</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" name="budget" class="form-control" placeholder="Estimated budget (optional)" maxlength="100">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <textarea 
                                                class="form-control" 
                                                name="message" 
                                                rows="5" 
                                                placeholder="Project details - Describe your needs and specific requirements..." 
                                                maxlength="5000"
                                                required>
                                            </textarea>
                                        </div>

                                        <div class="cf-turnstile" data-sitekey="<?php echo pfg_form_escape($turnstileSiteKey); ?>"></div>

                                        <div class="loading">Sending...</div>
                                        <div class="error-message"></div>

                                        <div class="sent-message">
                                            Your quote request has been sent successfully. 
                                            We will contact you within 24 hours.
                                        </div>

                                        <div class="text-center">
                                            <button type="submit">Get a Free Quote</button>
                                        </div>

                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!-- End Quote Section -->

    </main>

    <?php include 'includes/footer.php'; ?>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS -->
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <script src="../assets/vendor/php-email-form/validate.js"></script>
    <script src="../assets/vendor/aos/aos.js"></script>

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

</body>
</html>

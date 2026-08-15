<?php

ini_set('display_errors', '0');

require_once __DIR__ . '/../includes/form-security.php';

pfg_form_require_post();
pfg_form_require_empty_honeypot();
pfg_form_require_valid_csrf();

if (!pfg_form_rate_limit('quote', 5, 600)) {
    pfg_form_abort(429);
}

$name = '';
$email = '';
$phone = '';
$type = '';
$timeline = '';
$budget = '';
$message = '';

$allowedTypes = array('it', 'rh', 'btp', 'logistique', 'conseil', 'autre');
$allowedTimelines = array(
    'urgent',
    '1-3mois',
    '3-6mois',
    '6-12mois',
    'planification',
    '1-3months',
    '3-6months',
    '6-12months',
    'planning'
);

if (!pfg_form_post_string('name', 120, true, $name)
    || !pfg_form_post_string('email', 254, true, $email)
    || !pfg_form_post_string('phone', 50, true, $phone)
    || !pfg_form_post_string('type', 50, true, $type)
    || !pfg_form_post_string('timeline', 50, true, $timeline)
    || !pfg_form_post_string('budget', 100, false, $budget)
    || !pfg_form_post_string('message', 5000, true, $message)
    || !pfg_form_valid_email($email)
    || !pfg_form_header_safe($name)
    || preg_match('/^[0-9+().[:space:]-]{6,50}$/', $phone) !== 1
    || !in_array($type, $allowedTypes, true)
    || !in_array($timeline, $allowedTimelines, true)) {
    pfg_form_abort(422);
}

pfg_form_require_valid_turnstile();

require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mailConfigPath = __DIR__ . '/../config/mail.local.php';

if (!is_file($mailConfigPath) || !is_readable($mailConfigPath)) {
    http_response_code(500);
    echo 'Erreur : service de messagerie temporairement indisponible.';
    exit;
}

$mailConfig = require $mailConfigPath;

if (!is_array($mailConfig)) {
    http_response_code(500);
    echo 'Erreur : service de messagerie temporairement indisponible.';
    exit;
}

$mail = new PHPMailer(true);

try {

    /* ===============================
       2. CONFIGURATION SMTP
    =============================== */

    $mail->CharSet  = 'UTF-8';
    $mail->Encoding = 'base64';

    $mail->isSMTP();
    $mail->Host       = $mailConfig['host'];
    $mail->SMTPAuth   = $mailConfig['smtp_auth'];
    $mail->Username   = $mailConfig['username'];
    $mail->Password   = $mailConfig['password'];
    $mail->SMTPSecure = $mailConfig['encryption'];
    $mail->Port       = $mailConfig['port'];

    /* ===============================
       3. ADRESSES
    =============================== */

    $mail->setFrom($mailConfig['from_address'], $mailConfig['from_name']);
    $mail->addAddress($mailConfig['from_address']);
    $mail->addReplyTo($email, $name);

    /* ===============================
       4. CONTENU
    =============================== */

    $mail->isHTML(true);
    $mail->Subject = 'Nouvelle demande de devis - PFG ASSURE SERVICES';

    $mail->Body = '
    <div style="font-family:Arial,sans-serif;padding:20px">
        <div style="text-align:center;margin-bottom:20px">
            <img src="cid:logo_pfg" style="max-width:180px">
        </div>

        <h2 style="color:#1e3a8a">Nouvelle demande de devis</h2>

        <p><strong>Nom :</strong> '.htmlspecialchars($name, ENT_QUOTES, "UTF-8").'</p>
        <p><strong>Email :</strong> '.htmlspecialchars($email, ENT_QUOTES, "UTF-8").'</p>
        <p><strong>Téléphone :</strong> '.htmlspecialchars($phone, ENT_QUOTES, "UTF-8").'</p>
        <p><strong>Service :</strong> '.htmlspecialchars($type, ENT_QUOTES, "UTF-8").'</p>
        <p><strong>Délai :</strong> '.htmlspecialchars($timeline, ENT_QUOTES, "UTF-8").'</p>
        <p><strong>Budget :</strong> '.($budget ? htmlspecialchars($budget, ENT_QUOTES, "UTF-8") : 'Non précisé').'</p>

        <p><strong>Détails :</strong><br>'.nl2br(htmlspecialchars($message, ENT_QUOTES, "UTF-8")).'</p>
    </div>';

    /* ===============================
       5. LOGO
    =============================== */

    $mail->addEmbeddedImage(
        __DIR__ . '/../assets/img/pfg.jpg',
        'logo_pfg'
    );

    /* ===============================
       6. ENVOI
    =============================== */

    $mail->send();
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: no-store');
    echo 'OK';

} catch (Exception $e) {
    error_log('PFG quote mail error: ' . $e->getMessage() . ' | ' . $mail->ErrorInfo);
    pfg_form_abort(500);
}

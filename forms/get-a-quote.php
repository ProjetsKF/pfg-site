<?php

ini_set('display_errors', '0');

require_once __DIR__ . '/../includes/form-security.php';

pfg_form_require_post();
pfg_form_require_empty_honeypot();
pfg_form_require_valid_csrf();

if (!pfg_form_rate_limit('get-a-quote', 5, 600)) {
    pfg_form_abort(429);
}

$name = '';
$email = '';
$phone = '';
$type = '';
$message = '';

$allowedTypes = array(
    'it',
    'application-mobile',
    'rh',
    'btp',
    'logistique',
    'conseil',
    'marketing',
    'branding',
    'seo',
    'coaching-universitaire',
    'autre'
);

if (!pfg_form_post_string('name', 120, true, $name)
    || !pfg_form_post_string('email', 254, true, $email)
    || !pfg_form_post_string('phone', 50, true, $phone)
    || !pfg_form_post_string('type', 50, true, $type)
    || !pfg_form_post_string('message', 5000, true, $message)
    || !pfg_form_valid_email($email)
    || !pfg_form_header_safe($name)
    || preg_match('/^[0-9+().[:space:]-]{6,50}$/', $phone) !== 1
    || !in_array($type, $allowedTypes, true)) {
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

$mail->CharSet = 'UTF-8';
$mail->Encoding = 'base64';

try {

    $safeName = pfg_form_escape($name);
    $safeEmail = pfg_form_escape($email);
    $safePhone = pfg_form_escape($phone);
    $safeType = pfg_form_escape($type);
    $safeMessage = nl2br(pfg_form_escape($message));

    // SMTP CONFIGURATION (Hostinger / cPanel)
    $mail->isSMTP();
    $mail->Host       = $mailConfig['host'];
    $mail->SMTPAuth   = $mailConfig['smtp_auth'];
    $mail->Username   = $mailConfig['username'];
    $mail->Password   = $mailConfig['password'];
    $mail->SMTPSecure = $mailConfig['encryption']; // SSL
    $mail->Port       = $mailConfig['port'];

    // Expéditeur
    $mail->setFrom($mailConfig['from_address'], $mailConfig['from_name']);

    // Destinataire
    $mail->addAddress($mailConfig['from_address']);

    // Pour pouvoir répondre directement au client
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'Nouvelle demande de devis - PFG ASSURE SERVICES';

    $mail->Body = '
<div style="font-family: Arial, sans-serif; padding:20px;">
    <div style="text-align:center; margin-bottom:20px;">
        <img src="cid:logo_pfg" style="max-width:180px;">
    </div>

    <h2 style="color:#1e3a8a;">Nouvelle demande de devis</h2>

    <p><strong>Nom :</strong> '.$safeName.'</p>
    <p><strong>Email :</strong> '.$safeEmail.'</p>
    <p><strong>Téléphone :</strong> '.$safePhone.'</p>
    <p><strong>Service :</strong> '.$safeType.'</p>
    <p><strong>Détails :</strong><br>'.$safeMessage.'</p>
</div>
';

$mail->addEmbeddedImage(__DIR__ . '/../assets/img/pfg.jpg', 'logo_pfg');

    $mail->send();
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: no-store');
    echo 'OK';

} catch (Exception $e) {
    error_log('PFG home quote mail error: ' . $e->getMessage() . ' | ' . $mail->ErrorInfo);
    pfg_form_abort(500);
}

<?php

ini_set('display_errors', '0');

require_once __DIR__ . '/../includes/form-security.php';

pfg_form_require_post();
pfg_form_require_empty_honeypot();
pfg_form_require_valid_csrf();

if (!pfg_form_rate_limit('contact', 5, 600)) {
    pfg_form_abort(429);
}

$name = '';
$email = '';
$subject = '';
$message = '';

if (!pfg_form_post_string('name', 120, true, $name)
    || !pfg_form_post_string('email', 254, true, $email)
    || !pfg_form_post_string('subject', 150, true, $subject)
    || !pfg_form_post_string('message', 5000, true, $message)
    || !pfg_form_valid_email($email)
    || !pfg_form_header_safe($name)
    || !pfg_form_header_safe($subject)) {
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
    $safeSubject = pfg_form_escape($subject);
    $safeMessage = nl2br(pfg_form_escape($message));

    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    // CONFIGURATION SMTP (celle que tu utilises déjà)
    $mail->isSMTP();
    $mail->Host       = $mailConfig['host'];
    $mail->SMTPAuth   = $mailConfig['smtp_auth'];
    $mail->Username   = $mailConfig['username'];
    $mail->Password   = $mailConfig['password'];
    $mail->SMTPSecure = $mailConfig['encryption'];
    $mail->Port       = $mailConfig['port'];

    $mail->setFrom($mailConfig['from_address'], $mailConfig['from_name']);
    $mail->addAddress($mailConfig['from_address']);
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = "Nouveau message de contact : $subject";

    $mail->Body = "
<div style='font-family:Arial,sans-serif;background:#f4f6f9;padding:30px;'>
    
    <div style='max-width:600px;margin:auto;background:white;padding:25px;border-radius:8px;'>
        
        <div style='text-align:center;margin-bottom:20px;'>
            <img src='cid:logo_pfg' style='max-width:180px;'>
        </div>

        <h2 style='color:#1e3a8a;text-align:center;margin-bottom:20px;'>
            Nouveau message de contact
        </h2>

        <p><strong>Nom :</strong> $safeName</p>
        <p><strong>Email :</strong> $safeEmail</p>
        <p><strong>Sujet :</strong> $safeSubject</p>
        <p><strong>Message :</strong><br>$safeMessage</p>

        <hr style='margin:25px 0;'>

        <p style='font-size:13px;color:#666;text-align:center;'>
            © " . date('Y') . " PFG ASSURE SERVICES SARL<br>
            Kolwezi – République Démocratique du Congo
        </p>

    </div>

</div>
";

$mail->addEmbeddedImage(
    __DIR__ . '/../assets/img/pfg.jpg', // chemin réel
    'logo_pfg',                                // CID (identifiant)
    'pfg.JPG'                                  // nom interne
);

    $mail->send();
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: no-store');
    echo 'OK';

} catch (Exception $e) {
    error_log('PFG contact mail error: ' . $e->getMessage() . ' | ' . $mail->ErrorInfo);
    pfg_form_abort(500);
}

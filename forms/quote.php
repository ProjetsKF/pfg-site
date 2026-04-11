<?php

require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {

    /* ===============================
       1. RÉCUPÉRATION + VALIDATION
    =============================== */

    $name     = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email    = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) : false;
    $phone    = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $type     = isset($_POST['type']) ? trim($_POST['type']) : '';
    $timeline = isset($_POST['timeline']) ? trim($_POST['timeline']) : '';
    $budget   = isset($_POST['budget']) ? trim($_POST['budget']) : '';
    $message  = isset($_POST['message']) ? trim($_POST['message']) : '';

    if (!$name || !$email || !$phone || !$type || !$timeline || !$message) {
        throw new Exception('Formulaire incomplet ou invalide.');
    }

    /* ===============================
       2. CONFIGURATION SMTP
    =============================== */

    $mail->CharSet  = 'UTF-8';
    $mail->Encoding = 'base64';

    $mail->isSMTP();
    $mail->Host       = 'mail.pfgassureservices.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'contact@pfgassureservices.com';
    $mail->Password   = '0994699173PfgAssure';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    /* ===============================
       3. ADRESSES
    =============================== */

    $mail->setFrom('contact@pfgassureservices.com', 'PFG ASSURE SERVICES');
    $mail->addAddress('contact@pfgassureservices.com');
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
    echo 'OK';

} catch (Exception $e) {
    echo 'Erreur : ' . $mail->ErrorInfo;
}
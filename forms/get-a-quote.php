<?php

require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);


$mail->CharSet = 'UTF-8';
$mail->Encoding = 'base64';

$mail->isSMTP();
$mail->Host       = 'mail.pfgassureservices.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'contact@pfgassureservices.com';
$mail->Password   = 'TON_MOT_DE_PASSE';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mail->Port       = 465;

try {

    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $phone   = htmlspecialchars($_POST['phone']);
    $type    = htmlspecialchars($_POST['type']);
    $message = htmlspecialchars($_POST['message']);

    // SMTP CONFIGURATION (Hostinger / cPanel)
    $mail->isSMTP();
    $mail->Host       = 'mail.pfgassureservices.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'contact@pfgassureservices.com';
    $mail->Password   = '0994699173PfgAssure';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL
    $mail->Port       = 465;

    // Expéditeur
    $mail->setFrom('contact@pfgassureservices.com', 'PFG ASSURE SERVICES');

    // Destinataire
    $mail->addAddress('contact@pfgassureservices.com');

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

    <p><strong>Nom :</strong> '.$name.'</p>
    <p><strong>Email :</strong> '.$email.'</p>
    <p><strong>Téléphone :</strong> '.$phone.'</p>
    <p><strong>Service :</strong> '.$type.'</p>
    <p><strong>Détails :</strong><br>'.$message.'</p>
</div>
';

$mail->addEmbeddedImage(__DIR__ . '/../assets/img/pfg.jpg', 'logo_pfg');

    $mail->send();
    echo 'OK';

} catch (Exception $e) {
    echo "Erreur : {$mail->ErrorInfo}";
}
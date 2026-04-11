<?php

require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

$mail->CharSet = 'UTF-8';
$mail->Encoding = 'base64';

try {

    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    // CONFIGURATION SMTP (celle que tu utilises déjà)
    $mail->isSMTP();
    $mail->Host       = 'mail.pfgassureservices.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'contact@pfgassureservices.com';
    $mail->Password   = '0994699173PfgAssure';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom('contact@pfgassureservices.com', 'PFG ASSURE SERVICES');
    $mail->addAddress('contact@pfgassureservices.com');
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

        <p><strong>Nom :</strong> $name</p>
        <p><strong>Email :</strong> $email</p>
        <p><strong>Sujet :</strong> $subject</p>
        <p><strong>Message :</strong><br>$message</p>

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
    echo "OK";

} catch (Exception $e) {
    echo "Erreur : {$mail->ErrorInfo}";
}
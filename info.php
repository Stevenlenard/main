<?php
use PHPMailer\PHPMailer\PHPMailer;
require __DIR__ . '/vendor/autoload.php';

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'smartrashbin.system@gmail.com';
    $mail->Password = 'svqjvkmdkdedjbia'; // dito mo ilagay ang app password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('no-reply@smarttrashbin.com', 'Smart Trashbin');
    $mail->addAddress('YOUR_EMAIL@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = 'Test Email';
    $mail->Body    = '<h1>Testing PHPMailer</h1>';

    $mail->send();
    echo "Email sent successfully";
} catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
}

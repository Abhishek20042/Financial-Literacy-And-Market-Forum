<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'C:\xampp\htdocs\product_showcase\phpmailer\src\Exception.php';
require 'C:\xampp\htdocs\product_showcase\phpmailer\src\PHPMailer.php';
require 'C:\xampp\htdocs\product_showcase\phpmailer\src\SMTP.php';

$mail = new PHPMailer(true);

$email = 'abhishekp27n@gmail.com';
$password = 'kzmf wzxo ghsc foqp';

try {
    // Configure SMTP settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $email;
    $mail->Password = $password;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipient information
    $mail->setFrom($email, '2172tcsc@gmail.com');
    $mail->addAddress('2172tcsc@gmail.com', 'abhishek');
    $mail->addReplyTo($email, 'abhishek');

    //Attachments
    //Add attachments
    //$mail->addAttachment('Chrysanthemum.jpg', 'Chrysanthemum.jpg');

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Test Email from Localhost';
    $mail->Body = 'This is a test email sent from localhost using PHPMailer and Gmail SMTP.';

    $mail->send();
    echo 'Email sent successfully';
} catch (Exception $e) {
    echo 'Failed to send email: ', $mail->ErrorInfo;
}

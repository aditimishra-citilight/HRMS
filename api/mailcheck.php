<?php
// Include PHPMailer autoloader
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

try {
    // Set mailer to use SMTP
    $mail->isSMTP();

    // Specify SMTP server
    $mail->Host = 'mail.smtp2go.com'; // Change it to your SMTP server

    // Enable SMTP authentication
    $mail->SMTPAuth = true;

    // SMTP username
    $mail->Username = 'hr@citilight.co';

    // SMTP password
    $mail->Password = 'w0Lbtdd3wXwZJg9y';

    // SMTP port (usually 587)
    $mail->Port = 2525;

    // Set email charset
    $mail->CharSet = 'UTF-8';

    // Enable TLS encryption
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

    // Set sender and recipient
    $mail->setFrom('hr@citilight.co', 'HR');
    $mail->addAddress('nitesh.vyas@citilight.co', 'Nitesh Vyas');

    // Set email subject and body
    $mail->Subject = 'Test Email';
    $mail->Body = 'This is a test email sent via SMTP using PHPMailer.';

    // Send the email
    $mail->send();
    
    echo 'Email sent successfully!';
} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
?>

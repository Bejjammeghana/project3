<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader (if you installed PHPMailer via Composer)
require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();                                          
    $mail->Host       = 'smtp.gmail.com';                     
    $mail->SMTPAuth   = true;                                 
    $mail->Username   = 'bejjammeghana05@gmail.com'; // your Gmail
    $mail->Password   = 'aykz efxg oxwz ibvb'; // 16-digit app password
    $mail->SMTPSecure = 'tls';                                
    $mail->Port       = 587;                                  

    // Recipients
    $mail->setFrom('bejjammeghana05@gmail.com', 'Your Name or Company');
    $mail->addAddress('shannuchn@example.com', 'Customer');   // receiver's email

    // Content
    $mail->isHTML(true);                                      
    $mail->Subject = 'Payment Confirmation';
    $mail->Body    = 'Thank you for your payment! Your transaction was successful.';
    $mail->AltBody = 'Thank you for your payment!';

    $mail->send();
    echo 'Confirmation email sent successfully.';
} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
?>
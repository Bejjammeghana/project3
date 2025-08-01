<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Collect POST data safely
$name   = htmlspecialchars($_POST['name'] ?? 'User');
$email  = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$amount = htmlspecialchars($_POST['amount'] ?? '0');

$mailStatus = "";

try {
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email address: $email");
    }

    // Initialize PHPMailer
    $mail = new PHPMailer(true);

    // SMTP configuration
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'bejjammeghana05@gmail.com';         // Your Gmail address
    $mail->Password   = 'imansvdgquzeogpu';                  // Gmail App Password (no spaces)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;      // Use STARTTLS for port 587
    $mail->Port       = 584;

    // Sender & recipient
    $mail->setFrom('shannuchn@gmail.com', 'AI 2025');
    $mail->addAddress($email, $name);

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Payment Confirmation - AI 2025';
    $mail->Body    = "
        <p>Hi <strong>$name</strong>,</p>
        <p>Thank you for registering for <strong>AI 2025</strong>!</p>
        <p>Your payment of ₹<strong>$amount</strong> has been successfully received.</p>
        <p>We look forward to your participation.</p>
        <br>
        <p>Best regards,<br>AI 2025 Team</p>
    ";

    $mail->send();
    $mailStatus = "✅ A confirmation email has been sent to <strong>$email</strong>.";
} catch (Exception $e) {
    $mailStatus = "❌ Email could not be sent.<br>Error: <strong>{$mail->ErrorInfo}</strong>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #e8f5e9;
            padding: 50px;
        }
        h1 {
            color: green;
        }
        p {
            font-size: 16px;
        }
    </style>
</head>
<body>
    <h1>Payment Successful!</h1>
    <p><?= $mailStatus; ?></p>
</body>
</html>

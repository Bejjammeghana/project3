<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $amount = $_POST['amount'];

    // Send confirmation email
    $to = $email;
    $subject = "Payment Confirmation - ₹$amount";
    $message = "Dear $fullname,\n\nYour payment of ₹$amount has been initiated.\n\nThank you!";
    $headers = "From: yoursite@example.com";

    if (mail($to, $subject, $message, $headers)) {
        // If mail sent, redirect to success
        header("Location: success.php");
    } else {
        // If mail fails, redirect to cancel
        header("Location: cancel.php");
    }
    exit();
} else {
    header("Location: pay.html");
    exit();
}
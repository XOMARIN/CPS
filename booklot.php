<?php
session_start();
include("config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer
require __DIR__ . '/phpmailer/src/Exception.php';
require __DIR__ . '/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['car']) && isset($_POST['lot'])) {
    $car = $_POST['car'];
    $lot = $_POST['lot'];
    $uid = $_SESSION['log']['useruid'];
    $email = $_SESSION['log']['email'];

    // Generate OTPs
    $otp1 = mt_rand(100000, 999999);
    $otp2 = mt_rand(100000, 999999);

    // Insert booking
    $stmt = $conn->prepare("INSERT INTO logtable (useruid, lotname, carno, otp1, otp2) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sssss", $uid, $lot, $car, $otp1, $otp2);

    if ($stmt->execute()) {
        // Update lot status
        $conn->query("UPDATE lot SET status='Ongoing Booking' WHERE lotname='$lot'");

        // Send OTP email using PHPMailer
        $mail = new PHPMailer(true);
        try {
            // Load environment variables for SMTP
            require_once __DIR__ . '/env.php';

            $mail->isSMTP();
            $mail->Host = env('SMTP_HOST', 'smtp.gmail.com');
            $mail->SMTPAuth = true;
            $mail->Username = env('SMTP_USERNAME');
            $mail->Password = env('SMTP_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = env('SMTP_PORT', 587);

            $mail->setFrom(env('SMTP_FROM_EMAIL'), env('SMTP_FROM_NAME', 'Car Parking System'));
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Car Parking System - OTPs for Parking';
            $mail->Body = "
                <h3>Car Parking Booking Confirmed</h3>
                <p>Dear User,</p>
                <p>Your car has been successfully booked for <b>Parking Lot - $lot</b>.</p>
                <p><b>OTP1</b> (Enter while parking): <b>$otp1</b></p>
                <p><b>OTP2</b> (Enter while leaving): <b>$otp2</b></p>
                <p>Thank you for choosing our Car Parking System.</p>
            ";

            $mail->send();
            header("Location: verify.php");
            exit;
        }
        catch (Exception $e) {
            echo "<script>alert('Booking saved but mail could not be sent. Error: {$mail->ErrorInfo}');</script>";
        }
    }
    else {
        echo "<script>alert('Database Error: " . $stmt->error . "');</script>";
    }
}
else {
    // Redirect back to book.php if accessed directly without POST data
    header("Location: book.php");
    exit;
}
?>
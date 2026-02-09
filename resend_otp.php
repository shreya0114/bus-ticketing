<?php
session_start();
require __DIR__.'/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

if(!isset($_SESSION['reset_email'])){
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];
$otp = rand(100000,999999);
$_SESSION['reset_otp'] = $otp;
$_SESSION['otp_expiry'] = time() + 300;

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'sandbox.smtp.mailtrap.io';
$mail->SMTPAuth = true;
$mail->Username = 'caaf75ceb8e876';
$mail->Password = 'b032c27f03fbc2';
$mail->Port = 587;
$mail->setFrom('no-reply@bus.com','Bus Ticket System');
$mail->addAddress($email);
$mail->isHTML(true);
$mail->Subject = "Resent OTP";
$mail->Body = "<p>Your new OTP is: <b>$otp</b></p>";

$mail->send();
header("Location: verify_otp.php?resent=1");

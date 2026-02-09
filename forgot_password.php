<?php
session_start();
require_once "db_connect.php"; // your DB connection

use PHPMailer\PHPMailer\PHPMailer;
require __DIR__ . '/vendor/autoload.php';

if(isset($_POST['send_otp'])){
    $email = trim($_POST['email']);

    // 1️⃣ Check if email exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0){
        $error = "Email not registered!";
    } else {
        // 2️⃣ Generate OTP
        $otp = rand(100000, 999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_otp'] = $otp;
        $_SESSION['otp_expiry'] = time() + 300; // 5 minutes validity

        // 3️⃣ Send OTP using Mailtrap
        $mail = new PHPMailer(true);
        try{
            $mail->isSMTP();
            $mail->Host = 'sandbox.smtp.mailtrap.io';
            $mail->SMTPAuth = true;
            $mail->Username = 'caaf75ceb8e876';
            $mail->Password = 'b032c27f03fbc2';
            $mail->Port = 587;

            $mail->setFrom('no-reply@bus.com', 'Bus Ticket System');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "Your OTP for Password Reset";
            $mail->Body = "<p>Your OTP is: <b>$otp</b>.<br>Valid for 5 minutes.</p>";

            $mail->send();
            header("Location: verify_otp.php");
            exit();
        } catch(Exception $e){
            $error = "Mailer Error: {$mail->ErrorInfo}";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body>
<h2>Forgot Password</h2>
<form method="post">
    <input type="email" name="email" placeholder="Enter your registered email" required>
    <button type="submit" name="send_otp">Send OTP</button>
</form>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</body>
</html>

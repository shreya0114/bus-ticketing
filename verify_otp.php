<?php
session_start();
require_once "db_connect.php";

if(!isset($_SESSION['reset_email'])){
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];
$error = "";

if(isset($_POST['verify_otp'])){
    $enteredOtp = implode("", $_POST['otp']); // if using 6 input boxes

    if($enteredOtp == $_SESSION['reset_otp'] && time() < $_SESSION['otp_expiry']){
        header("Location: reset_password.php");
        exit();
    } else {
        $error = "Invalid or expired OTP.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
</head>
<body>
<h2>Verify OTP</h2>
<p>We sent an OTP to <?= htmlspecialchars($email) ?></p>
<form method="post">
    <?php for($i=0;$i<6;$i++): ?>
        <input type="text" name="otp[]" maxlength="1" required>
    <?php endfor; ?>
    <button type="submit" name="verify_otp">Verify</button>
</form>
<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
<a href="resend_otp.php">Resend OTP</a>
</body>
</html>

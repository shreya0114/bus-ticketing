<?php
session_start();
require_once "db_connect.php";

if(!isset($_SESSION['reset_email'])){
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];
$error = "";
$success = "";

if(isset($_POST['reset_password'])){
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if($password !== $confirm){
        $error = "Passwords do not match.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt->bind_param("ss", $hashed, $email);
        if($stmt->execute()){
            session_unset();
            session_destroy();
            $success = "Password reset successfully! <a href='login.php'>Login here</a>";
        } else {
            $error = "Error updating password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
<h2>Reset Password</h2>
<form method="post">
    <input type="password" name="password" placeholder="New Password" required>
    <input type="password" name="confirm" placeholder="Confirm Password" required>
    <button type="submit" name="reset_password">Reset Password</button>
</form>
<?php
if($error) echo "<p style='color:red;'>$error</p>";
if($success) echo "<p style='color:green;'>$success</p>";
?>
</body>
</html>

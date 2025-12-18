<?php
include '../session_setup.php';
include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$checkAdmin = "SELECT * FROM admins";
$result = mysqli_query($conn, $checkAdmin);

if (mysqli_num_rows($result) == 0) {
    // FIRST ADMIN → INSERT INTO DATABASE
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $insert = "INSERT INTO admins (email, password) VALUES ('$email', '$hashedPassword')";

    if (mysqli_query($conn, $insert)) {
        $_SESSION['admin_id'] = mysqli_insert_id($conn);
        $_SESSION['admin_email'] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        die("Error creating admin");
    }

} else {
    // ADMIN EXISTS → ONLY THAT EMAIL CAN LOGIN
    $admin = mysqli_fetch_assoc($result);

    if ($email === $admin['email'] && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        header("Location: dashboard.php");
        exit();
    } else {
        die("Invalid credentials. Only the registered admin can login.");
    }
}

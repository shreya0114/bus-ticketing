<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "bus_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fullname = trim($_POST['fullname']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

$errors = [];

if (empty($fullname)) $errors[] = "Full name is required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
if (!preg_match('/^[0-9]{10,15}$/', $phone)) $errors[] = "Phone number must be 10-15 digits.";
if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
if ($password !== $confirm_password) $errors[] = "Passwords do not match.";

if (!empty($errors)) {
    $msg = implode("\\n", $errors);
    echo "<script>alert('$msg'); window.location.href='register.html';</script>";
    exit();
}

$check = $conn->prepare("SELECT email FROM users WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "<script>alert('Email already exists! Try login.'); window.location.href='login.html';</script>";
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $fullname, $email, $phone, $hashedPassword);

if ($stmt->execute()) {
    echo "<script>alert('Registration successful! Please login.'); window.location.href='login.html';</script>";
} else {
    echo "<script>alert('Error: " . $stmt->error . "'); window.location.href='register.html';</script>";
}

$stmt->close();
$check->close();
$conn->close();
?>

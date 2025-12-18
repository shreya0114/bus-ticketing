<?php
include 'db.php';

$email = "admin2@gmail.com";
$password = "admin123";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$check = "SELECT * FROM admins WHERE email = '$email'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    echo "Admin '$email' already exists.<br>";
} else {
    $sql = "INSERT INTO admins (email, password) VALUES ('$email', '$hashed_password')";
    if (mysqli_query($conn, $sql)) {
        echo "<h3>Admin Added Successfully</h3>";
        echo "Email: <b>$email</b><br>";
        echo "Password: <b>$password</b><br>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>

<?php
$conn = new mysqli("localhost", "root", "", "bus_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER TABLE users ADD COLUMN phone VARCHAR(20)";

if ($conn->query($sql) === TRUE) {
    echo "Phone column added to users table successfully<br>";
} else {
    echo "Error adding phone column: " . $conn->error . "<br>";
}
?>

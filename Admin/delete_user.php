<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'] ?? '';
if (!$id) {
    header("Location: manage_users.php");
    exit();
}

$del_bookings = $conn->prepare("DELETE FROM bookings WHERE user_id = ?");
$del_bookings->bind_param("i", $id);
$del_bookings->execute();

// Then DELETE user
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: manage_users.php");
} else {
    echo "Error deleting user: " . $conn->error;
}
?>

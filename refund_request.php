<?php
include 'session_setup.php';
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first'); window.location.href='login.html';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_id = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
$reason = trim($_POST['reason'] ?? '');

if ($booking_id <= 0) {
    echo "<script>alert('Invalid booking.'); window.location.href='dashboard.php';</script>";
    exit();
}

// Verify booking ownership and status
$stmt = $conn->prepare("SELECT id, user_id, status, journey_date FROM bookings WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking || (int)$booking['user_id'] !== (int)$user_id) {
    echo "<script>alert('Unauthorized request.'); window.location.href='dashboard.php';</script>";
    exit();
}

$today = date('Y-m-d');
if ($booking['status'] !== 'Confirmed' || $booking['journey_date'] <= $today) {
    echo "<script>alert('Refunds are only available for confirmed future journeys.'); window.location.href='dashboard.php';</script>";
    exit();
}

// Check existing refund
$check = $conn->prepare("SELECT id FROM refunds WHERE booking_id = ? LIMIT 1");
$check->bind_param("i", $booking_id);
$check->execute();
$exists = $check->get_result()->fetch_assoc();
if ($exists) {
    echo "<script>alert('A refund request already exists for this booking.'); window.location.href='dashboard.php';</script>";
    exit();
}

// Create refund request
$ins = $conn->prepare("INSERT INTO refunds (booking_id, user_id, reason, status) VALUES (?, ?, ?, 'Pending')");
$ins->bind_param("iis", $booking_id, $user_id, $reason);

if ($ins->execute()) {
    $upd = $conn->prepare("UPDATE bookings SET status = 'Refund Requested' WHERE id = ?");
    $upd->bind_param("i", $booking_id);
    $upd->execute();
    echo "<script>alert('Refund request submitted.'); window.location.href='dashboard.php';</script>";
    exit();
}

echo "<script>alert('Failed to submit refund request.'); window.location.href='dashboard.php';</script>";
?>

<?php
include 'auth.php';
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_refunds.php");
    exit();
}

$refund_id = isset($_POST['refund_id']) ? (int)$_POST['refund_id'] : 0;
$action = $_POST['action'] ?? '';

if ($refund_id <= 0 || !in_array($action, ['approve', 'reject'], true)) {
    header("Location: manage_refunds.php");
    exit();
}

// Fetch refund and ensure pending
$stmt = $conn->prepare("SELECT id, booking_id, status FROM refunds WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $refund_id);
$stmt->execute();
$refund = $stmt->get_result()->fetch_assoc();

if (!$refund || $refund['status'] !== 'Pending') {
    header("Location: manage_refunds.php");
    exit();
}

$admin_id = $_SESSION['admin_id'] ?? null;

if ($action === 'approve') {
    $conn->query("START TRANSACTION");
    $upd1 = $conn->prepare("UPDATE refunds SET status = 'Approved', processed_at = NOW(), processed_by = ? WHERE id = ?");
    $upd1->bind_param("ii", $admin_id, $refund_id);
    $ok1 = $upd1->execute();

    $upd2 = $conn->prepare("UPDATE bookings SET status = 'Refunded' WHERE id = ?");
    $upd2->bind_param("i", $refund['booking_id']);
    $ok2 = $upd2->execute();

    if ($ok1 && $ok2) {
        $conn->query("COMMIT");
    } else {
        $conn->query("ROLLBACK");
    }
} else {
    $conn->query("START TRANSACTION");
    $upd1 = $conn->prepare("UPDATE refunds SET status = 'Rejected', processed_at = NOW(), processed_by = ? WHERE id = ?");
    $upd1->bind_param("ii", $admin_id, $refund_id);
    $ok1 = $upd1->execute();

    $upd2 = $conn->prepare("UPDATE bookings SET status = 'Refund Rejected' WHERE id = ?");
    $upd2->bind_param("i", $refund['booking_id']);
    $ok2 = $upd2->execute();

    if ($ok1 && $ok2) {
        $conn->query("COMMIT");
    } else {
        $conn->query("ROLLBACK");
    }
}

header("Location: manage_refunds.php");
exit();
?>

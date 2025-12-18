<?php
include 'session_setup.php';

if (!isset($_GET['route_id']) || !isset($_GET['date'])) {
    header("Location: index.php");
    exit();
}

$route_id = $_GET['route_id'];
$date = $_GET['date'];
$url = "select-seats.php?route_id=" . $route_id . "&date=" . $date;

if (isset($_SESSION['user_id'])) {
    header("Location: " . $url);
} else {
    $_SESSION['redirect_url'] = $url;
    echo "<script>alert('Please login to continue booking.'); window.location.href='login.html';</script>";
}
?>

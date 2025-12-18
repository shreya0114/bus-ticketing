<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// If logged in, allow access
header("Location: select-seats.html");
exit();

<?php
$sessionPath = __DIR__ . '/tmp';
if (!file_exists($sessionPath)) {
    mkdir($sessionPath, 0777, true);
}
session_save_path($sessionPath);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

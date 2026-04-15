<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/config.php';
require_once '../includes/db.php';

// Check admin authentication
if (!isset($_SESSION['admin_id'])) {
    header("Location: " . ADMIN_URL);
    exit;
}

session_destroy();
header("Location: " . ADMIN_URL);
exit;
?>

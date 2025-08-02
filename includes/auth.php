<!-- includes/auth.php -->
<?php
session_start();

// If not logged in, redirect to login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// If trying to access a restricted area (like admin dashboard) without being admin
function require_role($role) {
    if ($_SESSION["role"] !== $role) {
        echo "⛔ Access denied. This page is for $role only.";
        exit;
    }
}
?>

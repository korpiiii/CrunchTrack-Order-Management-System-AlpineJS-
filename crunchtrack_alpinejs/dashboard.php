<?php
require_once 'config.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . url('index.php'));
    exit;
}

// Route to appropriate dashboard based on role
if ($_SESSION['role'] === 'superadmin') {
    require_once 'dashboard_superadmin.php';
} else {
    require_once 'dashboard_admin.php';
}
?>

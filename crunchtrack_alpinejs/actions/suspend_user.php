<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../classes/User.php';

requireRole('superadmin');

$userId = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;

if (!$userId || !$action) {
    setFlashMessage('error', 'Invalid request');
    redirect(url('users.php'));
}

$userModel = new User($pdo);
$user = $userModel->find($userId);

if (!$user) {
    setFlashMessage('error', 'User not found');
    redirect(url('users.php'));
}

if ($user['role'] === 'superadmin') {
    setFlashMessage('error', 'Cannot modify superadmin account');
    redirect(url('users.php'));
}

if ($action === 'suspend') {
    if ($userModel->suspend($userId)) {
        setFlashMessage('success', 'User account suspended successfully');
    } else {
        setFlashMessage('error', 'Failed to suspend user');
    }
} elseif ($action === 'activate') {
    if ($userModel->activate($userId)) {
        setFlashMessage('success', 'User account activated successfully');
    } else {
        setFlashMessage('error', 'Failed to activate user');
    }
}

redirect(url('users.php'));
?>

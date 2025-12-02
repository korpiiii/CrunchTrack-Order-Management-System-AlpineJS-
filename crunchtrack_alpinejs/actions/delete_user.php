<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../classes/User.php';

header('Content-Type: application/json');

if (!isLoggedIn() || $_SESSION['role'] !== 'superadmin') {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit;
}

$userModel = new User($pdo);

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit;
}

$userId = (int)$_POST['id'];
$user = $userModel->find($userId);

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit;
}

if ($user['role'] === 'superadmin') {
    echo json_encode(['success' => false, 'message' => 'Cannot delete superadmin account']);
    exit;
}

if ($userModel->delete($userId)) {
    echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete user']);
}
?>

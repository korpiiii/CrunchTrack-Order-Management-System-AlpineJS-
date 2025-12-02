<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../classes/Product.php';

requireLogin();

header('Content-Type: application/json');

try {
    $productModel = new Product($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = sanitize($_POST['name'] ?? '');
        $price = $_POST['price'] ?? 0;
        
        if (empty($name) || $price <= 0) {
            echo json_encode(['success' => false, 'message' => 'Please provide valid product name and price']);
            exit;
        }
        
        $image = uploadImage($_FILES['image'] ?? null, '../assets/uploads/');
        
        if ($productModel->create($name, $price, $image, getCurrentUserId())) {
            echo json_encode(['success' => true, 'message' => 'New snack added successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add product to database']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    }
} catch (Exception $e) {
    error_log("Error in add_product_ajax.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>

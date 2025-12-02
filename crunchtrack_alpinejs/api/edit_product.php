<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../classes/Product.php';

requireLogin();

header('Content-Type: application/json');

$productModel = new Product($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = $_POST['product_id'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    
    // Validation
    if (empty($productId) || !is_numeric($productId)) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }
    
    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Product name is required']);
        exit;
    }
    
    if (empty($price) || !is_numeric($price) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Valid price is required']);
        exit;
    }
    
    // Get existing product
    $product = $productModel->find($productId);
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    $imageName = $product['image']; // Keep existing image by default
    
    // Handle image upload if provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $fileTmpName = $_FILES['image']['tmp_name'];
        $fileSize = $_FILES['image']['size'];
        $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Invalid image format. Use JPG, JPEG, PNG, or GIF']);
            exit;
        }
        
        if ($fileSize > 5 * 1024 * 1024) { // 5MB max
            echo json_encode(['success' => false, 'message' => 'Image size must be less than 5MB']);
            exit;
        }
        
        // Delete old image if it exists
        if ($product['image'] && file_exists('../assets/uploads/' . $product['image'])) {
            unlink('../assets/uploads/' . $product['image']);
        }
        
        // Generate unique filename
        $imageName = uniqid() . '.' . $fileExt;
        $uploadPath = '../assets/uploads/' . $imageName;
        
        if (!move_uploaded_file($fileTmpName, $uploadPath)) {
            echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
            exit;
        }
    }
    
    // Update product
    try {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, image = ? WHERE id = ?");
        $stmt->execute([$name, $price, $imageName, $productId]);
        
        echo json_encode(['success' => true, 'message' => 'Snack updated successfully!']);
    } catch (Exception $e) {
        error_log("Error updating product: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to update product: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

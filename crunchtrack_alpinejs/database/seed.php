<?php
require_once __DIR__ . '/../includes/db.php';

echo "Seeding SQLite database...\n";

try {
    $hashedSuperPass = password_hash('superpass123', PASSWORD_DEFAULT);
    $hashedAdmin1Pass = password_hash('admin123', PASSWORD_DEFAULT);
    $hashedAdmin2Pass = password_hash('cashier123', PASSWORD_DEFAULT);
    
    $pdo->exec("PRAGMA foreign_keys = OFF");
    $pdo->exec("DELETE FROM orders");
    $pdo->exec("DELETE FROM products");
    $pdo->exec("DELETE FROM users");
    $pdo->exec("DELETE FROM sqlite_sequence WHERE name IN ('users', 'products', 'orders')");
    $pdo->exec("PRAGMA foreign_keys = ON");
    
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, status) VALUES (?, ?, ?, ?)");
    
    $stmt->execute(['superadmin', $hashedSuperPass, 'superadmin', 'active']);
    echo "✓ Created superadmin (username: superadmin, password: superpass123)\n";
    
    $stmt->execute(['admin1', $hashedAdmin1Pass, 'admin', 'active']);
    echo "✓ Created admin1 (username: admin1, password: admin123)\n";
    
    $stmt->execute(['cashier1', $hashedAdmin2Pass, 'admin', 'active']);
    echo "✓ Created cashier1 (username: cashier1, password: cashier123)\n";
    
    $productStmt = $pdo->prepare("INSERT INTO products (name, price, image, added_by) VALUES (?, ?, ?, ?)");
    
    $products = [
        ['Chicharon Bulaklak', 150.00, null, 1],
        ['Dried Mangoes', 85.00, null, 1],
        ['Banana Chips', 65.00, null, 1],
        ['Polvoron (Pinipig)', 120.00, null, 2],
        ['Peanut Kisses', 95.00, null, 2],
        ['Shing-a-ling', 55.00, null, 2],
        ['Prawn Crackers (Kropek)', 70.00, null, 1],
        ['Coconut Chips', 80.00, null, 2],
        ['Tamarind Candy (Sampaloc)', 45.00, null, 1],
        ['Fish Crackers (Danggit)', 110.00, null, 2],
        ['Pastillas de Leche', 100.00, null, 1],
        ['Kasoy (Roasted Cashew)', 180.00, null, 2]
    ];
    
    foreach ($products as $product) {
        $productStmt->execute($product);
    }
    echo "✓ Created 12 sample Filipino snack products\n";
    
    $orderStmt = $pdo->prepare("INSERT INTO orders (product_id, quantity, total_price, ordered_by, status) VALUES (?, ?, ?, ?, ?)");
    
    $orderStmt->execute([1, 3, 450.00, 2, 'Completed']);
    $orderStmt->execute([2, 5, 425.00, 2, 'Completed']);
    $orderStmt->execute([3, 10, 650.00, 3, 'Completed']);
    $orderStmt->execute([4, 4, 480.00, 2, 'Pending']);
    $orderStmt->execute([7, 6, 420.00, 3, 'Completed']);
    $orderStmt->execute([9, 8, 360.00, 2, 'Completed']);
    $orderStmt->execute([11, 5, 500.00, 3, 'Completed']);
    
    echo "✓ Created 7 sample orders\n";
    
    echo "\n=== Database seeded successfully! ===\n";
    echo "\nLogin Credentials:\n";
    echo "Super Admin: superadmin / superpass123\n";
    echo "Admin 1: admin1 / admin123\n";
    echo "Cashier 1: cashier1 / cashier123\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>

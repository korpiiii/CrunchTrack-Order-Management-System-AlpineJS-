<?php
class Product {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function create($name, $price, $image, $addedBy) {
        $stmt = $this->pdo->prepare("INSERT INTO products (name, price, image, added_by) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$name, $price, $image, $addedBy]);
    }
    
    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT p.*, u.username as added_by_name FROM products p LEFT JOIN users u ON p.added_by = u.id WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function all() {
        $stmt = $this->pdo->query("SELECT p.*, u.username as added_by_name FROM products p LEFT JOIN users u ON p.added_by = u.id ORDER BY p.date_added DESC");
        return $stmt->fetchAll();
    }
    
    public function update($id, $name, $price, $image = null) {
        if ($image) {
            $stmt = $this->pdo->prepare("UPDATE products SET name = ?, price = ?, image = ? WHERE id = ?");
            return $stmt->execute([$name, $price, $image, $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE products SET name = ?, price = ? WHERE id = ?");
            return $stmt->execute([$name, $price, $id]);
        }
    }
    
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function getCount() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM products");
        return $stmt->fetch()['count'];
    }
    
    public function getTopSelling($limit = 5) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, u.username as added_by_name, COUNT(o.id) as order_count 
            FROM products p 
            LEFT JOIN users u ON p.added_by = u.id 
            LEFT JOIN orders o ON p.id = o.product_id 
            GROUP BY p.id 
            ORDER BY order_count DESC, p.date_added DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}
?>

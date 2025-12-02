<?php
class Order {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function create($productId, $quantity, $totalPrice, $orderedBy, $status = 'Completed') {
        $stmt = $this->pdo->prepare("INSERT INTO orders (product_id, quantity, total_price, ordered_by, status) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$productId, $quantity, $totalPrice, $orderedBy, $status]);
    }
    
    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT o.*, p.name as product_name, p.price as product_price, u.username as ordered_by_name FROM orders o LEFT JOIN products p ON o.product_id = p.id LEFT JOIN users u ON o.ordered_by = u.id WHERE o.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function all() {
        $stmt = $this->pdo->query("SELECT o.*, p.name as product_name, p.price as product_price, u.username as ordered_by_name FROM orders o LEFT JOIN products p ON o.product_id = p.id LEFT JOIN users u ON o.ordered_by = u.id ORDER BY o.date_ordered DESC");
        return $stmt->fetchAll();
    }
    
    public function getByDateRange($startDate = null, $endDate = null) {
        if ($startDate && $endDate) {
            $stmt = $this->pdo->prepare("SELECT o.*, p.name as product_name, p.price as product_price, u.username as ordered_by_name FROM orders o LEFT JOIN products p ON o.product_id = p.id LEFT JOIN users u ON o.ordered_by = u.id WHERE DATE(o.date_ordered) BETWEEN ? AND ? ORDER BY o.date_ordered DESC");
            $stmt->execute([$startDate, $endDate]);
        } else {
            $stmt = $this->pdo->query("SELECT o.*, p.name as product_name, p.price as product_price, u.username as ordered_by_name FROM orders o LEFT JOIN products p ON o.product_id = p.id LEFT JOIN users u ON o.ordered_by = u.id ORDER BY o.date_ordered DESC");
        }
        return $stmt->fetchAll();
    }
    
    public function getByDateRangeForUser($userId, $startDate, $endDate) {
        $stmt = $this->pdo->prepare("SELECT o.*, p.name as product_name, p.price as product_price, u.username as ordered_by_name FROM orders o LEFT JOIN products p ON o.product_id = p.id LEFT JOIN users u ON o.ordered_by = u.id WHERE o.ordered_by = ? AND DATE(o.date_ordered) BETWEEN ? AND ? ORDER BY o.date_ordered DESC");
        $stmt->execute([$userId, $startDate, $endDate]);
        return $stmt->fetchAll();
    }
    
    public function updateStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
    
    public function getTotalRevenue($startDate = null, $endDate = null) {
        if ($startDate && $endDate) {
            $stmt = $this->pdo->prepare("SELECT SUM(total_price) as total FROM orders WHERE DATE(date_ordered) BETWEEN ? AND ? AND status = 'Completed'");
            $stmt->execute([$startDate, $endDate]);
        } else {
            $stmt = $this->pdo->query("SELECT SUM(total_price) as total FROM orders WHERE status = 'Completed'");
        }
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    public function getCount() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM orders");
        return $stmt->fetch()['count'];
    }
    
    public function getTodayCount() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM orders WHERE DATE(date_ordered) = CURDATE()");
        return $stmt->fetch()['count'];
    }
    
    public function getRecent($limit = 5) {
        $stmt = $this->pdo->prepare("SELECT o.*, p.name as product_name, p.price as product_price, u.username as ordered_by_name FROM orders o LEFT JOIN products p ON o.product_id = p.id LEFT JOIN users u ON o.ordered_by = u.id ORDER BY o.date_ordered DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    public function getRecentByUser($userId, $limit = 5) {
        $stmt = $this->pdo->prepare("SELECT o.*, p.name as product_name, p.price as product_price, u.username as ordered_by_name FROM orders o LEFT JOIN products p ON o.product_id = p.id LEFT JOIN users u ON o.ordered_by = u.id WHERE o.ordered_by = ? ORDER BY o.date_ordered DESC LIMIT ?");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }
    
    public function getOrdersByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT o.*, p.name as product_name, p.price as product_price, u.username as ordered_by_name FROM orders o LEFT JOIN products p ON o.product_id = p.id LEFT JOIN users u ON o.ordered_by = u.id WHERE o.ordered_by = ? ORDER BY o.date_ordered DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    public function getCountByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE ordered_by = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch()['count'];
    }
    
    public function getTotalRevenueByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT SUM(total_price) as total FROM orders WHERE ordered_by = ? AND status = 'Completed'");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    public function getTodayCountByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE ordered_by = ? AND DATE(date_ordered) = CURDATE()");
        $stmt->execute([$userId]);
        return $stmt->fetch()['count'];
    }
}
?>

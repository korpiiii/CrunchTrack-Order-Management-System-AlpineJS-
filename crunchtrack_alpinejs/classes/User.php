<?php
class User {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function create($username, $password, $role = 'admin') {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $hashedPassword, $role]);
    }
    
    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    
    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM users ORDER BY date_added DESC");
        return $stmt->fetchAll();
    }
    
    public function authenticate($username, $password) {
        $user = $this->findByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'suspended') {
                return ['error' => 'Account suspended — contact super administrator'];
            }
            return $user;
        }
        return false;
    }
    
    public function updateStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
    
    public function suspend($id) {
        return $this->updateStatus($id, 'suspended');
    }
    
    public function activate($id) {
        return $this->updateStatus($id, 'active');
    }
    
    public function getAdmins() {
        $stmt = $this->pdo->query("SELECT * FROM users WHERE role = 'admin' ORDER BY date_added DESC");
        return $stmt->fetchAll();
    }
    
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>

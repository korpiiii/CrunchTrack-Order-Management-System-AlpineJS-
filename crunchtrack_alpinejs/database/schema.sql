-- CrunchTrack Database Schema for MySQL
-- Import this file in phpMyAdmin

CREATE DATABASE IF NOT EXISTS crunchtrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crunchtrack;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('superadmin', 'admin') NOT NULL DEFAULT 'admin',
  status ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
  date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_username (username),
  INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products Table
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  added_by INT DEFAULT NULL,
  date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_name (name),
  INDEX idx_added_by (added_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  total_price DECIMAL(10, 2) NOT NULL,
  ordered_by INT DEFAULT NULL,
  status ENUM('Completed', 'Pending', 'Canceled') DEFAULT 'Pending',
  date_ordered TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (ordered_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_product_id (product_id),
  INDEX idx_ordered_by (ordered_by),
  INDEX idx_status (status),
  INDEX idx_date_ordered (date_ordered)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Default Super Admin
-- Username: superadmin
-- Password: superpass123
INSERT INTO users (username, password, role, status) VALUES 
('superadmin', '$2y$12$b0gOmwyBuohQjrDt3EHYROQ6/j2vd4FvpcWUpyUA2rwZjulZxIShS', 'superadmin', 'active');

-- Sample Products (Optional)
INSERT INTO products (name, price, image, added_by) VALUES 
('Chicharon Bulaklak', 25.00, NULL, 1),
('Piattos', 15.00, NULL, 1),
('Boy Bawang', 12.00, NULL, 1),
('Nova', 10.00, NULL, 1),
('Chippy', 15.00, NULL, 1);

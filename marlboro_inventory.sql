-- ============================================
-- CREATE AND USE DATABASE
-- ============================================
CREATE DATABASE IF NOT EXISTS marlboro_inventory;
USE marlboro_inventory;

-- ============================================
-- DROP EXISTING TABLES (FRESH START)
-- ============================================
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS stock_logs;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admin;

-- ============================================
-- CREATE ADMIN TABLE (for admin login)
-- ============================================
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- CREATE USERS TABLE (for customer login)
-- ============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- CREATE PRODUCTS TABLE
-- ============================================
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(100) DEFAULT 'Marlboro',
    type ENUM('Red', 'Gold', 'Ice Blast', 'Black Menthol', 'Silver Blue', 'Touch', 'Filter Plus') NOT NULL,
    pack_size ENUM('20', '50', '100') DEFAULT '20',
    quantity INT DEFAULT 0,
    price DECIMAL(10,2),
    expiry_date DATE,
    status ENUM('In Stock', 'Low Stock', 'Out of Stock') DEFAULT 'In Stock',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- CREATE ORDERS TABLE (for customer orders)
-- ============================================
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    user_id INT,
    product_id INT,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2),
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- ============================================
-- CREATE STOCK LOGS TABLE
-- ============================================
CREATE TABLE stock_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT,
    action ENUM('add', 'remove', 'adjustment') NOT NULL,
    quantity INT NOT NULL,
    previous_quantity INT DEFAULT 0,
    new_quantity INT DEFAULT 0,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ============================================
-- INSERT ADMIN USER
-- Username: admin, Password: admin123
-- ============================================
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================
-- INSERT CUSTOMER USER
-- Email: john@example.com, Password: user123
-- ============================================
INSERT INTO users (full_name, email, password, phone, address) VALUES 
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09123456789', '123 Main Street, Cityville');

-- ============================================
-- INSERT MARLBORO PRODUCTS (SAMPLE DATA)
-- ============================================

-- Marlboro Red
INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Red', '20', 150, 8.50, '2025-12-31', 'In Stock');

INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Red', '50', 80, 20.00, '2025-12-31', 'In Stock');

-- Marlboro Gold
INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Gold', '20', 200, 8.00, '2025-12-31', 'In Stock');

INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Gold', '100', 45, 38.00, '2025-11-30', 'Low Stock');

-- Marlboro Ice Blast
INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Ice Blast', '20', 45, 9.00, '2025-11-30', 'Low Stock');

INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Ice Blast', '50', 25, 22.00, '2025-10-15', 'Low Stock');

-- Marlboro Black Menthol
INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Black Menthol', '20', 25, 8.75, '2025-10-15', 'Low Stock');

INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Black Menthol', '20', 12, 8.75, '2025-09-30', 'Out of Stock');

-- Marlboro Silver Blue
INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Silver Blue', '20', 120, 7.50, '2026-01-20', 'In Stock');

INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Silver Blue', '50', 60, 18.00, '2026-01-20', 'In Stock');

-- Marlboro Touch
INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Touch', '20', 90, 9.50, '2025-12-15', 'In Stock');

-- Marlboro Filter Plus
INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES
('Filter Plus', '20', 55, 8.25, '2025-11-01', 'Low Stock');

-- ============================================
-- INSERT SAMPLE ORDERS (for testing)
-- ============================================
INSERT INTO orders (order_number, user_id, product_id, quantity, total_price, status, notes) VALUES
('ORD-20241201-001', 1, 1, 2, 17.00, 'completed', 'Fast delivery please'),
('ORD-20241202-002', 1, 3, 1, 8.00, 'pending', NULL),
('ORD-20241203-003', 1, 5, 3, 27.00, 'processing', 'Handle with care');

-- ============================================
-- INSERT STOCK LOGS (INITIAL TRANSACTIONS)
-- ============================================
INSERT INTO stock_logs (product_id, action, quantity, previous_quantity, new_quantity, notes) VALUES
(1, 'add', 150, 0, 150, 'Initial stock - Marlboro Red 20s'),
(2, 'add', 80, 0, 80, 'Initial stock - Marlboro Red 50s'),
(3, 'add', 200, 0, 200, 'Initial stock - Marlboro Gold 20s'),
(4, 'add', 45, 0, 45, 'Initial stock - Marlboro Gold 100s'),
(5, 'add', 45, 0, 45, 'Initial stock - Marlboro Ice Blast 20s'),
(6, 'add', 25, 0, 25, 'Initial stock - Marlboro Ice Blast 50s'),
(7, 'add', 25, 0, 25, 'Initial stock - Marlboro Black Menthol 20s'),
(8, 'add', 12, 0, 12, 'Initial stock - Marlboro Black Menthol 20s (Batch 2)'),
(9, 'add', 120, 0, 120, 'Initial stock - Marlboro Silver Blue 20s'),
(10, 'add', 60, 0, 60, 'Initial stock - Marlboro Silver Blue 50s'),
(11, 'add', 90, 0, 90, 'Initial stock - Marlboro Touch 20s'),
(12, 'add', 55, 0, 55, 'Initial stock - Marlboro Filter Plus 20s');
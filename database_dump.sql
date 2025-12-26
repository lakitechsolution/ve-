-- LAKI VEH Complete Database Dump
-- This file contains the complete database structure and sample data

-- ============================================
-- DATABASE CREATION
-- ============================================
CREATE DATABASE IF NOT EXISTS laki_veh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laki_veh;

-- ============================================
-- TABLE: users
-- ============================================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    role ENUM('buyer', 'seller', 'admin') DEFAULT 'buyer',
    status ENUM('active', 'pending', 'suspended') DEFAULT 'pending',
    registration_fee_paid ENUM('yes', 'no') DEFAULT 'no',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: vehicles
-- ============================================
DROP TABLE IF EXISTS vehicles;
CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    make VARCHAR(50) NOT NULL,
    model VARCHAR(50) NOT NULL,
    year INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    mileage INT NOT NULL,
    color VARCHAR(30),
    description TEXT,
    image_path VARCHAR(255),
    status ENUM('available', 'sold', 'pending') DEFAULT 'available',
    approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_seller (seller_id),
    INDEX idx_status (status),
    INDEX idx_approval (approval_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: sales
-- ============================================
DROP TABLE IF EXISTS sales;
CREATE TABLE sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT NOT NULL,
    buyer_id INT NOT NULL,
    seller_id INT NOT NULL,
    sale_price DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'approved', 'completed', 'rejected') DEFAULT 'pending',
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_vehicle (vehicle_id),
    INDEX idx_buyer (buyer_id),
    INDEX idx_seller (seller_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: sales_progress
-- ============================================
DROP TABLE IF EXISTS sales_progress;
CREATE TABLE sales_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    INDEX idx_sale (sale_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: seller_payments
-- ============================================
DROP TABLE IF EXISTS seller_payments;
CREATE TABLE seller_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(255),
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_seller (seller_id),
    INDEX idx_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DEFAULT DATA
-- ============================================

-- Default Admin User
-- Username: admin
-- Password: admin123
INSERT INTO users (username, password, name, email, phone, role, status, registration_fee_paid) 
VALUES (
    'admin', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    'Administrator', 
    'admin@lakiveh.com', 
    '0000000000', 
    'admin', 
    'active', 
    'yes'
);

-- ============================================
-- USEFUL QUERIES
-- ============================================

-- Get all pending vehicle approvals
-- SELECT v.*, u.name as seller_name, u.phone as seller_phone 
-- FROM vehicles v 
-- JOIN users u ON v.seller_id = u.id 
-- WHERE v.approval_status = 'pending' 
-- ORDER BY v.created_at DESC;

-- Get all sellers who haven't paid registration fee
-- SELECT * FROM users 
-- WHERE role = 'seller' AND registration_fee_paid = 'no' AND status = 'active';

-- Get all pending sales
-- SELECT s.*, v.make, v.model, v.year, 
--        buyer.name as buyer_name, seller.name as seller_name 
-- FROM sales s 
-- JOIN vehicles v ON s.vehicle_id = v.id 
-- JOIN users buyer ON s.buyer_id = buyer.id 
-- JOIN users seller ON s.seller_id = seller.id 
-- WHERE s.status = 'pending' 
-- ORDER BY s.created_at DESC;

-- Get seller payment history
-- SELECT * FROM seller_payments 
-- WHERE seller_id = ? 
-- ORDER BY payment_date DESC;

-- Get vehicle statistics
-- SELECT 
--     COUNT(*) as total_vehicles,
--     SUM(CASE WHEN approval_status = 'pending' THEN 1 ELSE 0 END) as pending_approvals,
--     SUM(CASE WHEN approval_status = 'approved' THEN 1 ELSE 0 END) as approved_vehicles,
--     SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_vehicles
-- FROM vehicles;


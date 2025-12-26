-- LAKI VEH Database Migrations
-- Use this file to update existing databases

USE laki_veh;

-- ============================================
-- Migration 1: Add approval_status to vehicles
-- ============================================
ALTER TABLE vehicles 
ADD COLUMN IF NOT EXISTS approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' 
AFTER status;

-- ============================================
-- Migration 2: Add registration_fee_paid to users
-- ============================================
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS registration_fee_paid ENUM('yes', 'no') DEFAULT 'no' 
AFTER status;

-- ============================================
-- Migration 3: Create seller_payments table
-- ============================================
CREATE TABLE IF NOT EXISTS seller_payments (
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
-- Update existing admin user registration_fee_paid status
-- ============================================
UPDATE users 
SET registration_fee_paid = 'yes' 
WHERE role = 'admin';

-- ============================================
-- Set default approval_status for existing vehicles
-- ============================================
UPDATE vehicles 
SET approval_status = 'approved' 
WHERE approval_status IS NULL OR approval_status = '';


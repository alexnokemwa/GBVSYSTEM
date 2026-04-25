-- Admin Signup IDs Table
-- This table stores valid signup IDs for admin account creation
-- Created: 2026-04-24

CREATE TABLE IF NOT EXISTS `admin_signup_codes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `signupid` VARCHAR(100) NOT NULL UNIQUE,
    `role` ENUM('super_admin', 'regional_coordinator') DEFAULT 'super_admin',
    `created_by` INT UNSIGNED NULL,
    `used_by` INT UNSIGNED NULL,
    `used_at` DATETIME NULL,
    `status` ENUM('active', 'used', 'expired', 'revoked') DEFAULT 'active',
    `expires_at` DATETIME NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_signupid` (`signupid`),
    INDEX `idx_status` (`status`),
    INDEX `idx_used_by` (`used_by`),
    FOREIGN KEY (`created_by`) REFERENCES `admins`(`adminid`) ON DELETE SET NULL,
    FOREIGN KEY (`used_by`) REFERENCES `admins`(`adminid`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample signup codes for testing
INSERT INTO `admin_signup_codes` (`signupid`, `role`, `status`) VALUES
('ADMIN-SANCTUARY-2024', 'super_admin', 'active'),
('REGION-COORD-EAST', 'regional_coordinator', 'active'),
('REGION-COORD-WEST', 'regional_coordinator', 'active')
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

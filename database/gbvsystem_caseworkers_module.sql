USE gbvsystem;

CREATE TABLE IF NOT EXISTS caseworkers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    staff_id VARCHAR(50) NOT NULL UNIQUE,
    department ENUM('Crisis Intervention', 'Long-term Advocacy', 'Medical Support', 'Legal Assistance') NOT NULL,
    organization ENUM('The Sanctuary', 'Safe Haven', 'Hope Center') NOT NULL,
    professional_role ENUM('Doctor', 'Police Officer', 'Community Worker', 'Legal Assistance') NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone_number VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    terms_accepted TINYINT(1) DEFAULT 0,
    status ENUM('pending', 'active', 'suspended') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_staff_id (staff_id),
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
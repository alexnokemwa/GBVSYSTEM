CREATE TABLE IF NOT EXISTS admin_alerts (
    alertid INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    severity ENUM('info', 'warning', 'critical', 'success') NOT NULL DEFAULT 'info',
    source_type VARCHAR(50) DEFAULT NULL,
    source_id INT(10) UNSIGNED DEFAULT NULL,
    status ENUM('active', 'acknowledged', 'resolved', 'archived') NOT NULL DEFAULT 'active',
    action_url VARCHAR(255) DEFAULT NULL,
    metadata JSON DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT current_timestamp(),
    updated_at TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    acknowledged_at TIMESTAMP NULL DEFAULT NULL,
    resolved_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (alertid),
    KEY idx_status (status),
    KEY idx_severity (severity),
    KEY idx_source (source_type, source_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

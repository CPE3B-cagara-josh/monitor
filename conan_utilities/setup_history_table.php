<?php
/**
 * Portable History Table Setup
 * Creates a comprehensive website check history table in util_ping_db
 * Works on any computer with auto-detected configuration
 */

// Load database config
include '../conan/config.php';

echo "======================================\n";
echo "Website Status History Table Setup\n";
echo "======================================\n\n";

// Verify connection
if ($conn->connect_error) {
    die("✗ Connection failed: " . $conn->connect_error . "\n");
}

echo "✓ Connected to database: " . $dbname . "\n\n";

// Create the comprehensive history table
$sql_history = "CREATE TABLE IF NOT EXISTS `tblwebsite_check_history` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `website_name` VARCHAR(255) NOT NULL,
    `website_url` VARCHAR(500) NOT NULL,
    `status` VARCHAR(10) NOT NULL COMMENT '1=UP, 0=DOWN, error',
    `http_code` INT,
    `response_time` FLOAT COMMENT 'Response time in milliseconds',
    `check_timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `error_message` TEXT,
    `check_duration` FLOAT COMMENT 'How long the check took',
    INDEX `idx_website_name` (`website_name`),
    INDEX `idx_check_timestamp` (`check_timestamp`),
    INDEX `idx_status` (`status`),
    INDEX `idx_website_timestamp` (`website_name`(100), `check_timestamp`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci";

if ($conn->query($sql_history)) {
    echo "✓ Created table: tblwebsite_check_history\n";
} else {
    echo "✗ Error creating table: " . $conn->error . "\n";
    $conn->close();
    exit(1);
}

// Create a summary/statistics table
$sql_summary = "CREATE TABLE IF NOT EXISTS `tblwebsite_check_summary` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `website_name` VARCHAR(255) NOT NULL,
    `website_url` VARCHAR(500) NOT NULL,
    `total_checks` INT DEFAULT 0,
    `successful_checks` INT DEFAULT 0,
    `failed_checks` INT DEFAULT 0,
    `uptime_percentage` FLOAT DEFAULT 100.0,
    `average_response_time` FLOAT,
    `last_check` DATETIME,
    `last_status` VARCHAR(10),
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_website_name` (`website_name`(100)),
    INDEX `idx_uptime` (`uptime_percentage`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci";

if ($conn->query($sql_summary)) {
    echo "✓ Created table: tblwebsite_check_summary\n";
} else {
    echo "✗ Error creating summary table: " . $conn->error . "\n";
    $conn->close();
    exit(1);
}

echo "\n======================================\n";
echo "✓ History tables created successfully!\n";
echo "======================================\n\n";

echo "Tables created:\n";
echo "  1. tblwebsite_check_history - Complete check history\n";
echo "  2. tblwebsite_check_summary - Website statistics\n\n";

echo "The checker will now save to these tables!\n";

$conn->close();
?>

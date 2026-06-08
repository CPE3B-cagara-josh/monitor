-- Add new table for website status monitoring
CREATE TABLE IF NOT EXISTS `tblwebsite_status` (
  `id` int(100) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `website_name` varchar(200) NOT NULL,
  `website_url` varchar(500) NOT NULL,
  `status` varchar(10) NOT NULL COMMENT '1=UP, 0=DOWN',
  `response_time` int(11) DEFAULT NULL COMMENT 'Response time in milliseconds',
  `http_code` int(11) DEFAULT NULL COMMENT 'HTTP status code',
  `last_checked` datetime NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_website_name` (`website_name`),
  INDEX `idx_last_checked` (`last_checked`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create table for storing current status (latest record for each website)
CREATE TABLE IF NOT EXISTS `tblwebsite_status_latest` (
  `id` int(100) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `website_name` varchar(200) NOT NULL UNIQUE,
  `website_url` varchar(500) NOT NULL,
  `status` varchar(10) NOT NULL COMMENT '1=UP, 0=DOWN',
  `response_time` int(11) DEFAULT NULL,
  `http_code` int(11) DEFAULT NULL,
  `last_checked` datetime NOT NULL,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

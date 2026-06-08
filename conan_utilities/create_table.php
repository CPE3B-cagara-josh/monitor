<?php
include 'config.php';

echo "Creating tblwebsite_status_latest table...\n\n";

$sql = "CREATE TABLE IF NOT EXISTS tblwebsite_status_latest (
  id int(100) NOT NULL AUTO_INCREMENT,
  website_name varchar(200) NOT NULL UNIQUE,
  website_url varchar(500) NOT NULL,
  status varchar(10) NOT NULL COMMENT '1=UP, 0=DOWN',
  response_time int(11) DEFAULT NULL,
  http_code int(11) DEFAULT NULL,
  last_checked datetime NOT NULL,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table created successfully!\n\n";
    
    // Add a sample record to test
    $test_sql = "INSERT INTO tblwebsite_status_latest (website_name, website_url, status, http_code, response_time, last_checked)
                 VALUES ('Test', 'http://test.local', '1', 200, 100, NOW())
                 ON DUPLICATE KEY UPDATE http_code=200";
    
    if ($conn->query($test_sql) === TRUE) {
        echo "✅ Test INSERT successful!\n";
    } else {
        echo "❌ Test INSERT failed: " . $conn->error . "\n";
    }
    
    $result = $conn->query("SELECT COUNT(*) as cnt FROM tblwebsite_status_latest");
    $row = $result->fetch_assoc();
    echo "✅ Table now has: " . $row['cnt'] . " records\n";
    
} else {
    echo "❌ Error: " . $conn->error . "\n";
}

$conn->close();
?>

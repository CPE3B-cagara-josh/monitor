<?php
$servername = "localhost";
$username = "root";
$password = "";

// Connect without database first
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

echo "=== Recreating util_ping_db Database ===\n\n";

// Create database
echo "Step 1: Creating database...\n";
if ($conn->query("CREATE DATABASE IF NOT EXISTS util_ping_db DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci") === TRUE) {
    echo "✅ Database created\n\n";
} else {
    die("❌ Failed to create database: " . $conn->error . "\n");
}

// Select database
$conn->select_db("util_ping_db");

// Create tblwebsite_status_latest
echo "Step 2: Creating tblwebsite_status_latest table...\n";
$sql = "CREATE TABLE IF NOT EXISTS tblwebsite_status_latest (
  id int(100) NOT NULL AUTO_INCREMENT,
  website_name varchar(200) NOT NULL UNIQUE,
  website_url varchar(500) NOT NULL,
  status varchar(10) NOT NULL COMMENT '1=UP, 0=DOWN',
  response_time int(11) DEFAULT NULL,
  http_code int(11) DEFAULT NULL,
  last_checked datetime NOT NULL,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_website_name (website_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ tblwebsite_status_latest created\n\n";
} else {
    die("❌ Failed to create table: " . $conn->error . "\n");
}

// Create tblwebsite_status
echo "Step 3: Creating tblwebsite_status table...\n";
$sql = "CREATE TABLE IF NOT EXISTS tblwebsite_status (
  id int(100) NOT NULL AUTO_INCREMENT,
  website_name varchar(200) NOT NULL,
  website_url varchar(500) NOT NULL,
  status varchar(10) NOT NULL COMMENT '1=UP, 0=DOWN',
  response_time int(11) DEFAULT NULL,
  http_code int(11) DEFAULT NULL,
  last_checked datetime NOT NULL,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_website_name (website_name),
  KEY idx_last_checked (last_checked)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ tblwebsite_status created\n\n";
} else {
    die("❌ Failed to create table: " . $conn->error . "\n");
}

// Test INSERT
echo "Step 4: Testing INSERT operation...\n";
$test_sql = "INSERT INTO tblwebsite_status_latest (website_name, website_url, status, http_code, response_time, last_checked)
             VALUES ('Test Site', 'http://test.local', '1', 200, 100, NOW())";

if ($conn->query($test_sql) === TRUE) {
    echo "✅ Test INSERT successful\n\n";
} else {
    echo "❌ Test INSERT failed: " . $conn->error . "\n\n";
}

// Test UPDATE
echo "Step 5: Testing UPDATE operation...\n";
$update_sql = "UPDATE tblwebsite_status_latest SET status = '0', http_code = 500 WHERE website_name = 'Test Site'";

if ($conn->query($update_sql) === TRUE) {
    echo "✅ Test UPDATE successful\n\n";
} else {
    echo "❌ Test UPDATE failed: " . $conn->error . "\n\n";
}

// Verify
echo "Step 6: Verifying data...\n";
$result = $conn->query("SELECT * FROM tblwebsite_status_latest WHERE website_name = 'Test Site'");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "✅ Record found:\n";
    echo "   - Name: " . $row['website_name'] . "\n";
    echo "   - Status: " . $row['status'] . "\n";
    echo "   - HTTP Code: " . $row['http_code'] . "\n";
} else {
    echo "❌ No record found\n";
}

echo "\n✅ Database has been successfully recreated!\n";
echo "The 'Check Status Now' button should now work.\n";

$conn->close();
?>

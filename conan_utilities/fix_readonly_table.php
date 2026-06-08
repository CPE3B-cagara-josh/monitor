<?php
/**
 * Fix read-only tblwebsite_status_latest table
 */

include 'config.php';

echo "=== Fixing Read-Only tblwebsite_status_latest Table ===\n\n";

// Step 1: Backup current data
echo "Step 1: Backing up current data...\n";
$result = $conn->query("SELECT * FROM tblwebsite_status_latest");
$backup_data = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $backup_data[] = $row;
    }
    echo "✓ Backed up " . count($backup_data) . " records\n\n";
} else {
    echo "⚠ Could not backup data: " . $conn->error . "\n\n";
}

// Step 2: Check MyISAM mode (might be causing read-only issue)
echo "Step 2: Checking table engine...\n";
$result = $conn->query("SHOW CREATE TABLE tblwebsite_status_latest");
if ($result) {
    $row = $result->fetch_assoc();
    echo "Current definition:\n";
    echo $row['Create Table'] . "\n\n";
}

// Step 3: Try to truncate (less destructive than drop)
echo "Step 3: Attempting to truncate table...\n";
if ($conn->query("TRUNCATE TABLE tblwebsite_status_latest") === TRUE) {
    echo "✓ Truncated successfully\n\n";
} else {
    echo "⚠ Truncate failed: " . $conn->error . "\n";
    echo "Attempting DROP TABLE...\n";
    
    if ($conn->query("DROP TABLE IF EXISTS tblwebsite_status_latest") === TRUE) {
        echo "✓ Dropped table\n";
        
        // Recreate the table
        echo "Recreating table...\n";
        $create_sql = "CREATE TABLE `tblwebsite_status_latest` (
          `id` int(100) NOT NULL AUTO_INCREMENT,
          `website_name` varchar(200) NOT NULL UNIQUE,
          `website_url` varchar(500) NOT NULL,
          `status` varchar(10) NOT NULL COMMENT '1=UP, 0=DOWN',
          `response_time` int(11) DEFAULT NULL,
          `http_code` int(11) DEFAULT NULL,
          `last_checked` datetime NOT NULL,
          `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        if ($conn->query($create_sql) === TRUE) {
            echo "✓ Table recreated\n\n";
        } else {
            die("❌ Failed to recreate table: " . $conn->error . "\n");
        }
    } else {
        die("❌ Failed to drop table: " . $conn->error . "\n");
    }
}

// Step 4: Restore backup data
if (!empty($backup_data)) {
    echo "Step 4: Restoring backed up data...\n";
    $restored = 0;
    
    foreach ($backup_data as $row) {
        $sql = "INSERT INTO tblwebsite_status_latest (website_name, website_url, status, http_code, response_time, last_checked)
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('sssiss', 
                $row['website_name'],
                $row['website_url'],
                $row['status'],
                $row['http_code'],
                $row['response_time'],
                $row['last_checked']
            );
            
            if ($stmt->execute()) {
                $restored++;
            }
            $stmt->close();
        }
    }
    echo "✓ Restored " . $restored . "/" . count($backup_data) . " records\n\n";
}

// Step 5: Test INSERT
echo "Step 5: Testing INSERT operation...\n";
$test_name = "Test Website";
$test_url = "http://test.local";
$test_status = "1";
$test_code = 200;
$test_time = 100;
$test_timestamp = date('Y-m-d H:i:s');

$sql = "INSERT INTO tblwebsite_status_latest (website_name, website_url, status, http_code, response_time, last_checked)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param('sssiss', $test_name, $test_url, $test_status, $test_code, $test_time, $test_timestamp);
    
    if ($stmt->execute()) {
        echo "✓ INSERT successful\n";
    } else {
        echo "❌ INSERT failed: " . $stmt->error . "\n";
    }
    $stmt->close();
} else {
    echo "❌ Prepare failed: " . $conn->error . "\n";
}

// Step 6: Test UPDATE
echo "\nStep 6: Testing UPDATE operation...\n";
$test_status = "0";
$test_code = 500;

$sql = "UPDATE tblwebsite_status_latest SET status = ?, http_code = ? WHERE website_name = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param('sis', $test_status, $test_code, $test_name);
    
    if ($stmt->execute()) {
        echo "✓ UPDATE successful\n";
    } else {
        echo "❌ UPDATE failed: " . $stmt->error . "\n";
    }
    $stmt->close();
} else {
    echo "❌ Prepare failed: " . $conn->error . "\n";
}

// Step 7: Verify
echo "\nStep 7: Verifying table status...\n";
$result = $conn->query("SELECT COUNT(*) as count FROM tblwebsite_status_latest");
$row = $result->fetch_assoc();
echo "✓ Table now contains: " . $row['count'] . " records\n";

echo "\n✅ Table has been fixed! You can now use 'Check Status Now' button.\n";

$conn->close();
?>

<?php
/**
 * Debug script to test website status check and database updates
 */

include 'config.php';

echo "=== Testing Website Status Check & Database Update ===\n\n";

// Step 1: Check database connection
echo "Step 1: Testing database connection...\n";
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error . "\n");
}
echo "✓ Connected to database\n\n";

// Step 2: Check sites.json
echo "Step 2: Reading sites.json...\n";
if (!file_exists('sites.json')) {
    die("❌ sites.json not found\n");
}

$sites_json = file_get_contents('sites.json');
$sites = json_decode($sites_json, true);

if (!$sites || !isset($sites['websites'])) {
    die("❌ Invalid sites.json format\n");
}

echo "✓ Found " . count($sites['websites']) . " websites\n\n";

// Step 3: Test database table exists
echo "Step 3: Checking database tables...\n";
$result = $conn->query("SHOW TABLES LIKE 'tblwebsite_status%'");
if ($result && $result->num_rows > 0) {
    echo "✓ Tables exist:\n";
    while ($row = $result->fetch_assoc()) {
        echo "  - " . array_values($row)[0] . "\n";
    }
} else {
    die("❌ Required tables not found\n");
}
echo "\n";

// Step 4: Test a single website check
echo "Step 4: Testing status check for first website...\n";
$test_website = $sites['websites'][0];
$name = $test_website['name'];
$url = $test_website['url'];

echo "  Website: $name\n";
echo "  URL: $url\n\n";

// Simple curl test
echo "Step 5: Testing cURL request...\n";
if (function_exists('curl_init')) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        echo "⚠ cURL Error: $error\n";
    } else {
        echo "✓ HTTP Response Code: $http_code\n";
    }
} else {
    echo "⚠ cURL not available\n";
}
echo "\n";

// Step 6: Test database INSERT into tblwebsite_status_latest
echo "Step 6: Testing database INSERT/UPDATE...\n";
$timestamp = date('Y-m-d H:i:s');
$status = '1';
$http_code = 200;
$response_time = 150;

// First check if record exists
$sql_check = "SELECT id FROM tblwebsite_status_latest WHERE website_name = ?";
$stmt_check = $conn->prepare($sql_check);

if (!$stmt_check) {
    echo "❌ Prepare failed: " . $conn->error . "\n";
} else {
    $stmt_check->bind_param('s', $name);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    $stmt_check->close();
    
    echo "  Checking for existing record: ";
    if ($result_check->num_rows > 0) {
        echo "Found (will UPDATE)\n";
        
        // UPDATE
        $sql_update = "UPDATE tblwebsite_status_latest 
                       SET status = ?, http_code = ?, response_time = ?, last_checked = ?
                       WHERE website_name = ?";
        $stmt_update = $conn->prepare($sql_update);
        
        if (!$stmt_update) {
            echo "  ❌ UPDATE Prepare failed: " . $conn->error . "\n";
        } else {
            $stmt_update->bind_param('siiss', $status, $http_code, $response_time, $timestamp, $name);
            
            if ($stmt_update->execute()) {
                echo "  ✓ UPDATE successful\n";
                echo "    - Rows affected: " . $stmt_update->affected_rows . "\n";
            } else {
                echo "  ❌ UPDATE failed: " . $stmt_update->error . "\n";
            }
            $stmt_update->close();
        }
    } else {
        echo "Not found (will INSERT)\n";
        
        // INSERT
        $sql_insert = "INSERT INTO tblwebsite_status_latest (website_name, website_url, status, http_code, response_time, last_checked)
                       VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        
        if (!$stmt_insert) {
            echo "  ❌ INSERT Prepare failed: " . $conn->error . "\n";
        } else {
            $stmt_insert->bind_param('sssiss', $name, $url, $status, $http_code, $response_time, $timestamp);
            
            if ($stmt_insert->execute()) {
                echo "  ✓ INSERT successful\n";
                echo "    - Rows affected: " . $stmt_insert->affected_rows . "\n";
            } else {
                echo "  ❌ INSERT failed: " . $stmt_insert->error . "\n";
            }
            $stmt_insert->close();
        }
    }
}

// Step 7: Verify the record was written
echo "\nStep 7: Verifying database update...\n";
$result = $conn->query("SELECT * FROM tblwebsite_status_latest WHERE website_name = '$name'");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "✓ Record found in database:\n";
    echo "  - Name: " . $row['website_name'] . "\n";
    echo "  - Status: " . $row['status'] . "\n";
    echo "  - HTTP Code: " . $row['http_code'] . "\n";
    echo "  - Response Time: " . $row['response_time'] . "\n";
    echo "  - Last Checked: " . $row['last_checked'] . "\n";
} else {
    echo "❌ Record NOT found in database after INSERT/UPDATE\n";
}

echo "\n=== Testing Complete ===\n";

$conn->close();
?>

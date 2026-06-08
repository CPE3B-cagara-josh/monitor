<?php
echo "=== Testing Database Connection ===\n\n";

// Test 1: Check config.php
echo "Test 1: Checking config.php...\n";
if (file_exists('config.php')) {
    echo "✓ config.php exists\n";
    include 'config.php';
    if (isset($conn)) {
        echo "✓ Database connection object created\n";
    } else {
        echo "❌ \$conn variable not found\n";
    }
} else {
    echo "❌ config.php not found\n";
    exit(1);
}

// Test 2: Check database connection
echo "\nTest 2: Testing database connection...\n";
if ($conn->connect_error) {
    echo "❌ Connection failed: " . $conn->connect_error . "\n";
    exit(1);
} else {
    echo "✓ Database connected successfully\n";
}

// Test 3: Check if tables exist
echo "\nTest 3: Checking database tables...\n";
$tables_to_check = ['tblwebsite_status', 'tblwebsite_status_latest'];
foreach ($tables_to_check as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result && $result->num_rows > 0) {
        echo "✓ Table '$table' exists\n";
        
        // Count rows in table
        $count_result = $conn->query("SELECT COUNT(*) as cnt FROM $table");
        if ($count_result) {
            $row = $count_result->fetch_assoc();
            echo "  └─ Contains " . $row['cnt'] . " rows\n";
        }
    } else {
        echo "❌ Table '$table' NOT found\n";
    }
}

// Test 4: Check sites.json
echo "\nTest 4: Checking sites.json...\n";
if (file_exists('sites.json')) {
    $sites = json_decode(file_get_contents('sites.json'), true);
    if ($sites && isset($sites['websites'])) {
        echo "✓ sites.json valid - " . count($sites['websites']) . " websites configured\n";
    } else {
        echo "❌ sites.json format invalid\n";
    }
} else {
    echo "❌ sites.json not found\n";
}

// Test 5: Check PHP extensions
echo "\nTest 5: Checking PHP extensions...\n";
$extensions = ['curl', 'json', 'mysqli'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✓ Extension '$ext' loaded\n";
    } else {
        echo "❌ Extension '$ext' NOT loaded\n";
    }
}

echo "\n=== Diagnostics Complete ===\n";
$conn->close();
?>

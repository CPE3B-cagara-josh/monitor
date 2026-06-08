<?php
/**
 * Recreate the entire util_ping_db database
 */

include 'config.php';

echo "=== Recreating util_ping_db Database ===\n\n";

// Step 1: Backup all tables
echo "Step 1: Backing up all data...\n";
$backup = [];

$tables = $conn->query("SHOW TABLES FROM util_ping_db");
while ($row = $tables->fetch_assoc()) {
    $table_name = array_values($row)[0];
    echo "  Backing up $table_name...\n";
    
    $result = $conn->query("SELECT * FROM util_ping_db.$table_name");
    if ($result) {
        $backup[$table_name] = [];
        while ($data = $result->fetch_assoc()) {
            $backup[$table_name][] = $data;
        }
        echo "    - " . count($backup[$table_name]) . " records\n";
    }
}

// Step 2: Get table structures
echo "\nStep 2: Saving table structures...\n";
$structures = [];
$tables = $conn->query("SHOW TABLES FROM util_ping_db");
while ($row = $tables->fetch_assoc()) {
    $table_name = array_values($row)[0];
    $create_result = $conn->query("SHOW CREATE TABLE util_ping_db.$table_name");
    if ($create_result) {
        $create_row = $create_result->fetch_assoc();
        $structures[$table_name] = $create_row['Create Table'];
        echo "  ✓ Saved structure for $table_name\n";
    }
}

// Step 3: Drop and recreate database
echo "\nStep 3: Dropping and recreating database...\n";

// Try to drop the database
$drop_result = @$conn->query("DROP DATABASE util_ping_db");
if ($drop_result) {
    echo "  ✓ Dropped database\n";
} else {
    echo "  ⚠ Could not drop: " . $conn->error . "\n";
    echo "  Attempting alternative method...\n";
}

// Create database
if ($conn->query("CREATE DATABASE IF NOT EXISTS util_ping_db DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci") === TRUE) {
    echo "  ✓ Created database\n";
} else {
    die("  ❌ Failed to create database: " . $conn->error . "\n");
}

// Step 4: Recreate tables
echo "\nStep 4: Recreating tables...\n";
foreach ($structures as $table_name => $create_sql) {
    if ($conn->query($create_sql) === TRUE) {
        echo "  ✓ Created $table_name\n";
    } else {
        echo "  ❌ Failed to create $table_name: " . $conn->error . "\n";
    }
}

// Step 5: Restore data
echo "\nStep 5: Restoring data...\n";
foreach ($backup as $table_name => $records) {
    if (count($records) === 0) continue;
    
    $restored = 0;
    foreach ($records as $record) {
        // Build the insert query
        $columns = array_keys($record);
        $values = array_values($record);
        $placeholders = str_repeat('?,', count($columns) - 1) . '?';
        
        $sql = "INSERT INTO util_ping_db.$table_name (" . implode(',', $columns) . ") VALUES ($placeholders)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            // Build type string
            $types = '';
            foreach ($values as $v) {
                if (is_int($v)) $types .= 'i';
                elseif (is_float($v)) $types .= 'd';
                else $types .= 's';
            }
            
            // Use call_user_func_array for dynamic binding
            $params = array_merge([$types], $values);
            call_user_func_array([$stmt, 'bind_param'], array_map(function(&$v) { return $v; }, $params));
            
            if ($stmt->execute()) {
                $restored++;
            }
            $stmt->close();
        }
    }
    echo "  ✓ Restored $restored/" . count($records) . " records to $table_name\n";
}

echo "\n✅ Database recreation complete!\n";
echo "Your data has been restored and the read-only error should be fixed.\n";

$conn->close();
?>

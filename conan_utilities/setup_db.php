<?php
include '../conan/config.php';

$sql_file = file_get_contents('database_setup.sql');

// Split by semicolon and execute each statement
$statements = array_filter(array_map('trim', explode(';', $sql_file)));

foreach ($statements as $sql) {
    if (empty($sql)) continue;
    
    if ($conn->multi_query($sql . ";")) {
        echo "✓ Executed query\n";
        // Consume all results
        do {
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->more_results() && $conn->next_result());
    } else {
        echo "✗ Error: " . $conn->error . "\n";
    }
}

echo "\n✓ Database tables created successfully!\n";
$conn->close();
?>

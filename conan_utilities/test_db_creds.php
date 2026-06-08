<?php
// Test different credential combinations

$test_creds = [
    ['localhost', 'root', '@tsdapp2023', 'util_ping_db'],
    ['localhost', 'root', '', 'util_ping_db'],
    ['127.0.0.1', 'root', '@tsdapp2023', 'util_ping_db'],
    ['127.0.0.1', 'root', '', 'util_ping_db'],
];

echo "Testing MySQL credentials...\n\n";

foreach ($test_creds as $cred) {
    [$server, $user, $pass, $db] = $cred;
    $conn = @new mysqli($server, $user, $pass, $db);
    
    if (!$conn->connect_error) {
        echo "✓ SUCCESS!\n";
        echo "  Server: $server\n";
        echo "  User: $user\n";
        echo "  Password: " . ($pass ? "***" : "(empty)") . "\n";
        echo "  Database: $db\n";
        $conn->close();
        exit(0);
    } else {
        echo "✗ Failed: $server, $user, " . ($pass ? "***" : "(empty)") . "\n";
    }
}

echo "\n✗ No working credentials found!\n";
?>

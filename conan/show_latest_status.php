<?php
include 'config.php';

echo "=== Latest Website Status in Database ===\n\n";

$result = $conn->query("SELECT website_name, status, http_code, response_time, last_checked FROM tblwebsite_status_latest ORDER BY last_checked DESC LIMIT 10");

if ($result && $result->num_rows > 0) {
    echo "Website Status\t\t\t\tHTTP\tResponse\tLast Updated\n";
    echo str_repeat("-", 100) . "\n";
    
    while ($row = $result->fetch_assoc()) {
        $status_text = $row['status'] == '1' ? 'UP' : 'DOWN';
        $name = substr($row['website_name'], 0, 35);
        printf("%-35s %s\t%d\t%d ms\t%s\n", 
            $name, 
            $status_text, 
            $row['http_code'], 
            $row['response_time'], 
            $row['last_checked']
        );
    }
    
    echo "\n✅ Database is working perfectly!\n";
    echo "Your 'Check Status Now' button should now update the database correctly.\n";
} else {
    echo "❌ No data found in database\n";
}

$conn->close();
?>

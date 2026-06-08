<?php
echo "=== Testing API Trigger Check ===\n\n";

// Simulate API call
echo "Test: Running check_all_websites_db.php...\n\n";

include 'config.php';

// Check internet first (same as check_all_websites_db.php does)
function has_internet() {
    $dns_servers = ['8.8.8.8', '1.1.1.1', 'google.com'];
    
    foreach ($dns_servers as $server) {
        $socket = @fsockopen($server, 53, $errno, $errstr, 2);
        if ($socket) {
            fclose($socket);
            return true;
        }
    }
    return false;
}

if (!has_internet()) {
    echo "⚠️  No internet connectivity detected.\n";
    echo "The script will skip website checking when there's no internet.\n";
    exit(0);
}

echo "✓ Internet connectivity detected\n\n";

// Load websites
$sites_json = file_get_contents('sites.json');
$sites = json_decode($sites_json, true);

if (!$sites || !isset($sites['websites'])) {
    die("❌ Error reading sites.json\n");
}

$websites = $sites['websites'];
echo "Loaded " . count($websites) . " websites from sites.json\n\n";

// Test checking first website
echo "Testing first website check:\n";
$test_site = $websites[0];
echo "URL: " . $test_site['url'] . "\n";

// Simple test with cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $test_site['url']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $http_code\n";
echo "cURL Error: " . ($error ?: "None") . "\n";

if ($http_code >= 200 && $http_code < 400) {
    echo "✓ Website is UP\n";
} else {
    echo "❌ Website is DOWN or unreachable\n";
}

echo "\n=== Test Complete ===\n";
?>

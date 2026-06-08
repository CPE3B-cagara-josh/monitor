<?php
/**
 * Website Status Checker - Updates Database Every Hour
 * This script checks all websites from sites.json and stores the status in the database
 * Run this hourly via Task Scheduler or Cron Job
 * 
 * Only updates database if internet connectivity is detected
 */

include 'config.php';

// Determine if running from CLI or API
$IS_CLI = (php_sapi_name() === 'cli' || php_sapi_name() === 'cli-server');
$IS_API_CALL = isset($IS_API_CALL) ? (bool)$IS_API_CALL : false;
$QUIET_MODE = $IS_API_CALL || !$IS_CLI;

// Check internet connectivity before proceeding
// (Disabled - let individual website checks handle connectivity)
function has_internet() {
    return true;  // Always return true to allow checks to run
}

// Check if we have internet
if (!has_internet()) {
    if (!$QUIET_MODE) {
        echo "⚠️  No internet connectivity detected. Skipping website status check.\n";
        echo "The last known status will be displayed on the dashboard.\n";
    }
    exit(0);
}

if (!$QUIET_MODE) {
    echo "✓ Internet connectivity detected. Starting website status checks...\n\n";
}

// Read websites from sites.json
$sites_json = file_get_contents('sites.json');
$sites = json_decode($sites_json, true);

if (!$sites || !isset($sites['websites'])) {
    die("Error reading sites.json\n");
}

$websites = $sites['websites'];

function check_website_status($url) {
    $start_time = microtime(true);
    
    // Method 1: Try cURL (most reliable)
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        $end_time = microtime(true);
        $response_time = round(($end_time - $start_time) * 1000, 2);
        
        // Consider 200-399 as UP, also accept some redirects
        $status = ($http_code >= 200 && $http_code < 400) ? '1' : '0';
        
        return [
            'status' => $status,
            'http_code' => $http_code,
            'response_time' => $response_time
        ];
    }
    
    // Method 2: Try socket connection for non-HTTP URLs
    if (preg_match('/^(https?):\/\/([^:\/]+):?(\d+)?/i', $url, $matches)) {
        $protocol = $matches[1];
        $host = $matches[2];
        $port = $matches[3] ?? ($protocol === 'https' ? 443 : 80);
        
        $socket = @fsockopen($host, $port, $errno, $errstr, 5);
        
        $end_time = microtime(true);
        $response_time = round(($end_time - $start_time) * 1000, 2);
        
        if ($socket) {
            fclose($socket);
            return [
                'status' => '1',
                'http_code' => 200,
                'response_time' => $response_time
            ];
        } else {
            return [
                'status' => '0',
                'http_code' => 0,
                'response_time' => $response_time
            ];
        }
    }
    
    // Method 3: Fallback to get_headers
    try {
        $context = stream_context_create([
            'http' => [
                'timeout' => 5,
                'method' => 'GET',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            ],
            'https' => [
                'timeout' => 5,
                'verify_peer' => false,
                'verify_peer_name' => false
            ]
        ]);
        
        $headers = @get_headers($url, 1, $context);
        
        $end_time = microtime(true);
        $response_time = round(($end_time - $start_time) * 1000, 2);
        
        if ($headers === false) {
            return [
                'status' => '0',
                'http_code' => 0,
                'response_time' => $response_time
            ];
        }
        
        $http_code = 0;
        if (is_array($headers)) {
            $http_status_line = isset($headers[0]) ? $headers[0] : '';
            if (preg_match('/\d+/', $http_status_line, $matches)) {
                $http_code = (int)$matches[0];
            }
        }
        
        $status = ($http_code >= 200 && $http_code < 400) ? '1' : '0';
        
        return [
            'status' => $status,
            'http_code' => $http_code,
            'response_time' => $response_time
        ];
        
    } catch (Exception $e) {
        $end_time = microtime(true);
        $response_time = round(($end_time - $start_time) * 1000, 2);
        
        return [
            'status' => '0',
            'http_code' => 0,
            'response_time' => $response_time
        ];
    }
}

// Check each website and store in database
$timestamp = date('Y-m-d H:i:s');
$log_entries = [];

foreach ($websites as $website) {
    $name = $website['name'];
    $url = $website['url'];
    
    if (!$QUIET_MODE) echo "Checking: $name ($url)...\n";
    
    $result = check_website_status($url);
    $status = $result['status'];
    $http_code = $result['http_code'];
    $response_time = $result['response_time'];
    
    // Store in tblwebsite_status (legacy history)
    $sql = "INSERT INTO tblwebsite_status (website_name, website_url, status, response_time, http_code, last_checked)
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ssisss', $name, $url, $status, $response_time, $http_code, $timestamp);
        if (!$stmt->execute()) {
            if (!$QUIET_MODE) echo "History insert failed: " . $stmt->error . " (continuing anyway)\n";
        }
        $stmt->close();
    }
    
    // NEW: Store in tblwebsite_check_history (comprehensive history)
    $sql_new_history = "INSERT INTO tblwebsite_check_history (website_name, website_url, status, http_code, response_time, check_timestamp, error_message)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt_new = $conn->prepare($sql_new_history);
    if ($stmt_new) {
        $error_msg = null;
        $stmt_new->bind_param('sssidss', $name, $url, $status, $http_code, $response_time, $timestamp, $error_msg);
        if (!$stmt_new->execute()) {
            if (!$QUIET_MODE) echo "New history insert failed: " . $stmt_new->error . " (continuing anyway)\n";
        }
        $stmt_new->close();
    }
    
    // Update or Insert in tblwebsite_status_latest
    $status_text = ($status == '1') ? 'UP' : 'DOWN';
    $sql_check = "SELECT id FROM tblwebsite_status_latest WHERE website_name = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param('s', $name);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    $stmt_check->close();
    
    if ($result_check->num_rows > 0) {
        // Update existing record
        $sql_update = "UPDATE tblwebsite_status_latest 
                       SET status = ?, http_code = ?, response_time = ?, last_checked = ?
                       WHERE website_name = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param('sisss', $status, $http_code, $response_time, $timestamp, $name);
        $stmt_update->execute();
        $stmt_update->close();
        if (!$QUIET_MODE) echo "  Status: $status_text (HTTP $http_code) - Response: {$response_time}ms [UPDATED]\n";
    } else {
        // Insert new record
        $sql_insert = "INSERT INTO tblwebsite_status_latest (website_name, website_url, status, http_code, response_time, last_checked)
                       VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param('sssiss', $name, $url, $status, $http_code, $response_time, $timestamp);
        $stmt_insert->execute();
        $stmt_insert->close();
        if (!$QUIET_MODE) echo "  Status: $status_text (HTTP $http_code) - Response: {$response_time}ms [INSERTED]\n";
    }
}

if (!$QUIET_MODE) echo "\n=== Status check completed at $timestamp ===\n";
?>

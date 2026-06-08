<?php
/**
 * API endpoint to get latest website status from database
 * Used by the dashboard
 */

header('Content-Type: application/json');

include 'config.php';

try {
    $sql = "SELECT website_name, website_url, status, http_code, response_time, last_checked 
            FROM tblwebsite_status_latest 
            ORDER BY website_name ASC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception("Query error: " . $conn->error);
    }
    
    $websites = [];
    while ($row = $result->fetch_assoc()) {
        $websites[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'websites' => $websites,
        'count' => count($websites)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();
?>

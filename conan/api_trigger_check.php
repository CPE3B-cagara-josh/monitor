<?php
/**
 * API endpoint to manually trigger website status check
 * Can be called from the dashboard or via command line
 */

header('Content-Type: application/json');

try {
    // Read and execute the check script directly
    $script_path = dirname(__FILE__) . '/check_all_websites_db.php';
    
    if (!file_exists($script_path)) {
        throw new Exception('Check script not found');
    }
    
    // Set flag to suppress output when called from API
    $IS_API_CALL = true;
    
    // Include the check script directly to avoid shell_exec issues
    ob_start();
    include $script_path;
    $output = ob_get_clean();
    
    echo json_encode([
        'success' => true,
        'message' => 'Website status check completed successfully',
        'websites_checked' => true
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>

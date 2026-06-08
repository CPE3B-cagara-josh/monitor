<?php
header('Content-Type: application/json');

// DB connection settings
$mysqli = new mysqli("localhost", "root", "", "server_monitor");

// Handle connection error
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Get IP from URL
$ip = $_GET['ip'] ?? '';
if (!$ip) {
    http_response_code(400);
    echo json_encode(["error" => "Missing IP parameter"]);
    exit;
}

// Query latest 15 records
$stmt = $mysqli->prepare("
    SELECT timestamp, cpu_percent, memory_percent
    FROM server_usage
    WHERE server_ip = ?
    ORDER BY timestamp DESC
    LIMIT 15
");
$stmt->bind_param("s", $ip);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

$stmt->close();
$mysqli->close();

echo json_encode(array_reverse($data)); // reverse to get oldest first
?>

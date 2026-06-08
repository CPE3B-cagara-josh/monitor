<?php
$mysqli = new mysqli("localhost", "root", "", "utilization");

if ($mysqli->connect_error) {
    die("DB Connection failed: " . $mysqli->connect_error);
}

$ip = $_POST['ip'] ?? '';
$cpu = $_POST['cpu'] ?? 0;
$mem = $_POST['memory'] ?? 0;

if ($ip && is_numeric($cpu) && is_numeric($mem)) {
    $stmt = $mysqli->prepare("INSERT INTO server_usage (server_ip, cpu_percent, memory_percent, timestamp) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sii", $ip, $cpu, $mem);
    $stmt->execute();
    $stmt->close();
    echo "OK";
} else {
    echo "Invalid input";
}

$mysqli->close();
?>

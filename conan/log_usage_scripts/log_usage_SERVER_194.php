<?php
$mysqli = new mysqli("localhost", "root", "@tsdapp2023", "utilization");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// CPU
$cpu = shell_exec('wmic cpu get loadpercentage /value');
preg_match('/LoadPercentage=(\d+)/', $cpu, $cpuMatch);
$cpuUsage = $cpuMatch[1] ?? 0;

// Memory
$mem = shell_exec('wmic OS get FreePhysicalMemory,TotalVisibleMemorySize /Value');
preg_match('/FreePhysicalMemory=(\d+)/', $mem, $free);
preg_match('/TotalVisibleMemorySize=(\d+)/', $mem, $total);

$freeMem = $free[1] ?? 0;
$totalMem = $total[1] ?? 1;
$usedMemPercent = round((1 - $freeMem / $totalMem) * 100);

// Hardcoded IP for this server
$ip = '172.16.30.194';

$stmt = $mysqli->prepare("INSERT INTO server_usage (server_ip, cpu_percent, memory_percent, timestamp) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("sii", $ip, $cpuUsage, $usedMemPercent);
$stmt->execute();
$stmt->close();
$mysqli->close();
?>

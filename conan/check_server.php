<?php
if (!isset($_GET['ip'])) {
    echo "DOWN";
    exit;
}

$ip = $_GET['ip'];
$port = isset($_GET['port']) ? (int)$_GET['port'] : null;

// If port is provided, use TCP socket check
if ($port) {
    $connection = @fsockopen($ip, $port, $errno, $errstr, 1); // 1 second timeout
    if ($connection) {
        fclose($connection);
        echo "UP";
    } else {
        echo "DOWN";
    }
} else {
    // No port: use ping
    $os = strtoupper(substr(PHP_OS, 0, 3));
    if ($os === 'WIN') {
        $cmd = "ping -n 1 -w 500 $ip";
    } else {
        $cmd = "ping -c 1 -W 1 $ip";
    }

    exec($cmd, $output, $status);
    if ($status === 0) {
        echo "UP";
    } else {
        echo "DOWN";
    }
}
?>

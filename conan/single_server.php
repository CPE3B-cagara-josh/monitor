<?php
date_default_timezone_set('Asia/Manila');

// Enable error logging
ini_set('log_errors', 1);
ini_set('error_log', 'C:\xampp\ping\conan\error_log.txt');

$conn = new mysqli("localhost", "root", "", "serverping_db");
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$servers = ["EPOD SERVER" => "172.16.29.90"];
$current_time = date('Y-m-d H:i:s');
?>


        <?php
        foreach ($servers as $location => $ip) {
            exec("ping -n 1 " . $ip, $output, $status);
            $status_value = ($status == 0) ? 1 : 0;
            $status_text = ($status == 0) ? "Success" : "Failed";

            $stmt = $conn->prepare("INSERT INTO pingserver (server_location, ip_address, status, last_checked) 
                                    VALUES (?, ?, ?, ?) 
                                    ON DUPLICATE KEY UPDATE status = VALUES(status), last_checked = VALUES(last_checked)");
            $stmt->bind_param("ssis", $location, $ip, $status_value, $current_time);
            $stmt->execute();
            $stmt->close();

            echo "<tr>
                    <td>$location</td>
                    <td>$ip</td>
                    <td>$status_text</td>
                    <td>$current_time</td>
                  </tr>";
        }
        ?>

    </table>

</body>
</html>

<?php
$conn->close();
?>
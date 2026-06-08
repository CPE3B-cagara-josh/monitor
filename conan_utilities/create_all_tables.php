<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "util_ping_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

echo "=== Creating All Necessary Tables with MyISAM ===\n\n";

$tables = [
    "tblwebsite_status" => "CREATE TABLE IF NOT EXISTS tblwebsite_status (
      id int(100) NOT NULL AUTO_INCREMENT,
      website_name varchar(200) NOT NULL,
      website_url varchar(500) NOT NULL,
      status varchar(10) NOT NULL COMMENT '1=UP, 0=DOWN',
      response_time int(11) DEFAULT NULL,
      http_code int(11) DEFAULT NULL,
      last_checked datetime NOT NULL,
      created_at timestamp DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      KEY idx_website_name (website_name),
      KEY idx_last_checked (last_checked)
    ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4",
    
    "tblwebsite_status_latest" => "CREATE TABLE IF NOT EXISTS tblwebsite_status_latest (
      id int(100) NOT NULL AUTO_INCREMENT,
      website_name varchar(200) NOT NULL UNIQUE,
      website_url varchar(500) NOT NULL,
      status varchar(10) NOT NULL COMMENT '1=UP, 0=DOWN',
      response_time int(11) DEFAULT NULL,
      http_code int(11) DEFAULT NULL,
      last_checked datetime NOT NULL,
      updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      KEY idx_website_name (website_name)
    ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4",
    
    "tblserver" => "CREATE TABLE IF NOT EXISTS tblserver (
      id int(100) NOT NULL AUTO_INCREMENT,
      server_name varchar(200) NOT NULL UNIQUE,
      server_ip varchar(50) NOT NULL,
      status varchar(10) NOT NULL COMMENT '1=UP, 0=DOWN',
      response_time int(11) DEFAULT NULL,
      last_checked datetime NOT NULL,
      created_at timestamp DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (id)
    ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4"
];

foreach ($tables as $name => $sql) {
    echo "Creating $name... ";
    if ($conn->query($sql) === TRUE) {
        echo "✅\n";
    } else {
        echo "❌ " . $conn->error . "\n";
    }
}

echo "\n✅ All tables created successfully!\n";
echo "Database is ready for use.\n";

$conn->close();
?>

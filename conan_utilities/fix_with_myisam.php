<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "util_ping_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

echo "=== Creating Tables with MyISAM Engine ===\n\n";

// Try MyISAM
echo "Creating tblwebsite_status_latest with MyISAM...\n";
$sql = "CREATE TABLE IF NOT EXISTS tblwebsite_status_latest (
  id int(100) NOT NULL AUTO_INCREMENT,
  website_name varchar(200) NOT NULL UNIQUE,
  website_url varchar(500) NOT NULL,
  status varchar(10) NOT NULL COMMENT '1=UP, 0=DOWN',
  response_time int(11) DEFAULT NULL,
  http_code int(11) DEFAULT NULL,
  last_checked datetime NOT NULL,
  PRIMARY KEY (id),
  KEY idx_website_name (website_name)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table created with MyISAM\n\n";
} else {
    echo "❌ Failed: " . $conn->error . "\n";
    echo "\nTrying with InnoDB and different options...\n\n";
    
    $sql = "CREATE TABLE IF NOT EXISTS tblwebsite_status_latest (
      id int(100) NOT NULL AUTO_INCREMENT,
      website_name varchar(200) NOT NULL,
      website_url varchar(500) NOT NULL,
      status varchar(10) NOT NULL,
      response_time int(11),
      http_code int(11),
      last_checked datetime NOT NULL,
      PRIMARY KEY (id)
    ) ENGINE=InnoDB";
    
    if ($conn->query($sql) === TRUE) {
        echo "✅ Simplified table created\n\n";
    } else {
        echo "❌ Still failed: " . $conn->error . "\n";
        $conn->close();
        exit(1);
    }
}

// Test operations
echo "Testing INSERT...\n";
$stmt = $conn->prepare("INSERT INTO tblwebsite_status_latest (website_name, website_url, status, http_code, response_time, last_checked) VALUES (?,?,?,?,?,?)");
$name = "Lorenzo Shipping";
$url = "https://www.lorenzoshipping.com";
$status = "1";
$code = 200;
$time = 150;
$checked = date('Y-m-d H:i:s');

$stmt->bind_param('sssiss', $name, $url, $status, $code, $time, $checked);

if ($stmt->execute()) {
    echo "✅ INSERT successful\n\n";
} else {
    echo "❌ INSERT failed: " . $stmt->error . "\n\n";
}
$stmt->close();

// Test UPDATE
echo "Testing UPDATE...\n";
$stmt = $conn->prepare("UPDATE tblwebsite_status_latest SET status = ?, http_code = ? WHERE website_name = ?");
$new_status = "0";
$new_code = 500;
$stmt->bind_param('sis', $new_status, $new_code, $name);

if ($stmt->execute()) {
    echo "✅ UPDATE successful\n\n";
} else {
    echo "❌ UPDATE failed: " . $stmt->error . "\n\n";
}
$stmt->close();

echo "✅ Database is now ready for use!\n";

$conn->close();
?>

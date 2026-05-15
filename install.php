<?php
// Simple installer: creates database and tables, and a default admin user
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';

$conn = new mysqli($dbHost, $dbUser, $dbPass);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS complaint_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!$conn->query($sql)) {
    die('Error creating database: ' . $conn->error);
}

$conn->select_db('complaint_system');

// Create tables
$queries = [];
$queries[] = "CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

$queries[] = "CREATE TABLE IF NOT EXISTS police (
  id INT AUTO_INCREMENT PRIMARY KEY,
  station_number VARCHAR(50),
  area VARCHAR(255),
  officer_name VARCHAR(255),
  mobile VARCHAR(50),
  email VARCHAR(255),
  username VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

$queries[] = "CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

$queries[] = "CREATE TABLE IF NOT EXISTS complaints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  description TEXT,
  status ENUM('Pending','In Progress','Resolved') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  assigned_police_id INT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (assigned_police_id) REFERENCES police(id) ON DELETE SET NULL
) ENGINE=InnoDB;";

$queries[] = "CREATE TABLE IF NOT EXISTS guardians (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  mobile VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;";

foreach ($queries as $q) {
  if (!$conn->query($q)) {
    die('Error creating tables: ' . $conn->error);
  }
}

// Insert default admin if not exists
$stmt = $conn->prepare('SELECT id FROM admins WHERE username = ?');
$defaultAdmin = 'admin';
$stmt->bind_param('s', $defaultAdmin);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows == 0) {
  $stmt->close();
  $pass = password_hash('admin123', PASSWORD_DEFAULT);
  $ins = $conn->prepare('INSERT INTO admins (username, password) VALUES (?, ?)');
  $ins->bind_param('ss', $defaultAdmin, $pass);
  if (!$ins->execute()) {
    die('Error creating default admin: ' . $conn->error);
  }
  $ins->close();
} else {
  $stmt->close();
}

echo "<h2>Installation complete.</h2>";
echo "<p>Default admin created — <strong>username</strong>: admin , <strong>password</strong>: admin123</p>";
echo "<p>Now delete <code>install.php</code> for security and open <a href='index.php'>Home</a>.</p>";
?>

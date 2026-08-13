<?php
$mysqli = new mysqli("localhost", "root", "root", "pos_kopi");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    display_name VARCHAR(100) NOT NULL
)";
$mysqli->query($sql);

// Add cashier_name to transactions if not exists
$checkColumn = $mysqli->query("SHOW COLUMNS FROM transactions LIKE 'cashier_name'");
if($checkColumn->num_rows == 0) {
    $mysqli->query("ALTER TABLE transactions ADD COLUMN cashier_name VARCHAR(100) DEFAULT 'System'");
}

// Hash password
$password = password_hash("password123", PASSWORD_DEFAULT);

// Insert users if they don't exist
$sql_insert = "INSERT IGNORE INTO users (username, password, display_name) VALUES 
('ipul', '$password', 'Ipul (Admin)'),
('kasir1', '$password', 'Kasir Utama')";
$mysqli->query($sql_insert);

echo "Database seeded successfully.\n";
$mysqli->close();

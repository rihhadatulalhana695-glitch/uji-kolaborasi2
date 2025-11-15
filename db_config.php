<?php
// Database configuration
$host = 'localhost';
$user = 'root'; // Default XAMPP MySQL user
$password = ''; // Default XAMPP MySQL password (empty)
$database = 'absensi_guru';

// Create connection
$conn = new mysqli($host, $user, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $database";
if ($conn->query($sql_create_db) === TRUE) {
    // Select the database
    $conn->select_db($database);

    // Create table absensi if not exists
    $sql_create_table_absensi = "CREATE TABLE IF NOT EXISTS absensi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_guru VARCHAR(255) NOT NULL,
        status_absen VARCHAR(50) NOT NULL,
        tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    if ($conn->query($sql_create_table_absensi) === TRUE) {
        // Table absensi created or already exists
    } else {
        echo "Error creating absensi table: " . $conn->error;
    }

    // Create table users if not exists
    $sql_create_table_users = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL
    )";

    if ($conn->query($sql_create_table_users) === TRUE) {
        // Insert default user if not exists
        $default_username = 'admin';
        $default_password = password_hash('password', PASSWORD_DEFAULT);

        $sql_check_user = "SELECT id FROM users WHERE username = '$default_username'";
        $result_check = $conn->query($sql_check_user);

        if ($result_check->num_rows == 0) {
            $sql_insert_user = "INSERT INTO users (username, password) VALUES ('$default_username', '$default_password')";
            if ($conn->query($sql_insert_user) === TRUE) {
                // User inserted
            } else {
                echo "Error inserting default user: " . $conn->error;
            }
        }
    } else {
        echo "Error creating users table: " . $conn->error;
    }
} else {
    echo "Error creating database: " . $conn->error;
}
?>

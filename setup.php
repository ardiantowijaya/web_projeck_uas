<?php
include 'config/koneksi.php';

// Create database if not exists
$sql_create_db = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if (mysqli_query($conn, $sql_create_db)) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "<br>";
}

// Select database
mysqli_select_db($conn, DB_NAME);

// Create users table
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql_users)) {
    echo "Users table created successfully<br>";
} else {
    echo "Error creating users table: " . mysqli_error($conn) . "<br>";
}

// Add phone column to existing users table if it doesn't exist
$sql_add_phone = "ALTER TABLE users ADD COLUMN IF NOT EXISTS phone VARCHAR(20) AFTER email";
if (mysqli_query($conn, $sql_add_phone)) {
    echo "Phone column added to users table<br>";
} else {
    echo "Error adding phone column: " . mysqli_error($conn) . "<br>";
}

// Add email verification column to existing users table if it doesn't exist
$sql_add_email_verified = "ALTER TABLE users ADD COLUMN IF NOT EXISTS email_verified TINYINT(1) DEFAULT 0 AFTER role";

if (mysqli_query($conn, $sql_add_email_verified)) {
    echo "Email verified column added to users table<br>";
} else {
    echo "Error adding email verified column: " . mysqli_error($conn) . "<br>";
}

// Add verification token column to existing users table if it doesn't exist
$sql_add_verification_token = "ALTER TABLE users ADD COLUMN IF NOT EXISTS verification_token VARCHAR(255) AFTER email_verified";

if (mysqli_query($conn, $sql_add_verification_token)) {
    echo "Verification token column added to users table<br>";
} else {
    echo "Error adding verification token column: " . mysqli_error($conn) . "<br>";
}

// Add password reset columns to existing users table if they don't exist
$sql_add_reset_token = "ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token VARCHAR(255) AFTER password";
$sql_add_reset_expires = "ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_expires DATETIME AFTER reset_token";

if (mysqli_query($conn, $sql_add_reset_token)) {
    echo "Reset token column added to users table<br>";
} else {
    echo "Error adding reset token column: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $sql_add_reset_expires)) {
    echo "Reset expires column added to users table<br>";
} else {
    echo "Error adding reset expires column: " . mysqli_error($conn) . "<br>";
}

// Create lapangan table
$sql_lapangan = "CREATE TABLE IF NOT EXISTS lapangan (
    id_lapangan INT AUTO_INCREMENT PRIMARY KEY,
    nama_lapangan VARCHAR(100) NOT NULL,
    jenis VARCHAR(50) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    status ENUM('Aktif', 'Tutup') DEFAULT 'Aktif'
)";

if (mysqli_query($conn, $sql_lapangan)) {
    echo "Lapangan table created successfully<br>";
} else {
    echo "Error creating lapangan table: " . mysqli_error($conn) . "<br>";
}

// Create reservasi table
$sql_reservasi = "CREATE TABLE IF NOT EXISTS reservasi (
    id_reservasi INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_lapangan INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Dikonfirmasi', 'Ditolak') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id),
    FOREIGN KEY (id_lapangan) REFERENCES lapangan(id_lapangan)
)";

if (mysqli_query($conn, $sql_reservasi)) {
    echo "Reservasi table created successfully<br>";
} else {
    echo "Error creating reservasi table: " . mysqli_error($conn) . "<br>";
}

// Create activity_log table
$sql_activity_log = "CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)";

if (mysqli_query($conn, $sql_activity_log)) {
    echo "Activity log table created successfully<br>";
} else {
    echo "Error creating activity log table: " . mysqli_error($conn) . "<br>";
}

// Insert default admin user
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$sql_insert_admin = "INSERT IGNORE INTO users (nama, email, password, role, email_verified) VALUES ('Admin', 'admin@example.com', '$admin_password', 'admin', 1)";

if (mysqli_query($conn, $sql_insert_admin)) {
    echo "Default admin user inserted successfully<br>";
} else {
    echo "Error inserting admin user: " . mysqli_error($conn) . "<br>";
}

echo "Database setup completed!";

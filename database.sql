-- Database SQL untuk Aplikasi Reservasi Lapangan Olahraga
-- Gabungan dari semua perintah SQL yang diperlukan

-- Membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS reservasi_lapangan CHARACTER SET utf8 COLLATE utf8_general_ci;

-- Menggunakan database
USE reservasi_lapangan;

-- Membuat tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'user') DEFAULT 'user',
    email_verified TINYINT(1) DEFAULT 0,
    verification_token VARCHAR(64) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_email_verified (email_verified)
);

-- Membuat tabel lapangan
CREATE TABLE IF NOT EXISTS lapangan (
    id_lapangan INT AUTO_INCREMENT PRIMARY KEY,
    nama_lapangan VARCHAR(100) NOT NULL,
    jenis VARCHAR(50) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    status ENUM('Aktif', 'Tutup') DEFAULT 'Aktif',
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_jenis (jenis),
    INDEX idx_status (status)
);

-- Membuat tabel reservasi
CREATE TABLE IF NOT EXISTS reservasi (
    id_reservasi INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_lapangan INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    metode_pembayaran ENUM('DANA', 'OVO', 'GoPay', 'Transfer Bank', 'Cash') DEFAULT 'Cash',
    status ENUM('Pending', 'Dikonfirmasi', 'Ditolak') DEFAULT 'Pending',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_lapangan) REFERENCES lapangan(id_lapangan) ON DELETE CASCADE,
    INDEX idx_user (id_user),
    INDEX idx_lapangan (id_lapangan),
    INDEX idx_tanggal (tanggal),
    INDEX idx_status (status),
    UNIQUE KEY unique_booking (id_lapangan, tanggal, jam_mulai, jam_selesai)
);

-- Membuat tabel activity_log
CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Menyisipkan pengguna admin default
-- Password di-hash menggunakan password_hash('admin123', PASSWORD_DEFAULT)
INSERT IGNORE INTO users (nama, email, password, role, email_verified) VALUES ('Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

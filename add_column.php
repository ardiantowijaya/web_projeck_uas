<?php
include 'config/koneksi.php';

$query = "ALTER TABLE reservasi ADD COLUMN metode_pembayaran ENUM('DANA', 'OVO', 'GoPay', 'Transfer Bank', 'Cash') DEFAULT 'Cash' AFTER total_harga";

if (mysqli_query($conn, $query)) {
    echo 'Column metode_pembayaran added successfully';
} else {
    echo 'Error adding column: ' . mysqli_error($conn);
}

mysqli_close($conn);

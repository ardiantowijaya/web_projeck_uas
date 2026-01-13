<?php
include 'config/koneksi.php';

// Test manual booking insertion for today
$user_id = 1; // Admin user
$id_lapangan = 9; // Existing lapangan
$tanggal = '2024-12-19'; // Today's date
$jam_mulai = '14:00';
$jam_selesai = '15:00';
$total_harga = 50000;

$sql = "INSERT INTO reservasi (id_user, id_lapangan, tanggal, jam_mulai, jam_selesai, total_harga, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "iissds", $user_id, $id_lapangan, $tanggal, $jam_mulai, $jam_selesai, $total_harga);

if (mysqli_stmt_execute($stmt)) {
    echo "Today's booking inserted successfully. ID: " . mysqli_insert_id($conn);
} else {
    echo "Failed to insert booking: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

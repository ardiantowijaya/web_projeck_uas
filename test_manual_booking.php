<?php
include 'config/koneksi.php';

// Test manual booking insertion
$user_id = 1; // Assuming user ID 1 exists
$id_lapangan = 9; // Using the correct lapangan ID that exists
$tanggal = date('Y-m-d');
$jam_mulai = '10:00';
$jam_selesai = '11:00';
$total_harga = 50000;
$metode_pembayaran = 'Cash';

$sql = "INSERT INTO reservasi (id_user, id_lapangan, tanggal, jam_mulai, jam_selesai, total_harga, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "iissds", $user_id, $id_lapangan, $tanggal, $jam_mulai, $jam_selesai, $total_harga);

if (mysqli_stmt_execute($stmt)) {
    echo "Manual booking inserted successfully. ID: " . mysqli_insert_id($conn);
} else {
    echo "Failed to insert manual booking: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

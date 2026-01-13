<?php
include 'config/koneksi.php';

$query = 'SELECT COUNT(*) as count FROM reservasi';
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
echo 'Total reservations: ' . $row['count'] . PHP_EOL;

$query = 'SELECT r.*, u.nama as user_name, l.nama_lapangan FROM reservasi r JOIN users u ON r.id_user = u.id JOIN lapangan l ON r.id_lapangan = l.id_lapangan ORDER BY r.id_reservasi DESC LIMIT 5';
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    echo 'ID: ' . $row['id_reservasi'] . ', User: ' . $row['user_name'] . ', Lapangan: ' . $row['nama_lapangan'] . ', Status: ' . $row['status'] . ', Tanggal: ' . $row['tanggal'] . PHP_EOL;
}

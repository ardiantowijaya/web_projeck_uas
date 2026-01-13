<?php
include 'config/koneksi.php';

$query = 'SELECT id_lapangan, nama_lapangan, status FROM lapangan';
$result = mysqli_query($conn, $query);

echo "Available Fields:\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo 'ID: ' . $row['id_lapangan'] . ', Name: ' . $row['nama_lapangan'] . ', Status: ' . $row['status'] . "\n";
}

<?php
include 'config/koneksi.php';

$result = mysqli_query($conn, "SELECT id_lapangan, nama_lapangan, status FROM lapangan");
echo "Lapangan data:\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id_lapangan'] . ' - ' . $row['nama_lapangan'] . ' - ' . $row['status'] . "\n";
}

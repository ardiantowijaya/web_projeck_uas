<?php
include 'config/koneksi.php';

// Check if lapangan table has data
$query = "SELECT COUNT(*) as total FROM lapangan WHERE status = 'Aktif'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
echo "Total active fields: " . $row['total'] . "\n";

// Check if there are any reservations
$query2 = "SELECT COUNT(*) as total FROM reservasi WHERE status IN ('Pending', 'Dikonfirmasi')";
$result2 = mysqli_query($conn, $query2);
$row2 = mysqli_fetch_assoc($result2);
echo "Total active reservations: " . $row2['total'] . "\n";

// List all fields
$query3 = "SELECT id_lapangan, nama_lapangan, harga FROM lapangan WHERE status = 'Aktif'";
$result3 = mysqli_query($conn, $query3);
echo "Active fields:\n";
while ($field = mysqli_fetch_assoc($result3)) {
    echo "- ID: " . $field['id_lapangan'] . ", Name: " . $field['nama_lapangan'] . ", Price: " . $field['harga'] . "\n";
}

mysqli_close($conn);

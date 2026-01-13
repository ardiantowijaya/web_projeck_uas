<?php
include 'config/koneksi.php';

// Check all reservations
$query = "SELECT r.*, u.nama as user_name, l.nama_lapangan
          FROM reservasi r
          JOIN users u ON r.id_user = u.id
          JOIN lapangan l ON r.id_lapangan = l.id_lapangan
          ORDER BY r.id_reservasi DESC";

$result = mysqli_query($conn, $query);

echo "<h2>All Reservations in Database:</h2>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>User</th><th>Field</th><th>Date</th><th>Start</th><th>End</th><th>Price</th><th>Status</th></tr>";

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id_reservasi'] . "</td>";
        echo "<td>" . $row['user_name'] . "</td>";
        echo "<td>" . $row['nama_lapangan'] . "</td>";
        echo "<td>" . $row['tanggal'] . "</td>";
        echo "<td>" . $row['jam_mulai'] . "</td>";
        echo "<td>" . $row['jam_selesai'] . "</td>";
        echo "<td>Rp " . number_format($row['total_harga'], 0, ',', '.') . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>No reservations found in database</td></tr>";
}

echo "</table>";

// Check if tables exist
$tables = ['users', 'lapangan', 'reservasi'];
echo "<h2>Table Status:</h2>";
foreach ($tables as $table) {
    $check_query = "SHOW TABLES LIKE '$table'";
    $check_result = mysqli_query($conn, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
        echo "✓ Table '$table' exists<br>";
    } else {
        echo "✗ Table '$table' does not exist<br>";
    }
}

mysqli_close($conn);

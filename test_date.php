<?php
include 'config/koneksi.php';

$result = mysqli_query($conn, 'SELECT CURDATE() as today, NOW() as now');
$row = mysqli_fetch_assoc($result);
echo 'CURDATE(): ' . $row['today'] . ', NOW(): ' . $row['now'] . '<br>';

// Check reservation dates
$result2 = mysqli_query($conn, 'SELECT id_reservasi, tanggal, status FROM reservasi ORDER BY id_reservasi DESC LIMIT 5');
while ($row2 = mysqli_fetch_assoc($result2)) {
    echo 'Reservation ' . $row2['id_reservasi'] . ': ' . $row2['tanggal'] . ' (' . $row2['status'] . ')<br>';
}

mysqli_close($conn);

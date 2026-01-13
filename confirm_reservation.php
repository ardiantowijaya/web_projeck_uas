<?php
include 'config/koneksi.php';

$id = 39; // The reservation ID we want to confirm

$query = "UPDATE reservasi SET status = 'Dikonfirmasi' WHERE id_reservasi = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    echo "Reservation $id confirmed successfully";
} else {
    echo "Failed to confirm reservation: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

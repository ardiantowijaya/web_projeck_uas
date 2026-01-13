<?php
include 'config/koneksi.php';

// Update reservation dates to be in the current year and future dates
$updates = [
    40 => date('Y-m-d', strtotime('+1 day')), // Tomorrow
    41 => date('Y-m-d', strtotime('+2 days')), // Day after tomorrow
    42 => date('Y-m-d', strtotime('+3 days')), // 3 days from now
    43 => date('Y-m-d', strtotime('+4 days')), // 4 days from now
    44 => date('Y-m-d', strtotime('+5 days')), // 5 days from now
];

echo "Updating reservation dates to current year...<br>";

foreach ($updates as $id => $new_date) {
    $query = "UPDATE reservasi SET tanggal = ? WHERE id_reservasi = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'si', $new_date, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "✓ Updated reservation ID $id to date $new_date<br>";
    } else {
        echo "✗ Failed to update reservation ID $id<br>";
    }

    mysqli_stmt_close($stmt);
}

echo "<br>All reservation dates updated. Now confirmed reservations should appear in user dashboard.";

mysqli_close($conn);

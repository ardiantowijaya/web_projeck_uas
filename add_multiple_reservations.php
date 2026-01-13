<?php
include 'config/koneksi.php';
include 'includes/booking_functions.php';

// Add multiple test reservations
$test_reservations = [
    [
        'user_id' => 1,
        'id_lapangan' => 9,
        'tanggal' => date('Y-m-d'),
        'jam_mulai' => '08:00',
        'jam_selesai' => '09:00',
        'total_harga' => 50000,
        'metode_pembayaran' => 'Cash'
    ],
    [
        'user_id' => 1,
        'id_lapangan' => 10,
        'tanggal' => date('Y-m-d'),
        'jam_mulai' => '14:00',
        'jam_selesai' => '15:00',
        'total_harga' => 75000,
        'metode_pembayaran' => 'DANA'
    ],
    [
        'user_id' => 1,
        'id_lapangan' => 11,
        'tanggal' => date('Y-m-d', strtotime('+1 day')),
        'jam_mulai' => '16:00',
        'jam_selesai' => '17:00',
        'total_harga' => 60000,
        'metode_pembayaran' => 'Transfer Bank'
    ],
    [
        'user_id' => 1,
        'id_lapangan' => 12,
        'tanggal' => date('Y-m-d', strtotime('+2 days')),
        'jam_mulai' => '18:00',
        'jam_selesai' => '19:00',
        'total_harga' => 80000,
        'metode_pembayaran' => 'GoPay'
    ]
];

echo "Adding multiple test reservations...<br>";

foreach ($test_reservations as $reservation) {
    $result = processBooking($conn, $reservation['user_id'], $reservation);

    if (isset($result['success'])) {
        echo "✓ Reservation added successfully: " . $result['success'] . "<br>";
    } else {
        echo "✗ Failed to add reservation: " . $result['error'] . "<br>";
    }
}

echo "<br>All test reservations added. Check admin/reservasi.php to see them all in the table.";

mysqli_close($conn);

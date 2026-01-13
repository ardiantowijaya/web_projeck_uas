<?php
include 'config/koneksi.php';
include 'includes/booking_functions.php';

// Simulate user booking
$user_id = 1; // Admin user
$post_data = [
    'id_lapangan' => 9,
    'tanggal' => date('Y-m-d'),
    'jam_mulai' => '10:00',
    'jam_selesai' => '11:00',
    'total_harga' => 50000,
    'metode_pembayaran' => 'Cash'
];

echo "Testing user booking...<br>";
$result = processBooking($conn, $user_id, $post_data);

if (isset($result['success'])) {
    echo "Booking successful: " . $result['success'] . "<br>";
    echo "Booking ID: " . $result['booking_id'] . "<br>";
} else {
    echo "Booking failed: " . $result['error'] . "<br>";
}

// Check if it appears in admin reservation table
$query = "SELECT r.*, u.nama as user_name, l.nama_lapangan
          FROM reservasi r
          JOIN users u ON r.id_user = u.id
          JOIN lapangan l ON r.id_lapangan = l.id_lapangan
          ORDER BY r.id_reservasi DESC LIMIT 5";

$result = mysqli_query($conn, $query);
echo "<br>Latest reservations in admin panel:<br>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: {$row['id_reservasi']}, User: {$row['user_name']}, Field: {$row['nama_lapangan']}, Status: {$row['status']}<br>";
}

mysqli_close($conn);

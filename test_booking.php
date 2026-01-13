<?php
include 'config/koneksi.php';
include 'includes/booking_functions.php';

// Test data
$id_lapangan = 9;
$tanggal = date('Y-m-d');
$jam_mulai = '10:00:00';
$jam_selesai = '11:00:00';
$id_user = 1; // Assuming admin user exists

// Insert a test booking
$sql = "INSERT INTO reservasi (id_user, id_lapangan, tanggal, jam_mulai, jam_selesai, total_harga, status) VALUES (?, ?, ?, ?, ?, 50000, 'Dikonfirmasi')";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "iisss", $id_user, $id_lapangan, $tanggal, $jam_mulai, $jam_selesai);
if (mysqli_stmt_execute($stmt)) {
    echo "Test booking inserted successfully.\n";
} else {
    echo "Error inserting booking: " . mysqli_error($conn) . "\n";
}
mysqli_stmt_close($stmt);

// Now test availability
$booked_times = getBookedSlots($conn, $id_lapangan, $tanggal);
$available_slots = generateAvailableSlots($tanggal, $booked_times);

echo "After booking 10:00-11:00:\n";
echo 'Booked times: ' . print_r($booked_times, true) . "\n";
echo 'Available slots: ' . print_r($available_slots, true) . "\n";

// Check if 10:00-11:00 is no longer available
$slot_available = in_array('10:00-11:00', $available_slots);
echo "Is 10:00-11:00 still available? " . ($slot_available ? 'Yes' : 'No') . "\n";

mysqli_close($conn);

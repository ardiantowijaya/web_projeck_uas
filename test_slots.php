<?php
include 'config/koneksi.php';
include 'includes/booking_functions.php';

$id_lapangan = 4;
$tanggal = date('Y-m-d');

$booked_times = getBookedSlots($conn, $id_lapangan, $tanggal);
$available_slots = generateAvailableSlots($tanggal, $booked_times);

echo 'Booked times: ' . print_r($booked_times, true) . PHP_EOL;
echo 'Available slots: ' . print_r($available_slots, true) . PHP_EOL;

mysqli_close($conn);

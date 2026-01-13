<?php
session_start();
include 'config/koneksi.php';
include 'includes/booking_functions.php';

echo "<h1>Debug Availability Check</h1>";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red;'>User not logged in!</p>";
    exit;
}

echo "<p>User ID: " . $_SESSION['user_id'] . "</p>";
echo "<p>User Role: " . $_SESSION['user_role'] . "</p>";

// Test availability for field ID 1 and today's date
$id_lapangan = 1;
$tanggal = date('Y-m-d');

echo "<h2>Testing Availability for Field ID: $id_lapangan, Date: $tanggal</h2>";

// Get booked slots
$booked_times = getBookedSlots($conn, $id_lapangan, $tanggal);
echo "<h3>Booked Times:</h3>";
echo "<pre>" . print_r($booked_times, true) . "</pre>";

// Generate all slots
$all_slots = [];
for ($hour = 8; $hour < 22; $hour++) {
    $start_time = strtotime("$tanggal " . str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00');
    $end_time = strtotime("$tanggal " . str_pad($hour + 1, 2, '0', STR_PAD_LEFT) . ':00');
    $is_available = true;

    foreach ($booked_times as $booked) {
        list($b_start, $b_end) = explode('-', $booked);
        $b_start = (int)$b_start;
        $b_end = (int)$b_end;
        if ($start_time < $b_end && $b_start < $end_time) {
            $is_available = false;
            break;
        }
    }

    $slot_time = date('H:i', $start_time) . '-' . date('H:i', $end_time);
    $all_slots[] = [
        'time' => $slot_time,
        'status' => $is_available ? 'available' : 'booked',
        'start' => date('H:i', $start_time),
        'end' => date('H:i', $end_time)
    ];
}

echo "<h3>All Slots:</h3>";
echo "<pre>" . print_r($all_slots, true) . "</pre>";

// Check database connection
echo "<h3>Database Connection:</h3>";
if ($conn) {
    echo "<p style='color: green;'>Connected to database</p>";
} else {
    echo "<p style='color: red;'>Database connection failed</p>";
}

// Check if lapangan table has data
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM lapangan WHERE status = 'Aktif'");
$row = mysqli_fetch_assoc($result);
echo "<p>Active fields count: " . $row['count'] . "</p>";

// Check if reservasi table exists and has data
$result = mysqli_query($conn, "SHOW TABLES LIKE 'reservasi'");
if (mysqli_num_rows($result) > 0) {
    echo "<p>Reservasi table exists</p>";
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM reservasi");
    $row = mysqli_fetch_assoc($result);
    echo "<p>Total reservations: " . $row['count'] . "</p>";
} else {
    echo "<p style='color: red;'>Reservasi table does not exist</p>";
}

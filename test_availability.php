<?php
include 'config/koneksi.php';
include 'includes/booking_functions.php';

// Simulate the availability check
$id_lapangan = 1; // Assuming there's at least one field
$tanggal = date('Y-m-d'); // Today's date

echo "Testing availability check for field ID: $id_lapangan, Date: $tanggal\n\n";

$booked_times = getBookedSlots($conn, $id_lapangan, $tanggal);

echo "Booked times: " . print_r($booked_times, true) . "\n";

// Generate all slots with availability status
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

echo "Generated slots: " . count($all_slots) . "\n";
echo "First slot: " . print_r($all_slots[0], true) . "\n";
echo "Last slot: " . print_r(end($all_slots), true) . "\n";

mysqli_close($conn);

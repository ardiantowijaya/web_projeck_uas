<?php
session_start();
include 'config/koneksi.php';
include 'includes/booking_functions.php';

echo "<h1>Test Booking Flow</h1>";

// Simulate logged in user
$_SESSION['user_id'] = 1;
$_SESSION['user_role'] = 'user';

echo "<p>Simulating logged in user...</p>";
echo "<p>User ID: " . $_SESSION['user_id'] . "</p>";
echo "<p>User Role: " . $_SESSION['user_role'] . "</p>";

// Simulate form submission for availability check
$_POST['check_availability'] = true;
$_POST['id_lapangan'] = 1;
$_POST['tanggal'] = date('Y-m-d');

echo "<h2>Simulating Availability Check</h2>";
echo "<p>Field ID: " . $_POST['id_lapangan'] . "</p>";
echo "<p>Date: " . $_POST['tanggal'] . "</p>";

// Process the availability check (same logic as in pesan.php)
$id_lapangan = (int)$_POST['id_lapangan'];
$tanggal = $_POST['tanggal'];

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

echo "<h3>Generated Slots:</h3>";
echo "<p>Total slots: " . count($all_slots) . "</p>";
echo "<pre>" . print_r($all_slots, true) . "</pre>";

// Check if slots would be displayed
$show_slots = true;
$selected_lapangan = $id_lapangan;
$selected_tanggal = $tanggal;

echo "<h3>Display Logic:</h3>";
echo "<p>show_slots: " . ($show_slots ? 'true' : 'false') . "</p>";
echo "<p>selected_lapangan: $selected_lapangan</p>";
echo "<p>selected_tanggal: $selected_tanggal</p>";

if ($show_slots && !empty($all_slots)) {
    echo "<h3>Slots HTML Preview:</h3>";
    echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
    echo "<h4>Slot Tersedia - " . date('d/m/Y', strtotime($selected_tanggal)) . "</h4>";
    echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px;'>";

    foreach ($all_slots as $slot) {
        $is_available = $slot['status'] === 'available';
        $button_class = $is_available ? 'slot-btn available' : 'slot-btn booked';
        $status_text = $is_available ? 'Tersedia' : 'Sudah Dibooking';
        $onclick = $is_available ? 'onclick="selectSlot(this)"' : 'disabled';

        echo "<button type='button' class='$button_class' data-start='{$slot['start']}' data-end='{$slot['end']}' $onclick style='padding: 10px; border: 1px solid #ddd; border-radius: 5px; background: " . ($is_available ? '#28a745' : '#dc3545') . "; color: white;'>";
        echo "<i class='fas fa-clock'></i>";
        echo "<span class='time'>{$slot['time']}</span>";
        echo "<span class='status'>$status_text</span>";
        echo "</button>";
    }

    echo "</div>";
    echo "</div>";
} else {
    echo "<p style='color: red;'>Slots would NOT be displayed!</p>";
}

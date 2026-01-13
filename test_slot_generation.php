<?php

/**
 * Test script for slot generation with different game types
 */

require_once 'config/koneksi.php';
require_once 'includes/booking_functions.php';

// Test data
$test_date = '2024-01-15';
$test_cases = [
    ['jenis' => 'Badminton', 'expected_duration' => 30],
    ['jenis' => 'Tenis', 'expected_duration' => 30],
    ['jenis' => 'Futsal', 'expected_duration' => 60],
    ['jenis' => 'Basket', 'expected_duration' => 60],
    ['jenis' => 'Voli', 'expected_duration' => 60]
];

echo "<h1>Testing Slot Generation for Different Game Types</h1>";
echo "<p>Test Date: $test_date</p>";

foreach ($test_cases as $test) {
    $jenis = $test['jenis'];
    $expected_duration = $test['expected_duration'];

    echo "<h2>Testing $jenis (Expected duration: {$expected_duration} minutes)</h2>";

    // Get booked slots (empty for testing)
    $booked_times = [];

    // Generate available slots
    $available_slots = generateAvailableSlots($test_date, $booked_times, $jenis);

    echo "<p>Generated " . count($available_slots) . " slots:</p>";
    echo "<ul>";
    foreach ($available_slots as $slot) {
        echo "<li>$slot</li>";
    }
    echo "</ul>";

    // Verify slot duration
    if (!empty($available_slots)) {
        $first_slot = $available_slots[0];
        list($start, $end) = explode('-', $first_slot);
        $start_time = strtotime("$test_date $start");
        $end_time = strtotime("$test_date $end");
        $actual_duration_minutes = ($end_time - $start_time) / 60;

        if ($actual_duration_minutes == $expected_duration) {
            echo "<p style='color: green;'>✓ Slot duration is correct: {$actual_duration_minutes} minutes</p>";
        } else {
            echo "<p style='color: red;'>✗ Slot duration is incorrect: {$actual_duration_minutes} minutes (expected {$expected_duration})</p>";
        }
    }

    echo "<hr>";
}

echo "<h2>Testing with Booked Slots</h2>";
echo "<p>Testing Badminton with some booked slots to ensure overlaps are handled correctly.</p>";

// Simulate booked slots
$booked_times = [
    strtotime("$test_date 10:00") . '-' . strtotime("$test_date 10:30"), // 10:00-10:30 booked
    strtotime("$test_date 14:00") . '-' . strtotime("$test_date 15:00")  // 14:00-15:00 booked
];

$available_slots = generateAvailableSlots($test_date, $booked_times, 'Badminton');

echo "<p>Available slots (with bookings at 10:00-10:30 and 14:00-15:00):</p>";
echo "<ul>";
foreach ($available_slots as $slot) {
    echo "<li>$slot</li>";
}
echo "</ul>";

// Check that booked slots are not in available slots
$booked_slots_present = false;
foreach ($available_slots as $slot) {
    if ($slot === '10:00-10:30' || $slot === '14:00-15:00') {
        $booked_slots_present = true;
        break;
    }
}

if (!$booked_slots_present) {
    echo "<p style='color: green;'>✓ Booked slots are correctly excluded from available slots</p>";
} else {
    echo "<p style='color: red;'>✗ Booked slots are incorrectly included in available slots</p>";
}

echo "<hr>";
echo "<h2>Test Complete</h2>";

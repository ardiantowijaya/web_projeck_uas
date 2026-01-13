<?php
include 'config/koneksi.php';

echo "<h1>Database Fields Check</h1>";

echo "<h2>Available Fields (lapangan table):</h2>";
$result = mysqli_query($conn, "SELECT id_lapangan, nama_lapangan, jenis, harga, status FROM lapangan WHERE status = 'Aktif'");
if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Type</th><th>Price</th><th>Status</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id_lapangan'] . "</td>";
        echo "<td>" . $row['nama_lapangan'] . "</td>";
        echo "<td>" . $row['jenis'] . "</td>";
        echo "<td>" . $row['harga'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No active fields found!</p>";
}

echo "<h2>Testing Booking with First Available Field:</h2>";
$result = mysqli_query($conn, "SELECT id_lapangan, nama_lapangan, jenis, harga FROM lapangan WHERE status = 'Aktif' LIMIT 1");
if ($row = mysqli_fetch_assoc($result)) {
    $field_id = $row['id_lapangan'];
    $field_name = $row['nama_lapangan'];
    $field_type = $row['jenis'];
    $field_price = $row['harga'];

    echo "<p>Using field: $field_name (ID: $field_id, Type: $field_type, Price: $field_price)</p>";

    // Test booking
    session_start();
    $_SESSION['user_id'] = 1;
    $_SESSION['user_role'] = 'user';

    include 'includes/booking_functions.php';

    $test_data = [
        'id_lapangan' => $field_id,
        'tanggal' => date('Y-m-d', strtotime('+1 day')),
        'jam_mulai' => '10:00',
        'jam_selesai' => '11:00',
        'total_harga' => $field_price,
        'metode_pembayaran' => 'Cash'
    ];

    echo "<p><strong>Test Data:</strong></p>";
    echo "<pre>" . json_encode($test_data, JSON_PRETTY_PRINT) . "</pre>";

    $booking_result = processBooking($conn, 1, $test_data);

    echo "<p><strong>Booking Result:</strong></p>";
    echo "<pre>" . print_r($booking_result, true) . "</pre>";

    if (isset($booking_result['success'])) {
        echo "<div style='background: #d4edda; color: #155724; padding: 10px; border-radius: 5px;'>✓ Booking successful!</div>";
    } elseif (isset($booking_result['error'])) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px;'>✗ Booking failed: " . $booking_result['error'] . "</div>";
    }
} else {
    echo "<p>No active fields available for testing!</p>";
}

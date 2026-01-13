<?php
session_start();
include 'config/koneksi.php';
include 'includes/booking_functions.php';

// Simulate logged in user for testing
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_role'] = 'user';
}

$user_id = $_SESSION['user_id'];

echo "<!DOCTYPE html>
<html>
<head>
    <title>Test Booking Submission</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css'>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .warning { background: #fff3cd; color: #856404; }
        .info { background: #d1ecf1; color: #0c5460; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 3px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Test Booking Submission</h1>";

echo "<div class='test-section info'><h2>Testing Booking Submission</h2>";

// Test data for booking - use a valid field ID from database
$test_data = [
    'id_lapangan' => 15, // basket field
    'tanggal' => date('Y-m-d', strtotime('+1 day')),
    'jam_mulai' => '10:00',
    'jam_selesai' => '11:00',
    'total_harga' => 28.00,
    'metode_pembayaran' => 'Cash'
];

echo "<p><strong>Test Data:</strong></p>";
echo "<pre>" . json_encode($test_data, JSON_PRETTY_PRINT) . "</pre>";

// Process the booking
$booking_result = processBooking($conn, $user_id, $test_data);

echo "<p><strong>Booking Result:</strong></p>";
echo "<pre>" . print_r($booking_result, true) . "</pre>";

if (isset($booking_result['success'])) {
    echo "<div class='success'>✓ Booking successful!</div>";
    $_SESSION['last_booking'] = $booking_result;
} elseif (isset($booking_result['error'])) {
    echo "<div class='error'>✗ Booking failed: " . $booking_result['error'] . "</div>";
}

echo "</div>";

// Test debug information display
echo "<div class='test-section info'><h2>Testing Debug Information Display</h2>";

// Simulate the variables that would be set in pesan.php
$show_slots = true;
$selected_lapangan = 1;
$selected_tanggal = date('Y-m-d', strtotime('+1 day'));
$all_slots = [
    ['time' => '08:00-09:00', 'status' => 'available', 'start' => '08:00', 'end' => '09:00', 'duration' => 1],
    ['time' => '09:00-10:00', 'status' => 'available', 'start' => '09:00', 'end' => '10:00', 'duration' => 1],
    ['time' => '10:00-11:00', 'status' => 'booked', 'start' => '10:00', 'end' => '11:00', 'duration' => 1],
    ['time' => '11:00-12:00', 'status' => 'available', 'start' => '11:00', 'end' => '12:00', 'duration' => 1]
];

echo "<p><strong>Debug Variables:</strong></p>";
echo "<ul>";
echo "<li>Session User ID: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'Not set') . "</li>";
echo "<li>Session User Role: " . (isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'Not set') . "</li>";
echo "<li>show_slots: " . ($show_slots ? 'true' : 'false') . "</li>";
echo "<li>selected_lapangan: " . $selected_lapangan . "</li>";
echo "<li>selected_tanggal: " . $selected_tanggal . "</li>";
echo "<li>all_slots count: " . count($all_slots) . "</li>";
echo "<li>POST data: " . (!empty($_POST) ? json_encode($_POST) : 'No POST data') . "</li>";
echo "<li>REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD'] . "</li>";
echo "</ul>";

echo "<p><strong>Enhanced Debug Display Preview:</strong></p>";

// Simulate the enhanced debug container
echo "<div style='margin: 20px 0; background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%); backdrop-filter: blur(20px); border-radius: 20px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); overflow: hidden; animation: slideInFromBottom 0.8s ease-out;'>
    <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 25px; display: flex; align-items: center; gap: 1rem;'>
        <i class='fas fa-bug' style='font-size: 1.5rem;'></i>
        <h3 style='margin: 0; font-size: 1.4rem; font-weight: 700;'>Debug Information</h3>
        <span style='background: rgba(255, 255, 255, 0.2); padding: 0.25rem 0.75rem; border-radius: 15px; font-size: 0.8rem; font-weight: 600;'>DEVELOPMENT</span>
    </div>

    <div style='padding: 25px;'>
        <div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;'>
            <!-- Session Information -->
            <div style='background: rgba(102, 126, 234, 0.05); border-radius: 15px; padding: 20px; border: 1px solid rgba(102, 126, 234, 0.1); animation: fadeInUp 0.6s ease-out;'>
                <h4 style='color: #667eea; margin: 0 0 1rem 0; font-size: 1.1rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;'>
                    <i class='fas fa-user-circle'></i> Session Info
                </h4>
                <div style='display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(102, 126, 234, 0.1);'>
                    <span style='font-weight: 600; color: #4a5568;'><i class='fas fa-id-card' style='margin-right: 0.5rem; color: #667eea;'></i>User ID:</span>
                    <span class='" . (isset($_SESSION['user_id']) ? 'success' : 'error') . "' style='font-weight: 700; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;'>
                        " . (isset($_SESSION['user_id']) ? '<i class="fas fa-check-circle" style="color: #48bb78; margin-right: 0.25rem;"></i>' . $_SESSION['user_id'] : '<i class="fas fa-times-circle" style="color: #f56565; margin-right: 0.25rem;"></i>Not set') . "
                    </span>
                </div>
                <div style='display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0;'>
                    <span style='font-weight: 600; color: #4a5568;'><i class='fas fa-user-tag' style='margin-right: 0.5rem; color: #667eea;'></i>User Role:</span>
                    <span class='" . (isset($_SESSION['user_role']) ? 'success' : 'error') . "' style='font-weight: 700; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;'>
                        " . (isset($_SESSION['user_role']) ? '<i class="fas fa-check-circle" style="color: #48bb78; margin-right: 0.25rem;"></i>' . $_SESSION['user_role'] : '<i class="fas fa-times-circle" style="color: #f56565; margin-right: 0.25rem;"></i>Not set') . "
                    </span>
                </div>
            </div>

            <!-- Booking State -->
            <div style='background: rgba(72, 187, 120, 0.05); border-radius: 15px; padding: 20px; border: 1px solid rgba(72, 187, 120, 0.1); animation: fadeInUp 0.7s ease-out;'>
                <h4 style='color: #48bb78; margin: 0 0 1rem 0; font-size: 1.1rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;'>
                    <i class='fas fa-calendar-check'></i> Booking State
                </h4>
                <div style='display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(72, 187, 120, 0.1);'>
                    <span style='font-weight: 600; color: #4a5568;'><i class='fas fa-eye' style='margin-right: 0.5rem; color: #48bb78;'></i>Show Slots:</span>
                    <span class='" . ($show_slots ? 'success' : 'warning') . "' style='font-weight: 700; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;'>
                        " . ($show_slots ? '<i class="fas fa-check-circle" style="color: #48bb78; margin-right: 0.25rem;"></i>true' : '<i class="fas fa-pause-circle" style="color: #ed8936; margin-right: 0.25rem;"></i>false') . "
                    </span>
                </div>
                <div style='display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(72, 187, 120, 0.1);'>
                    <span style='font-weight: 600; color: #4a5568;'><i class='fas fa-map-marker-alt' style='margin-right: 0.5rem; color: #48bb78;'></i>Lapangan:</span>
                    <span class='" . ($selected_lapangan ? 'success' : 'warning') . "' style='font-weight: 700; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;'>
                        " . ($selected_lapangan ? '<i class="fas fa-check-circle" style="color: #48bb78; margin-right: 0.25rem;"></i>' . $selected_lapangan : '<i class="fas fa-minus-circle" style="color: #ed8936; margin-right: 0.25rem;"></i>Not selected') . "
                    </span>
                </div>
                <div style='display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(72, 187, 120, 0.1);'>
                    <span style='font-weight: 600; color: #4a5568;'><i class='fas fa-calendar-alt' style='margin-right: 0.5rem; color: #48bb78;'></i>Tanggal:</span>
                    <span class='" . ($selected_tanggal ? 'success' : 'warning') . "' style='font-weight: 700; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;'>
                        " . ($selected_tanggal ? '<i class="fas fa-check-circle" style="color: #48bb78; margin-right: 0.25rem;"></i>' . $selected_tanggal : '<i class="fas fa-minus-circle" style="color: #ed8936; margin-right: 0.25rem;"></i>Not selected') . "
                    </span>
                </div>
                <div style='display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0;'>
                    <span style='font-weight: 600; color: #4a5568;'><i class='fas fa-list' style='margin-right: 0.5rem; color: #48bb78;'></i>Slots Count:</span>
                    <span class='info' style='font-weight: 700; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem; background: rgba(102, 126, 234, 0.1); color: #667eea;'>
                        <i class='fas fa-hashtag' style='margin-right: 0.25rem;'></i>" . count($all_slots) . "
                    </span>
                </div>
            </div>

            <!-- Request Information -->
            <div style='background: rgba(237, 137, 54, 0.05); border-radius: 15px; padding: 20px; border: 1px solid rgba(237, 137, 54, 0.1); animation: fadeInUp 0.8s ease-out;'>
                <h4 style='color: #ed8936; margin: 0 0 1rem 0; font-size: 1.1rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;'>
                    <i class='fas fa-server'></i> Request Info
                </h4>
                <div style='display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(237, 137, 54, 0.1);'>
                    <span style='font-weight: 600; color: #4a5568;'><i class='fas fa-exchange-alt' style='margin-right: 0.5rem; color: #ed8936;'></i>Method:</span>
                    <span class='info' style='font-weight: 700; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem; background: rgba(237, 137, 54, 0.1); color: #ed8936;'>
                        <i class='fas fa-code-branch' style='margin-right: 0.25rem;'></i>" . $_SERVER['REQUEST_METHOD'] . "
                    </span>
                </div>
                <div style='padding: 0.75rem 0;'>
                    <span style='font-weight: 600; color: #4a5568; display: block; margin-bottom: 0.5rem;'><i class='fas fa-database' style='margin-right: 0.5rem; color: #ed8936;'></i>POST Data:</span>
                    <div style='background: rgba(237, 137, 54, 0.05); border: 1px solid rgba(237, 137, 54, 0.1); border-radius: 10px; padding: 10px; font-family: \"Courier New\", monospace; font-size: 0.8rem; color: #744210; max-height: 100px; overflow-y: auto;'>
                        " . (!empty($_POST) ? json_encode($_POST, JSON_PRETTY_PRINT) : '<i class="fas fa-inbox" style="color: #a0aec0;"></i> No POST data') . "
                    </div>
                </div>
            </div>
        </div>

        <div style='margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(102, 126, 234, 0.1); text-align: center;'>
            <p style='color: #718096; font-size: 0.9rem; margin: 0;'>
                <i class='fas fa-info-circle' style='margin-right: 0.5rem; color: #667eea;'></i>
                Debug information is only visible in development mode
            </p>
        </div>
    </div>
</div>";

echo "<style>
    .success { background: rgba(72, 187, 120, 0.1); color: #38a169; }
    .error { background: rgba(245, 101, 101, 0.1); color: #e53e3e; }
    .warning { background: rgba(237, 137, 54, 0.1); color: #dd6b20; }
    .info { background: rgba(102, 126, 234, 0.1); color: #667eea; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes slideInFromBottom { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
</style>";

echo "</body></html>";

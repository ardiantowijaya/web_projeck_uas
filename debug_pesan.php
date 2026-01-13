<?php
session_start();
include 'config/koneksi.php';
include 'includes/booking_functions.php';

// Simulate logged in user for testing
$_SESSION['user_id'] = 1;
$_SESSION['user_role'] = 'user';

$user_id = $_SESSION['user_id'];

// Initialize variables
$show_slots = false;
$available_slots = [];
$selected_lapangan = '';
$selected_tanggal = '';
$success = '';
$error = '';
$booking_result = isset($_SESSION['last_booking']) ? $_SESSION['last_booking'] : null;

// Initialize variables for debugging (remove in production)
$show_slots = false;
$selected_lapangan = '';
$selected_tanggal = '';
$available_slots = [];
$all_slots = [];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['check_availability'])) {
        $id_lapangan = (int)$_POST['id_lapangan'];
        $tanggal = $_POST['tanggal'];

        echo "<h3>Debug: Form submitted</h3>";
        echo "<p>ID Lapangan: $id_lapangan</p>";
        echo "<p>Tanggal: $tanggal</p>";

        // Validate inputs
        if (empty($id_lapangan) || empty($tanggal)) {
            $error = "Silakan pilih lapangan dan tanggal terlebih dahulu.";
            echo "<p style='color: red;'>Error: Empty fields</p>";
        } elseif (strtotime($tanggal) < strtotime(date('Y-m-d'))) {
            $error = "Tanggal tidak boleh di masa lalu.";
            echo "<p style='color: red;'>Error: Past date</p>";
        } else {
            $selected_lapangan = $id_lapangan;
            $selected_tanggal = $tanggal;
            $show_slots = true;

            echo "<p style='color: green;'>Validation passed, setting show_slots = true</p>";

            $booked_times = getBookedSlots($conn, $id_lapangan, $tanggal);
            echo "<p>Booked times: " . print_r($booked_times, true) . "</p>";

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

            echo "<p>Generated " . count($all_slots) . " slots</p>";
        }
    }
}

// Get available fields
$query_lapangan = "SELECT * FROM lapangan WHERE status = 'Aktif' ORDER BY nama_lapangan";
$result_lapangan = mysqli_query($conn, $query_lapangan);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Pesan Lapangan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="user-container">
        <main class="user-main">
            <div class="user-header">
                <h1>Debug Pesan Lapangan</h1>
                <p>Session User ID: <?php echo $_SESSION['user_id']; ?>, Role: <?php echo $_SESSION['user_role']; ?></p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <section class="booking-form" id="availability-form">
                <h2><i class="fas fa-search"></i> Cek Ketersediaan Lapangan</h2>
                <form method="POST" action="" id="availabilityForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="id_lapangan">
                                <i class="fas fa-futbol"></i>
                                Pilih Lapangan
                            </label>
                            <select name="id_lapangan" id="id_lapangan" required onchange="updatePrice()">
                                <option value="">Pilih Lapangan</option>
                                <?php while ($lapangan = mysqli_fetch_assoc($result_lapangan)): ?>
                                    <option value="<?php echo $lapangan['id_lapangan']; ?>"
                                        data-harga="<?php echo $lapangan['harga']; ?>"
                                        <?php echo ($selected_lapangan == $lapangan['id_lapangan']) ? 'selected' : ''; ?>>
                                        <?php echo $lapangan['nama_lapangan']; ?> - Rp <?php echo number_format($lapangan['harga'], 0, ',', '.'); ?>/jam
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tanggal">
                                <i class="fas fa-calendar"></i>
                                Tanggal
                            </label>
                            <input type="date" id="tanggal" name="tanggal" required
                                value="<?php echo $selected_tanggal; ?>"
                                min="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="check_availability" class="btn btn-primary" id="checkBtn">
                            <i class="fas fa-search"></i> Cek Ketersediaan
                        </button>
                    </div>
                </form>
            </section>

            <div style="margin: 20px 0; padding: 20px; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px;">
                <h3>Debug Information:</h3>
                <p><strong>show_slots:</strong> <?php echo $show_slots ? 'true' : 'false'; ?></p>
                <p><strong>selected_lapangan:</strong> <?php echo $selected_lapangan; ?></p>
                <p><strong>selected_tanggal:</strong> <?php echo $selected_tanggal; ?></p>
                <p><strong>all_slots count:</strong> <?php echo count($all_slots); ?></p>
                <p><strong>POST data:</strong> <?php echo !empty($_POST) ? print_r($_POST, true) : 'No POST data'; ?></p>
            </div>

            <?php if ($show_slots): ?>
                <section class="available-slots">
                    <h2>Slot Tersedia - <?php echo date('d/m/Y', strtotime($selected_tanggal)); ?></h2>
                    <div class="slot-selection">
                        <div class="time-slots">
                            <h3><i class="fas fa-clock"></i> Pilih Waktu Bermain (1 jam per slot)</h3>
                            <div class="slots-grid">
                                <?php foreach ($all_slots as $slot): ?>
                                    <?php
                                    $is_available = $slot['status'] === 'available';
                                    $button_class = $is_available ? 'slot-btn available' : 'slot-btn booked';
                                    $status_text = $is_available ? 'Tersedia' : 'Sudah Dibooking';
                                    $onclick = $is_available ? 'onclick="selectSlot(this)"' : 'disabled';
                                    ?>
                                    <button type="button" class="<?php echo $button_class; ?>" data-start="<?php echo $slot['start']; ?>" data-end="<?php echo $slot['end']; ?>" <?php echo $onclick; ?>>
                                        <i class="fas fa-clock"></i>
                                        <span class="time"><?php echo $slot['time']; ?></span>
                                        <span class="status"><?php echo $status_text; ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </section>
            <?php else: ?>
                <div style="margin: 20px 0; padding: 20px; background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px;">
                    <h3><i class="fas fa-info-circle"></i> Slots Not Showing</h3>
                    <p>The slots section is not displayed because <code>$show_slots</code> is false.</p>
                    <p>This happens when:</p>
                    <ul>
                        <li>The form hasn't been submitted yet</li>
                        <li>Form validation failed</li>
                        <li>There's an error in the PHP logic</li>
                    </ul>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>
<?php
session_start();
include 'config/koneksi.php';
include 'includes/receipt_generator.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if booking_id is provided
if (!isset($_GET['booking_id']) || !is_numeric($_GET['booking_id'])) {
    die('Invalid booking ID');
}

$booking_id = (int)$_GET['booking_id'];

// Verify that the booking belongs to the current user
$query = "SELECT id_reservasi FROM reservasi WHERE id_reservasi = ? AND id_user = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die('Booking not found or access denied.');
}

// Generate and download the receipt
generateBookingReceipt($conn, $booking_id, $user_id);

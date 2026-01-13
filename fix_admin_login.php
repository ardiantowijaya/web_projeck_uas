<?php
include 'config/koneksi.php';

// Update admin user to be email verified
$sql = "UPDATE users SET email_verified = 1 WHERE email = 'admin@example.com' AND role = 'admin'";
if (mysqli_query($conn, $sql)) {
    echo "Admin user email verification updated successfully.";
} else {
    echo "Error updating admin user: " . mysqli_error($conn);
}

mysqli_close($conn);

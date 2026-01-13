<?php
include 'config/koneksi.php';

// Update all user accounts to be email verified
$sql = "UPDATE users SET email_verified = 1 WHERE role = 'user'";
if (mysqli_query($conn, $sql)) {
    echo "All user accounts email verification updated successfully.";
} else {
    echo "Error updating user accounts: " . mysqli_error($conn);
}

mysqli_close($conn);

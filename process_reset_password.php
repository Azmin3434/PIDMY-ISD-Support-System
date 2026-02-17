<?php
session_start();
require "connection.php";

$staff_id        = $_POST['staff_id'] ?? '';
$new_password    = $_POST['new_password'] ?? '';
$confirm_password= $_POST['confirm_password'] ?? '';

if ($new_password !== $confirm_password) {
    $_SESSION['reset_msg'] = "Passwords do not match";
    header("Location: reset_password.php");
    exit;
}

// Hash password properly
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Check staff exists
$sql = "SELECT Staff_id FROM staff WHERE Staff_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $staff_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    $_SESSION['reset_msg'] = "Staff ID not found";
    header("Location: reset_password.php");
    exit;
}

// Update password
$update = "UPDATE staff SET password = ? WHERE Staff_id = ?";
$stmt2 = mysqli_prepare($conn, $update);
mysqli_stmt_bind_param($stmt2, "ss", $hashed_password, $staff_id);
mysqli_stmt_execute($stmt2);

$_SESSION['reset_msg'] = "Password reset successful. Please login.";
header("Location: reset_password.php");
exit;

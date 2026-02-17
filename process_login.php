<?php
session_start();
require "connection.php";

$staff_id = $_POST['staff_id'] ?? '';
$password = $_POST['password'] ?? '';

$sql = "SELECT Staff_id, staff_name, department, position, password, role 
        FROM staff 
        WHERE Staff_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $staff_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$staff = mysqli_fetch_assoc($result);

if ($staff && password_verify($password, $staff['password'])) {

    $_SESSION['staff_id']   = $staff['Staff_id'];
    $_SESSION['staff_name'] = $staff['staff_name'];
    $_SESSION['department'] = $staff['department'];
    $_SESSION['position']   = $staff['position'];
    $_SESSION['role']       = $staff['role']; // ✅ REQUIRED

    if ($staff['role'] === 'Admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
} else {
    $_SESSION['login_error'] = "Invalid Staff ID or Password";
    header("Location: login.php");
    exit;
}



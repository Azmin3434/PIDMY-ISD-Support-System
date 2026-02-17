<?php
require "connection.php";

$staff_id   = $_POST['staff_id'];
$staff_name = $_POST['staff_name'];
$department = $_POST['department'];
$position   = $_POST['position'];
$password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

$role = 'User'; // 🔒 FORCE USER ROLE

$sql = "INSERT INTO staff 
        (Staff_id, staff_name, department, position, password, role)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssssss",
    $staff_id,
    $staff_name,
    $department,
    $position,
    $password,
    $role
);

if ($stmt->execute()) {
    header("Location: login.php");
    exit;
} else {
    echo "Registration failed: " . $stmt->error;
}



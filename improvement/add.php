<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../connection.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: ../login.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $staff_id = $_SESSION['staff_id'];
    $system_name = trim($_POST['system_name']);
    $current_issue = trim($_POST['current_issue']);
    $improvement_suggestion = trim($_POST['improvement_suggestion']);
    $expected_benefits = trim($_POST['expected_benefits']);

    /* ===============================
       INSERT DATA (NO ATTACHMENT)
    =============================== */
    $sql = "
        INSERT INTO system_improvement
        (Staff_id, System_name, Current_issue, Improvement_suggestion, Expected_benefits, status)
        VALUES (?, ?, ?, ?, ?, 'Pending')
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssss",
        $staff_id,
        $system_name,
        $current_issue,
        $improvement_suggestion,
        $expected_benefits
    );

    if ($stmt->execute()) {
        $message = "✅ System improvement submitted successfully.";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Submit System Improvement</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',sans-serif;}
body{background:#f5f8ff;min-height:100vh;padding:20px;color:#0a2e5c;}

.topbar{
    background:linear-gradient(90deg,#4cb3e9,#0a84ff);
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
    font-weight:600;
    border-radius:12px;
    margin-bottom:30px;
}

.header{
    text-align:center;
    font-size:32px;
    font-weight:700;
    margin-bottom:40px;
}

.container{
    background:#fff;
    max-width:700px;
    margin:0 auto;
    padding:50px 40px;
    border-radius:25px;
    box-shadow:0 25px 60px rgba(0,0,0,0.1);
}

.back-btn{
    display:inline-block;
    margin-bottom:20px;
    color:#0a84ff;
    text-decoration:none;
    font-weight:600;
}

.message{
    text-align:center;
    margin-bottom:20px;
    font-weight:600;
    color:#0a84ff;
}

label{
    display:block;
    margin-top:15px;
    font-weight:600;
}

input,textarea{
    width:100%;
    padding:14px;
    margin-top:6px;
    border-radius:12px;
    border:1px solid #ccc;
    font-size:14px;
}

textarea{min-height:100px;}

input:focus,textarea:focus{
    outline:none;
    border-color:#0a84ff;
    box-shadow:0 0 10px rgba(10,132,255,0.3);
}

button{
    width:100%;
    padding:16px;
    margin-top:25px;
    border-radius:12px;
    border:none;
    background:linear-gradient(45deg,#0a84ff,#4cb3e9);
    color:#fff;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(10,132,255,0.4);
}
</style>
</head>

<body>

<div class="topbar">
    <span>System Improvement</span>
    <span>Staff ID: <?= htmlspecialchars($_SESSION['staff_id']) ?></span>
</div>

<div class="header">Submit System Improvement</div>

<div class="container">
    <a href="../dashboard.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>

    <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>System Name</label>
        <input type="text" name="system_name" required>

        <label>Current Issue</label>
        <textarea name="current_issue" required></textarea>

        <label>Improvement Suggestion</label>
        <textarea name="improvement_suggestion" required></textarea>

        <label>Expected Benefits</label>
        <textarea name="expected_benefits" required></textarea>

    
        <button type="submit">Submit Improvement</button>
    </form>
</div>

</body>
</html>

</html>

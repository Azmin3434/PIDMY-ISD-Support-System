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

    $staff_id    = $_SESSION['staff_id'];
    $equipment   = $_POST['equipment_type'];
    $model       = $_POST['model_serial_no'];
    $category    = $_POST['problem_category'];
    $description = $_POST['description'];

   
    $attachment_path = NULL;

    if (!empty($_FILES['attachment']['name'])) {
        $folder = "../uploads/";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['attachment']['name']);
        $target = $folder . $filename;

        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target)) {
            $attachment_path = $filename;
        }
    }

    $sql = "INSERT INTO troubleshoot_ticket
            (Staff_id, equipment_type, model_serial_no, problem_category, description, attachment_path, status)
            VALUES (?, ?, ?, ?, ?, ?, 'Pending')";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssss",
        $staff_id,
        $equipment,
        $model,
        $category,
        $description,
        $attachment_path
    );

    if ($stmt->execute()) {
        $message = "✅ Troubleshoot ticket submitted successfully.";
    } else {
        $message = "❌ Failed to submit ticket: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>IT Troubleshoot</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/* ===== RESET ===== */
* {margin:0; padding:0; box-sizing:border-box; font-family:'Inter',sans-serif;}
body {background:#f5f8ff; min-height:100vh; padding:20px; color:#0a2e5c; position:relative; overflow-x:hidden;}

/* ===== TOPBAR ===== */
.topbar {
    background: linear-gradient(90deg,#4cb3e9,#0a84ff);
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#fff;
    font-weight:600;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
    margin-bottom:30px;
}

/* ===== HEADER ===== */
.header {
    text-align:center;
    font-size:32px;
    font-weight:700;
    margin-bottom:40px;
}

/* ===== FORM CARD ===== */
.container {
    background:#fff;
    max-width:700px;
    margin:0 auto;
    padding:50px 40px 40px 40px;
    border-radius:25px;
    box-shadow:0 25px 60px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position:relative;
    z-index:2;
}

.container:hover {
    transform:translateY(-5px);
    box-shadow:0 35px 70px rgba(0,0,0,0.15);
}

/* ===== GRADIENT SHAPES ===== */
.shape {
    position:absolute;
    border-radius:50%;
    filter: blur(100px);
    opacity:0.6;
    z-index:1;
    animation: float 10s ease-in-out infinite;
}
.shape1 {width:250px; height:250px; background:linear-gradient(135deg,#0a84ff,#4cb3e9); top:-80px; left:-80px;}
.shape2 {width:300px; height:300px; background:linear-gradient(135deg,#4cb3e9,#0a84ff); bottom:-100px; right:-100px; animation-delay:5s;}

@keyframes float {
    0%,100% {transform: translateY(0) translateX(0);}
    50% {transform: translateY(20px) translateX(20px);}
}

/* ===== BACK BUTTON ===== */
.back-btn {
    display:inline-block;
    margin-bottom:20px;
    color:#0a84ff;
    text-decoration:none;
    font-weight:600;
}
.back-btn:hover {text-decoration:underline;}

/* ===== FORM ELEMENTS ===== */
h2 {text-align:center; margin-bottom:30px; color:#0a2e5c;}
.message {text-align:center; margin-bottom:20px; font-weight:600; color:#0a84ff;}
label {display:block; margin-top:15px; font-weight:600; color:#333;}
input,textarea,select {width:100%; padding:14px; margin-top:6px; border-radius:12px; border:1px solid #ccc; font-size:14px; transition:all 0.3s ease;}
input:focus,textarea:focus,select:focus {outline:none; border-color:#0a84ff; box-shadow:0 0 12px rgba(10,132,255,0.3);}
textarea {min-height:100px; resize:vertical;}

/* ===== SUBMIT BUTTON ===== */
button {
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
    transition:all 0.3s ease;
}

button:hover {
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(10,132,255,0.4);
}

/* ===== RESPONSIVE ===== */
@media screen and (max-width:768px){
    .container {padding:35px 20px;}
    h2 {font-size:26px;}
}
</style>
</head>
<body>

<div class="shape shape1"></div>
<div class="shape shape2"></div>

<div class="topbar">
    <span>IT Troubleshoot</span>
    <span>Staff ID: <?= htmlspecialchars($_SESSION['staff_id']) ?></span>
</div>

<div class="header">Submit IT Troubleshoot</div>

<div class="container">
    <a href="../dashboard.php" class="back-btn">&#8592; Back to Dashboard</a>

    <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Equipment Type</label>
        <select name="equipment_type" required>
            <option value="">-- Select --</option>
            <option value="Laptop">Laptop</option>
            <option value="Printer">Printer</option>
            <option value="Other">Other</option>
        </select>

        <label>Model / Serial Number</label>
        <input type="text" name="model_serial_no">

        <label>Problem Category</label>
        <select name="problem_category" required>
            <option value="">-- Select --</option>
            <option value="Hardware">Hardware</option>
            <option value="Software">Software</option>
            <option value="Connectivity">Connectivity</option>
        </select>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <label>Attachment (optional)</label>
        <input type="file" name="attachment">

        <button type="submit">Submit Ticket</button>
    </form>
</div>

</body>
</html>

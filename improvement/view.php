<?php
session_start();
require '../connection.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) die("Invalid request");

$stmt = $conn->prepare("
    SELECT *
    FROM system_improvement
    WHERE Improvement_id = ? AND Staff_id = ?
");
$stmt->bind_param("is", $id, $_SESSION['staff_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) die("Record not found");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Improvement Details</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Inter', sans-serif;
    background: #f5f8ff;
    margin: 0;
    padding: 40px;
}

.card {
    max-width: 700px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #0a2e5c;
}

h3 {
    color: #0a84ff;
    margin-top: 25px;
    margin-bottom: 10px;
}

.item {
    margin-bottom: 18px;
}

.label {
    font-weight: 600;
    color: #0a84ff;
    display: block;
    margin-bottom: 5px;
}

.item a {
    color: #0a84ff;
    text-decoration: none;
    font-weight: 600;
}

.item a:hover {
    text-decoration: underline;
}

.back-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 20px;
    background: linear-gradient(45deg,#0a84ff,#4cb3e9);
    border-radius: 10px;
    color: #fff;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.back-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0,132,255,0.4);
}

small {
    display: block;
    color: #4a4a4a;
    margin-top: 6px;
    font-size: 13px;
}
</style>
</head>
<body>

<div class="card">
<h2>System Improvement</h2>

<div class="item"><span class="label">System:</span> <?= htmlspecialchars($row['System_name']) ?></div>
<div class="item"><span class="label">Current Issue:</span><br><?= nl2br(htmlspecialchars($row['Current_issue'])) ?></div>
<div class="item"><span class="label">Suggestion:</span><br><?= nl2br(htmlspecialchars($row['Improvement_suggestion'])) ?></div>
<div class="item"><span class="label">Benefits:</span><br><?= nl2br(htmlspecialchars($row['Expected_benefits'])) ?></div>
<div class="item"><span class="label">Status:</span> <?= $row['status'] ?></div>

<?php if (!empty($row['attachment'])): ?>
<div class="item">
    <span class="label">Attachment:</span>
    <a href="../download.php?type=improvement&id=<?= $row['Improvement_id'] ?>">Download</a>
</div>
<?php endif; ?>

<?php if (!empty($row['admin_comment'])): ?>
<hr>
<h3>Admin Comment</h3>
<p><?= nl2br(htmlspecialchars($row['admin_comment'])) ?></p>
<small>Updated: <?= $row['comment_date'] ?></small>
<?php endif; ?>

<a href="../dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>



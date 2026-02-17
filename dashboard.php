<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit;
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$staff_id = $_SESSION['staff_id'];

/* ===============================
   UNIFIED DASHBOARD QUERY
================================ */
$sql = "
    SELECT 
        'Troubleshoot' AS type,
        ticket_id AS ref_id,
        problem_category AS title,
        status,
        date_submitted AS submitted_date
    FROM troubleshoot_ticket
    WHERE Staff_id = ?

    UNION ALL

    SELECT
        'Improvement' AS type,
        improvement_id AS ref_id,
        System_name AS title,
        status,
        Date_submitted
    FROM system_improvement
    WHERE Staff_id = ?

    UNION ALL

    SELECT
        'Innovation' AS type,
        Proposal_id AS ref_id,
        Proposal_title AS title,
        status,
        Date_submitted
    FROM system_innovation
    WHERE Staff_id = ?

    ORDER BY submitted_date DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $staff_id, $staff_id, $staff_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PIDMY ISD Support System</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/* ===== RESET ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

/* ===== BODY ===== */
body {
    background: #f5f8ff;
    color: #0a2e5c;
    min-height: 100vh;
}

/* ===== TOPBAR ===== */
.topbar {
    background: linear-gradient(90deg, #4cb3e9, #0a84ff);
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.logout-btn {
    background: #ff6b6b;
    border: none;
    padding: 10px 18px;
    border-radius: 12px;
    color: #fff;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 600;
}

.logout-btn:hover {
    background: #e63946;
    transform: translateY(-2px);
}

/* ===== HERO SECTION ===== */
.hero {
    background: linear-gradient(135deg, #4cb3e9 0%, #0a84ff 100%);
    color: #fff;
    text-align: center;
    padding: 80px 20px 60px 20px;
    border-radius: 0 0 50% 50% / 50%;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.hero h1 {
    font-size: 42px;
    margin-bottom: 15px;
}

.hero p {
    font-size: 18px;
    color: #e0f0ff;
}

/* ===== CARDS ===== */
.card-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
    padding: 40px 20px;
}

.card {
    background: #fff;
    width: 300px;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    text-align: center;
    padding: 25px 20px;
}

.card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 25px 45px rgba(0,0,0,0.15);
}

.card-icon {
    font-size: 60px;
    margin-bottom: 20px;
    color: #0a84ff;
}

.card h3 {
    margin-bottom: 10px;
    font-size: 22px;
    color: #0a2e5c;
}

.card p {
    font-size: 15px;
    color: #4a4a4a;
    margin-bottom: 20px;
}

.card a {
    text-decoration: none;
    display: inline-block;
    padding: 10px 18px;
    border-radius: 8px;
    background: #0a84ff;
    color: #fff;
    font-weight: 600;
    transition: all 0.3s ease;
}

.card a:hover {
    background: #4cb3e9;
}

/* ===== DASHBOARD TABLE ===== */
h2 {
    text-align: center;
    margin: 50px 0 25px 0;
    color: #0a2e5c;
}

.table-wrapper {
    width: 95%;
    margin: 0 auto 60px auto;
    max-height: 260px; /* Approx 5 rows */
    overflow-y: auto;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.ticket-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
}

.ticket-table th,
.ticket-table td {
    padding: 16px 20px;
    text-align: left;
}

.ticket-table th {
    position: sticky;
    top: 0;
    background: #0a84ff;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
}

.ticket-table tr {
    transition: all 0.2s ease;
}

.ticket-table tr:nth-child(even) {
    background: #f2f6ff;
}

.ticket-table tr:hover {
    background: #dbe8ff;
    cursor: pointer;
}

/* ===== FOOTER ===== */
footer {
    text-align: center;
    padding: 14px;
    font-size: 14px;
    color: #0a2e5c;
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
    <span>Staff ID: <?= htmlspecialchars($staff_id) ?></span>
    <a href="?logout=1"><button class="logout-btn">Logout</button></a>
</div>

<!-- HERO SECTION -->
<div class="hero">
    <h1>Welcome to PIDMY ISD Support System</h1>
    <p>Track your submissions, manage system improvements, and explore innovative solutions in one place.</p>
</div>

<!-- CARDS -->
<div class="card-container">

    <div class="card" onclick="location.href='troubleshoot/add.php'">
        <i class="fas fa-tools card-icon"></i>
        <h3>Troubleshoot</h3>
        <p>Submit and track tickets for system issues.</p>
        <a href="troubleshoot/add.php">Submit New →</a>
    </div>

    <div class="card" onclick="location.href='innovation/add.php'">
        <i class="fas fa-lightbulb card-icon"></i>
        <h3>System Innovation</h3>
        <p>Explore new features and creative solutions.</p>
        <a href="innovation/add.php">Submit New →</a>
    </div>

    <div class="card" onclick="location.href='improvement/add.php'">
        <i class="fas fa-chart-line card-icon"></i>
        <h3>System Improvement</h3>
        <p>Submit and track your system improvement proposals.</p>
        <a href="improvement/add.php">Submit New →</a>
    </div>

</div>

<!-- DASHBOARD TABLE -->
<h2>My Submissions</h2>

<div class="table-wrapper">
<table class="ticket-table" id="trackingTable">
    <thead>
        <tr>
            <th onclick="sortTable(0)">Type</th>
            <th onclick="sortTable(1)">Reference ID</th>
            <th onclick="sortTable(2)">Title / Issue</th>
            <th onclick="sortTable(3)">Status</th>
            <th onclick="sortTable(4)">Date Submitted</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr onclick="
                    if ('<?= $row['type'] ?>' === 'Troubleshoot')
                        location.href='troubleshoot/view.php?id=<?= $row['ref_id'] ?>';
                    else if ('<?= $row['type'] ?>' === 'Improvement')
                        location.href='improvement/view.php?id=<?= $row['ref_id'] ?>';
                    else
                        location.href='innovation/view.php?id=<?= $row['ref_id'] ?>';
                ">
                    <td><?= $row['type'] ?></td>
                    <td><?= $row['ref_id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['submitted_date'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align:center;">No records found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

<!-- FOOTER -->
<footer>© <?= date('Y') ?> PIDMY ISD. All Rights Reserved.</footer>

<!-- SORT SCRIPT -->
<script>
let sortDir = true;
function sortTable(n) {
    const table = document.getElementById("trackingTable");
    const rows = Array.from(table.tBodies[0].rows);
    sortDir = !sortDir;

    rows.sort((a, b) => {
        let x = a.cells[n].innerText.toLowerCase();
        let y = b.cells[n].innerText.toLowerCase();
        return sortDir ? x.localeCompare(y) : y.localeCompare(x);
    });

    rows.forEach(row => table.tBodies[0].appendChild(row));
}
</script>

</body>
</html>



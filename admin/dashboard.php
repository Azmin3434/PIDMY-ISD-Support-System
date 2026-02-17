<?php
require 'auth.php';
require '../connection.php';

/* ===============================
   GET STATUS COUNTS
================================ */
function getCounts($conn, $table, $idColumn) {
    $sql = "
        SELECT status, COUNT(*) as total
        FROM $table
        GROUP BY status
    ";
    $result = $conn->query($sql);

    $data = [
        'Pending' => 0,
        'In Progress' => 0,
        'Completed' => 0
    ];

    while ($row = $result->fetch_assoc()) {
        $data[$row['status']] = $row['total'];
    }

    return $data;
}

$troubleshoot = getCounts($conn, 'troubleshoot_ticket', 'ticket_id');
$improvement  = getCounts($conn, 'system_improvement', 'Improvement_id');
$innovation   = getCounts($conn, 'system_innovation', 'Proposal_id');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background: #f5f8ff;
    color: #0a2e5c;
    min-height: 100vh;
    padding: 20px;
}

/* ===== TOPBAR ===== */
.topbar {
    background: linear-gradient(90deg, #4cb3e9, #0a84ff);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-radius: 12px;
}

.logout-btn {
    background: #ff6b6b;
    border: none;
    padding: 10px 18px;
    border-radius: 12px;
    color: #fff;
    cursor: pointer;
    font-weight: 600;
}

.logout-btn:hover {
    background: #e63946;
}

/* ===== HEADER ===== */
.header {
    font-size: 36px;
    font-weight: 700;
    margin: 30px 0;
    text-align: center;
}

/* ===== CHART SECTION ===== */
.chart-box {
    background: #fff;
    border-radius: 25px;
    padding: 20px;
    max-width: 700px;       /* width limit */
    max-height: 700px;      /* height limit */
    margin: 0 auto 50px auto;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    overflow: hidden;       /* prevent content overflow */
}

.chart-box h3 {
    text-align: center;
    margin-bottom: 15px;
    font-size: 20px; /* slightly smaller font */
}

.filter {
    text-align: center;
    margin-bottom: 15px;
}

select {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-weight: 600;
    font-size: 14px;
}

/* ===== CARDS ===== */
.card-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.card {
    background: #fff;
    width: 250px; /* slightly smaller cards */
    border-radius: 25px;
    padding: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: 0.3s;
    text-align: center;
}

.card:hover {
    transform: translateY(-5px);
}

.card i {
    font-size: 45px; /* slightly smaller icon */
    color: #0a84ff;
    margin-bottom: 12px;
}

.card h3 {
    margin-bottom: 8px;
    font-size: 18px;
}

.card p {
    font-size: 14px;
}

/* ===== CANVAS ===== */
#statusChart {
    width: 100% !important;
    height: 400px !important; /* fixed canvas height */
}
</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <span>Admin Dashboard</span>
    <a href="../login.php?logout=1">
        <button class="logout-btn">Logout</button>
    </a>
</div>

<!-- HEADER -->
<div class="header">Admin Control Panel</div>

<!-- CARDS -->
<div class="card-container">
    <div class="card" onclick="location.href='troubleshoot.php'">
        <i class="fas fa-tools"></i>
        <h3>Manage Troubleshoot</h3>
        <p>All IT troubleshooting tickets.</p>
    </div>

    <div class="card" onclick="location.href='improvement.php'">
        <i class="fas fa-chart-line"></i>
        <h3>System Improvement</h3>
        <p>Improvement proposals.</p>
    </div>

    <div class="card" onclick="location.href='innovation.php'">
        <i class="fas fa-lightbulb"></i>
        <h3>System Innovation</h3>
        <p>Innovation ideas & features.</p>
    </div>
</div>
<br/>
<br/>
<!-- GRAPH -->
<div class="chart-box">
    <h3>Ticket Status Overview</h3>

    <div class="filter">
        <select id="moduleFilter">
            <option value="troubleshoot">Troubleshoot</option>
            <option value="improvement">Improvement</option>
            <option value="innovation">Innovation</option>
        </select>
    </div>

    <canvas id="statusChart"></canvas>
</div>


<script>
const dataSets = {
    troubleshoot: <?= json_encode(array_values($troubleshoot)) ?>,
    improvement: <?= json_encode(array_values($improvement)) ?>,
    innovation: <?= json_encode(array_values($innovation)) ?>
};

const ctx = document.getElementById('statusChart').getContext('2d');

let chart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'In Progress', 'Completed'],
        datasets: [{
            data: dataSets.troubleshoot,
            backgroundColor: ['#f1c40f', '#3498db', '#2ecc71']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

document.getElementById('moduleFilter').addEventListener('change', function () {
    chart.data.datasets[0].data = dataSets[this.value];
    chart.update();
});
</script>

</body>
</html>

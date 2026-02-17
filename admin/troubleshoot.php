<?php
require 'auth.php';
require '../connection.php';

$result = $conn->query("SELECT * FROM troubleshoot_ticket ORDER BY date_submitted DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin – Troubleshoot Tickets</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Inter', sans-serif;
    background: #f5f8ff;
    margin: 0;
    padding: 30px;
    color: #0a2e5c;
}

/* Card container */
.card {
    width: 100%;
    max-width: 100%;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    box-sizing: border-box;
}

/* Header */
h2 {
    text-align: center;
    margin-bottom: 15px;
    color: #0a84ff;
}

/* Back button */
.back-btn {
    display: inline-block;
    margin-bottom: 20px;
    padding: 8px 15px;
    background: #0a84ff;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
}

.back-btn:hover {
    background: #4cb3e9;
}

/* Scrollable table wrapper */
.table-wrapper {
    overflow-y: auto;
    max-height: 600px;
    border-radius: 12px;
    border: 1px solid #ddd;
}

/* Table styles */
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px 15px;
    text-align: left;
}

th {
    background: #0a84ff;
    color: #fff;
    font-weight: 600;
    position: sticky;
    top: 0;
    z-index: 1;
}

tr:nth-child(even) {
    background: #f2f6ff;
}

tr:hover {
    background: #dbe8ff;
}

/* Form inside table */
select, textarea, button {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border-radius: 8px;
    border: 1px solid #0a84ff;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    box-sizing: border-box;
}

button {
    background: linear-gradient(45deg,#0a84ff,#4cb3e9);
    color: #fff;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: 0.3s ease;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0,132,255,0.4);
}

/* Attachment link */
a {
    color: #0a84ff;
    text-decoration: none;
    font-weight: 600;
}

a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="card">
<a href="dashboard.php" class="back-btn">&larr; Back to Dashboard</a>
<h2>Admin – Troubleshoot Tickets</h2>

<div class="table-wrapper">
<table>
<tr>
    <th>ID</th>
    <th>Staff</th>
    <th>Equipment</th>
    <th>Model</th>
    <th>Category</th>
    <th>Description</th>
    <th>Attachment</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['ticket_id'] ?></td>
    <td><?= $row['Staff_id'] ?></td>
    <td><?= htmlspecialchars($row['equipment_type']) ?></td>
    <td><?= htmlspecialchars($row['model_serial_no']) ?></td>
    <td><?= htmlspecialchars($row['problem_category']) ?></td>
    <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
    <td>
        <?php if (!empty($row['attachment_path'])): ?>
            <a href="download.php?type=troubleshoot&id=<?= $row['ticket_id'] ?>">📥 Download</a>
        <?php else: ?>
            No File
        <?php endif; ?>
    </td>
    <td><?= $row['date_submitted'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <form method="POST" action="update_status.php">
            <input type="hidden" name="type" value="troubleshoot">
            <input type="hidden" name="id" value="<?= $row['ticket_id'] ?>">
            <select name="status" required>
                <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option value="In Progress" <?= $row['status']=='In Progress'?'selected':'' ?>>In Progress</option>
                <option value="Completed" <?= $row['status']=='Completed'?'selected':'' ?>>Completed</option>
            </select>
            <textarea name="admin_comment" rows="3" placeholder="Admin comment..."><?= htmlspecialchars($row['admin_comment'] ?? '') ?></textarea>
            <button type="submit">Update</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>

</body>
</html>



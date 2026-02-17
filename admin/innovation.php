<?php
require 'auth.php';
require '../connection.php';

$result = $conn->query("SELECT * FROM system_innovation ORDER BY date_submitted DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin – System Innovation</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Inter', sans-serif;
    background: #f5f8ff;
    margin: 0;
    padding: 30px;
    color: #0a2e5c;
}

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

h2 {
    text-align: center;
    margin-bottom: 15px;
    color: #0a84ff;
}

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

.table-wrapper {
    overflow-y: auto;
    max-height: 600px;
    border-radius: 12px;
    border: 1px solid #ddd;
}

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
<h2>Admin – System Innovation</h2>

<div class="table-wrapper">
<table>
<tr>
    <th>ID</th>
    <th>Staff</th>
    <th>Title</th>
    <th>Description</th>
    <th>Attachment</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['Proposal_id'] ?></td>
    <td><?= $row['Staff_id'] ?></td>
    <td><?= htmlspecialchars($row['proposal_title']) ?></td>
    <td><?= nl2br(htmlspecialchars($row['proposal_description'])) ?></td>
    <td>
        <?php if (!empty($row['attachment_path'])): ?>
            <a href="download.php?type=innovation&id=<?= $row['Proposal_id'] ?>">📥 Download</a>
        <?php else: ?>
            No File
        <?php endif; ?>
    </td>
    <td><?= $row['date_submitted'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <form method="POST" action="update_status.php">
            <input type="hidden" name="type" value="innovation">
            <input type="hidden" name="id" value="<?= $row['Proposal_id'] ?>">
            <select name="status">
                <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option value="In Progress" <?= $row['status']=='In Progress'?'selected':'' ?>>In Progress</option>
                <option value="Completed" <?= $row['status']=='Completed'?'selected':'' ?>>Completed</option>
            </select>
            <textarea name="admin_comment" rows="3"><?= htmlspecialchars($row['admin_comment'] ?? '') ?></textarea>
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


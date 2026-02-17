<?php
session_start();
require '../connection.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: ../login.php");
    exit();
}

$staff_id = $_SESSION['staff_id'];

$sql = "SELECT Proposal_id, Proposal_title, Date_submitted
        FROM system_innovation
        WHERE Staff_id = ?
        ORDER BY Date_submitted DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $staff_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>My System Innovations</title>
<style>
body {
    font-family: Arial;
    background: #f2f6ff;
    padding: 40px;
}
table {
    width: 90%;
    margin: auto;
    border-collapse: collapse;
    background: white;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}
th {
    background: #0a84ff;
    color: white;
}
tr:hover {
    background: #eef4ff;
}
</style>
</head>
<body>

<h2 align="center">My System Innovations</h2>

<table>
<tr>
    <th>ID</th>
    <th>System Name</th>
    <th>Status</th>
    <th>Date Submitted</th>
</tr>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['Proposal_id']; ?></td>
            <td><?= htmlspecialchars($row['Proposal_title']); ?></td>
            <td><?= $row['Date_submitted']; ?></td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="4" align="center">No innovation submitted yet.</td>
    </tr>
<?php endif; ?>

</table>

</body>
</html>

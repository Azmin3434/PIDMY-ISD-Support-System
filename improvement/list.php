<?php
session_start();
require '../connection.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: ../login.php");
    exit();
}

$staff_id = $_SESSION['staff_id'];

$sql = "SELECT Improvement_id, title, status, date_submitted
        FROM system_improvement
        WHERE Staff_id = ?
        ORDER BY date_submitted DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $staff_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>My System Improvements</title>
<style>
body {
    font-family: Arial;
    background: #eef3ff;
    padding: 40px;
}
table {
    width: 80%;
    margin: auto;
    border-collapse: collapse;
    background: white;
}
th, td {
    padding: 12px;
    border: 1px solid #ccc;
}
th {
    background: #0a84ff;
    color: white;
}
</style>
</head>
<body>

<h2 align="center">My System Improvements</h2>

<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Status</th>
    <th>Date Submitted</th>
</tr>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['Improvement_id']; ?></td>
        <td><?= htmlspecialchars($row['title']); ?></td>
        <td><?= $row['status']; ?></td>
        <td><?= $row['date_submitted']; ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="4" align="center">No improvements submitted.</td>
</tr>
<?php endif; ?>

</table>

</body>
</html>

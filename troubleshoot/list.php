<?php
session_start();
require '../connection.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: ../login.php");
    exit();
}

$staff_id = $_SESSION['staff_id'];

$sql = "SELECT ticket_id, equipment_type, problem_category, date_submitted
        FROM troubleshoot_ticket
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
<title>My Troubleshoot Tickets</title>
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
    text-align: left;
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

<h2 align="center">My Troubleshoot Tickets</h2>

<table>
<tr>
    <th>Ticket ID</th>
    <th>Equipment</th>
    <th>Category</th>
    <th>Date Submitted</th>
</tr>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['ticket_id']; ?></td>
            <td><?= $row['equipment_type']; ?></td>
            <td><?= $row['problem_category']; ?></td>
            <td><?= $row['date_submitted']; ?></td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="4" align="center">No troubleshoot tickets found.</td>
    </tr>
<?php endif; ?>

</table>

</body>
</html>

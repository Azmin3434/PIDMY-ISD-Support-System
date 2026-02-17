<?php
session_start();
require '../connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    die("Access denied");
}

$id      = $_POST['id'];
$type    = $_POST['type'];
$status  = $_POST['status'];
$comment = $_POST['admin_comment'] ?? null;

switch ($type) {
    case 'troubleshoot':
        $sql = "UPDATE troubleshoot_ticket
                SET status=?, admin_comment=?, comment_date=NOW()
                WHERE ticket_id=?";
        break;

    case 'improvement':
        $sql = "UPDATE system_improvement
                SET status=?, admin_comment=?, comment_date=NOW()
                WHERE Improvement_id=?";
        break;

    case 'innovation':
        $sql = "UPDATE system_innovation
                SET status=?, admin_comment=?, comment_date=NOW()
                WHERE Proposal_id=?";
        break;

    default:
        die("Invalid type");
}

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $status, $comment, $id);
$stmt->execute();

header("Location: ".$_SERVER['HTTP_REFERER']);
exit;

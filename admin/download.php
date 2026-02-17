<?php
require 'auth.php';
require '../connection.php';

if (!isset($_GET['type'], $_GET['id'])) {
    die("Invalid request");
}

$type = $_GET['type'];
$id   = (int)$_GET['id'];

switch ($type) {

    case 'innovation':
        $sql = "SELECT attachment_path FROM system_innovation WHERE Proposal_id = ?";
        $isFilePath = true; // Read from file path
        $folder = "../uploads/"; // adjust if needed
        break;

    case 'troubleshoot':
        // <-- Make sure this column exists in your table
        $sql = "SELECT attachment_path FROM troubleshoot_ticket WHERE ticket_id = ?";
        $isFilePath = true; // BLOB
        $folder = "../uploads/";
        break;

    default:
        die("Invalid request");
}

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($file);
$stmt->fetch();
$stmt->close();

if (!$file) {
    die("No attachment found");
}

if ($isFilePath) {
    $filepath = $folder . $file;
    if (!file_exists($filepath)) {
        die("File does not exist");
    }

    header("Content-Description: File Transfer");
    header("Content-Type: application/octet-stream");
    header("Content-Disposition: attachment; filename=" . basename($filepath));
    header("Expires: 0");
    header("Cache-Control: must-revalidate");
    header("Pragma: public");
    header("Content-Length: " . filesize($filepath));
    readfile($filepath);
    exit;
}

// BLOB output
header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename={$type}_{$id}");
header("Expires: 0");
header("Cache-Control: must-revalidate");
header("Pragma: public");
header("Content-Length: " . strlen($file));
echo $file;
exit;
?>

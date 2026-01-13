<?php
session_start();

// Ensure user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Include DB connection
require_once '../connection.php';

// Validate GET ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: announcement.php?error=invalid_id");
    exit();
}

$id = intval($_GET['id']);

// Prepare delete query
$query = "DELETE FROM announcements WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: announcement.php?deleted=1");
    exit();
} else {
    $stmt->close();
    header("Location: announcement.php?error=delete_failed");
    exit();
}
?>
a
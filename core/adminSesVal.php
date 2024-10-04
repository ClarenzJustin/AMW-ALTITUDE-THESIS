<?php
session_start();
require('../core/db.php');

if (!isset($_SESSION['username'])) {
    header("Location: ../views/admin.php");
    exit();
}

$username = $_SESSION['username'];
$statusSQL = "SELECT Status FROM accounts WHERE Username = ?";
$statusStmt = $conn->prepare($statusSQL);
$statusStmt->bind_param("s", $username);
$statusStmt->execute();
$result = $statusStmt->get_result();
$status = $result->fetch_assoc()['Status'];

if ($status !== 'Online') {
    header("Location:../views/admin.php");
    exit();
}

$statusStmt->close();
$conn->close();
?>
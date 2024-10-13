<?php
session_start();
require('../core/db.php');

// Check if user is logged in by verifying if Acc_ID exists in the session
if (!isset($_SESSION['Acc_ID'])) {
    header("Location: ../index.php");
    exit();
}

// You can keep the logic that checks the user's online status if needed
$username = $_SESSION['username'];
$statusSQL = "SELECT Status FROM accounts WHERE Username = ?";
$statusStmt = $conn->prepare($statusSQL);
$statusStmt->bind_param("s", $username);
$statusStmt->execute();
$result = $statusStmt->get_result();
$status = $result->fetch_assoc()['Status'];

if ($status !== 'Online') {
    header("Location: ../index.php");
    exit();
}

$statusStmt->close();
$conn->close();
?>

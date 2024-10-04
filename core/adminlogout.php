<?php
session_start();
require('db.php');

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    $updateStatusSQL = "UPDATE accounts SET Status = 'Offline' WHERE Username = ?";
    $updateStatusStmt = $conn->prepare($updateStatusSQL);
    $updateStatusStmt->bind_param("s", $username);
    $updateStatusStmt->execute();
    $updateStatusStmt->close();
}

session_unset();
session_destroy();
header("Location: ../views/admin.php");
exit();
?>
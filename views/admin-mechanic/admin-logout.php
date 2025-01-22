<?php
session_start();
include('vendor/inc/config.php');

if (isset($_SESSION['a_id'])) {
    $user_id = $_SESSION['a_id'];

    $stmt = $mysqli->prepare("UPDATE accounts SET Status = 'Offline' WHERE Acc_ID = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
    } else {
        error_log("Error updating status: " . $stmt->error);
    }
    $stmt->close();
}

unset($_SESSION['a_id']);
session_destroy();
header("Location: ../../index.php");
exit;
?>
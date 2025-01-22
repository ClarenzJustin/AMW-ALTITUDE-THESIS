<?php
require('db.php');
session_start();
include('vendor/inc/config.php');

$username = $_POST['userName'];
$password = $_POST['password'];

$loginSQL = "SELECT Acc_ID, Password, Username, Acc_Type, Status FROM accounts WHERE Username = ?";
$loginstmt = $conn->prepare($loginSQL);
$loginstmt->bind_param("s", $username);
$loginstmt->execute();

$result = $loginstmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['Password'])) {

        $status = htmlspecialchars($row['Status']);
        $acc_type = $row['Acc_Type'];

        if ($status === "Online") {
            $_SESSION['login_error'] = 'Access Denied: Account Already Logged In';
            header("Location: ../index.php");
            exit();
        } else {
            $_SESSION['a_id'] = $row['Acc_ID'];
            $_SESSION['Acc_ID'] = $row['Acc_ID'];
            $_SESSION['username'] = $row['Username'];
            $_SESSION['acc_type'] = $acc_type;

            $updateStatusSQL = "UPDATE accounts SET Status = 'Online' WHERE Username = ?";
            $updateStatusStmt = $conn->prepare($updateStatusSQL);
            $updateStatusStmt->bind_param("s", $username);
            $updateStatusStmt->execute();
            $updateStatusStmt->close();

            if ($acc_type === 'CarOwner') {
                header("Location: ../views/homepage.php");
            } elseif ($acc_type === 'Mechanic') {
                header("Location: ../views/admin-mechanic/mechanic/index.php");
            } elseif ($acc_type === 'Admin') {
                header("Location: ../views/admin-mechanic/admin-dashboard.php");
            }
            exit();
        }
    } else {
        $_SESSION['login_error'] = 'Access Denied: Incorrect Password';
        header("Location: ../index.php");
        exit();
    }
} else {
    $_SESSION['login_error'] = 'Access Denied: Account Not Found';
    header("Location: ../index.php");
    exit();
}

$loginstmt->close();
$conn->close();
?>
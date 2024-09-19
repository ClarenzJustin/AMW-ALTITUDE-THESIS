<?php
require('db.php');
session_start();

$username = $_POST['userName'];
$password = $_POST['password'];

$loginSQL = "SELECT Password, Username, Acc_Type
             FROM accounts WHERE Username = ?";

$loginstmt = $conn->prepare($loginSQL);
$loginstmt->bind_param("s", $username);
$loginstmt->execute();

$result = $loginstmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['Password'])) {

        $_SESSION['username'] = $row['Username'];
        $_SESSION['acc_type'] = $row['Acc_Type'];

        $updateStatusSQL = "UPDATE accounts SET Status = 'Online' WHERE Username = ?";
        $updateStatusStmt = $conn->prepare($updateStatusSQL);
        $updateStatusStmt->bind_param("s", $username);
        $updateStatusStmt->execute();
        $updateStatusStmt->close();

        header("Location: ../views/homepage.php?username=" . urlencode($row['Username']) . "&acc_type=" . urlencode($row['Acc_Type']));
        exit();
    } else {
        echo "<script>
               alert('Invalid username or password');
               window.location.href = '../views/login.php';
              </script>";
    }
} else {
    echo "<script>
           alert('Account not found');
           window.location.href = '../views/login.php';
          </script>";
}

$loginstmt->close();
$conn->close();
?>
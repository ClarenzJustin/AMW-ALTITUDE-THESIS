<?php
require('db.php');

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
        header("Location: ../views/homepage.php?username=" . urlencode($row['Username']) . "&acc_type=" . urlencode($row['Acc_Type']));
        exit();
    } else {
        echo "Invalid username or password";
    }
} else {
    echo "Account not found";
}

$loginstmt->close();
$conn->close();
?>
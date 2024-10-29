<?php
require('db.php');
session_start();

$username = $_POST['userName'];
$password = $_POST['password'];

// Modify query to select Acc_ID along with other fields
$loginSQL = "SELECT Acc_ID, Password, Username, Acc_Type, Status FROM accounts WHERE Username = ?";

$loginstmt = $conn->prepare($loginSQL);
$loginstmt->bind_param("s", $username);
$loginstmt->execute();

$result = $loginstmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['Password'])) {

        $status = htmlspecialchars($row['Status']);

        if ($status === "Online"){
            echo "<script>
                    alert('Sorry, your account is currently logged in in another device.')
                    window.location.href = '../views/login.php';
                  </script>";
        } else {

            // Store Acc_ID, Username, and Acc_Type in session
            $_SESSION['Acc_ID'] = $row['Acc_ID'];
            $_SESSION['username'] = $row['Username'];
            $_SESSION['acc_type'] = $row['Acc_Type'];

            // Update user status to 'Online'
            $updateStatusSQL = "UPDATE accounts SET Status = 'Online' WHERE Username = ?";
            $updateStatusStmt = $conn->prepare($updateStatusSQL);
            $updateStatusStmt->bind_param("s", $username);
            $updateStatusStmt->execute();
            $updateStatusStmt->close();

            // Redirect to homepage with the username and account type
            header("Location: ../views/homepage.php?username=" . urlencode($row['Username']) . "&acc_type=" . urlencode($row['Acc_Type']));
            exit();
        }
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

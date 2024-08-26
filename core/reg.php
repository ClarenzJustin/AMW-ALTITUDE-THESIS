<?php
include 'db.php';

$errors = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fName = $_POST['fName'];
    $lName = $_POST['lName'];
    $username = $_POST['userName'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $pNum = $_POST['pNum'];

    // Set default values
    $forgot_pass = 0;
    $status = 'Offline';
    $acc_type = 'Mechanic';
    $mech_status = 'Off Duty';

    if ($password !== $cpassword) {
        $errors[] = "Password and confirm password do not match";
    }

    if (strlen($password) < 8 || strlen($password) > 16) {
        $errors[] = "Password must be 8 to 16 characters in length";
    }

    $checkUsernameSql = "SELECT COUNT(*) FROM accounts WHERE Username = ?";
    $checkUsernameStmt = $conn->prepare($checkUsernameSql);
    $checkUsernameStmt->bind_param("s", $username);
    $checkUsernameStmt->execute();
    $checkUsernameStmt->bind_result($usernameCount);
    $checkUsernameStmt->fetch();
    $checkUsernameStmt->close();

    if ($usernameCount > 0) {
        $errors[] = "Username already taken";
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sqlAcc = "INSERT INTO accounts (Username, Password, Forgot_Pass, Status, Acc_Type) VALUES (?, ?, ?, ?, ?)";
        $stmtAcc = $conn->prepare($sqlAcc);
        $stmtAcc->bind_param("sssss", $username, $hashedPassword, $forgot_pass, $status, $acc_type);

        if ($stmtAcc->execute()) {
            $acc_id = $stmtAcc->insert_id;

            $sqlMech = "INSERT INTO mechanic_credentials (Acc_ID, F_Name, L_Name, Phone_Number, Status) VALUES (?, ?, ?, ?, ?)";
            $stmtMech = $conn->prepare($sqlMech);
            $stmtMech->bind_param("issss", $acc_id, $fName, $lName, $pNum, $mech_status);

            if ($stmtMech->execute()) {
                echo "<script>
                        alert('Account Successfully Registered');
                        window.location.href = '../index.php';
                      </script>";
            } else {
                $errors[] = $stmtMech->error;
            }
            $stmtMech->close();
        } else {
            $errors[] = $stmtAcc->error;
        }
        $stmtAcc->close();
    }
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<script>alert('$error');
                   window.location.href = '../views/register.php';
            </script>";
        }
    }
    $conn->close();
}
?>


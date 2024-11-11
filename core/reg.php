<?php
include 'db.php';

$fName = '';
$lName = '';
$username = '';
$password = '';
$cpassword = '';
$pNum = '';

$errors = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fName = isset($_POST['fName']) ? $_POST['fName'] : '';
    $lName = isset($_POST['lName']) ? $_POST['lName'] : '';
    $username = isset($_POST['userName']) ? $_POST['userName'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $cpassword = isset($_POST['cpassword']) ? $_POST['cpassword'] : '';
    $pNum = isset($_POST['pNum']) ? $_POST['pNum'] : ''; // This should be treated as a string (which it already is)

    // Set default values
    $forgot_pass = 0;
    $status = 'Offline';
    $acc_type = 'CarOwner';
    $pfp = 'sample';  // Default profile picture

    $nameWarning = '';
    // Function to validate names and username
    function containsInvalidCharacters($input) {
        return !preg_match('/^[a-zA-Z.-]+$/', $input) || empty($input);
    }

    // Validate first name, last name, and for invalid characters
    if (containsInvalidCharacters($fName) || containsInvalidCharacters($lName)) {
        $errors[] = "Invalid characters are not allowed!";
    }

    // Validate password
    if ($password !== $cpassword) {
        $errors[] = "Password and confirm password do not match";
    }

    if (strlen($password) < 8 || strlen($password) > 16) {
        $errors[] = "Password must be 8 to 16 characters in length";
    }

    // Check if username already exists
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
        // Hash the password for secure storage
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into accounts table
        $sqlAcc = "INSERT INTO accounts (Username, Password, Forgot_Pass, Status, Acc_Type) VALUES (?, ?, ?, ?, ?)";
        $stmtAcc = $conn->prepare($sqlAcc);
        $stmtAcc->bind_param("sssss", $username, $hashedPassword, $forgot_pass, $status, $acc_type);

        if ($stmtAcc->execute()) {
            $acc_id = $stmtAcc->insert_id;  // Get the last inserted ID

            // Insert into car_owner_credentials (handling Phone_Number as a string)
            $sqlUser = "INSERT INTO car_owner_credentials (Acc_ID, F_Name, L_Name, Phone_Number, Address) VALUES (?, ?, ?, ?, ?)";
            $stmtUser = $conn->prepare($sqlUser);
            $stmtUser->bind_param("issss", $acc_id, $fName, $lName, $pNum, $address);  // pNum is a string

            if ($stmtUser->execute()) {
                // Registration successful
                echo "<script>
                        alert('Account Successfully Registered');
                        window.location.href = '../index.php';
                      </script>";
            } else {
                // Handle user insert error
                $errors[] = $stmtUser->error;
            }
            $stmtUser->close();
        } else {
            // Handle account insert error
            $errors[] = $stmtAcc->error;
        }
        $stmtAcc->close();
    }

    // Handle and display errors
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

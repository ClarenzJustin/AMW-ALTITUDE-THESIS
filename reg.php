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

    // Prepare and execute the insertion into the `accounts` table
    $sql = "INSERT INTO accounts (Username, Password, Forgot_Pass, Status, Acc_Type) VALUES (?, ?, ?, ?, ?)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssss", $username, $password, $forgot_pass, $status, $acc_type);
        $stmt->execute();

        $acc_id = $stmt->insert_id;
        $stmt->close();

        $sql = "INSERT INTO mechanic_credentials (Acc_ID, F_Name, L_Name, Phone_Number, Status) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("issss", $acc_id, $fName, $lName, $pNum, $mech_status);
            $stmt->execute();
            $stmt->close();
        } else {
            echo 'Error preparing statement for mechanic_credentials.';
        }
    } else {
        echo 'Error preparing statement for accounts.';
    }
    echo 'Registration successful!';
}

$conn->close();
?>

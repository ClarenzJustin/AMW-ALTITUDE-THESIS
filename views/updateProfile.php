<?php
require('../core/sessionValidation.php');
require('../core/db.php');

// Set header to JSON for AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    // Check if Acc_ID is set in the session
    if (!isset($_SESSION['Acc_ID'])) {
        echo json_encode(["success" => false, "message" => "You are not logged in."]);
        exit();
    }

    $userId = $_SESSION['Acc_ID'];

    // Retrieve and sanitize input values
    $fname = $_POST['fname'] ?? '';
    $lname = $_POST['lname'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $address = $_POST['address'] ?? '';

    // Check if username is already taken by another user
    $usernameCheckSql = "SELECT Acc_ID FROM accounts WHERE Username = ? AND Acc_ID != ?";
    $usernameCheckStmt = $conn->prepare($usernameCheckSql);
    $usernameCheckStmt->bind_param("si", $username, $userId);
    $usernameCheckStmt->execute();
    $usernameCheckStmt->store_result();

    if ($usernameCheckStmt->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Username is already taken."]);
        $usernameCheckStmt->close();
        exit();
    }
    $usernameCheckStmt->close();

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Update user details
    $updateSql = "UPDATE car_owner_credentials AS c
                  INNER JOIN accounts AS a ON c.Acc_ID = a.Acc_ID
                  SET c.F_Name = ?, c.L_Name = ?, c.Phone_Number = ?, c.Address = ?, a.Username = ?, a.Password = ?
                  WHERE c.Acc_ID = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("ssssssi", $fname, $lname, $mobile, $address, $username, $hashedPassword, $userId);

    if ($updateStmt->execute()) {
        echo json_encode(["success" => true, "message" => "Profile updated successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update profile"]);
    }

    $updateStmt->close();
    $conn->close();
    
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <script src="../assets/js/updateProfile.js"></script>
</head>
<body class="update-profile">
    <div class="update-header">
        <h1>Update Profile</h1>
    </div>

    <div class="update-container">
        <form id="updateProfileForm" method="POST" enctype="multipart/form-data">
            <div class="update-field">
                <span class="label">First Name</span>
                <input type="text" id="fname" name="fname" required>
            </div>
            
            <div class="update-field">
                <span class="label">Last Name</span>
                <input type="text" id="lname" name="lname" required>
            </div>
            
            <div class="update-field">
                <span class="label">Mobile</span>
                <input type="tel" id="mobile" name="mobile" required>
            </div>

            <div class="update-field">
                <span class="label">Username</span>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="update-field">
                <span class="label">Password</span>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="update-field">
                <span class="label">Confirm New Password</span>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
            </div>

            <div class="update-field">
                <span class="label">Address</span>
                <input type="text" id="address" name="address">
            </div>
            
            <button class="btn" type="submit">Update</button>
            <button class="btn" type="button" onclick="location.href='profile_form.php'">Back</button>
        </form>
    </div>

    <div class="home-footer">
        <button class="home-footer-button" onclick="location.href='homepage.php'">
            <img src="../assets/images/home.png" alt="Home">
            <span>Home</span>
        </button>
        <button class="home-footer-button" onclick="location.href='myAppointments.php'">
            <img src="../assets/images/user-appoint.png" alt="Appointments">
            <span>Appointments</span>
        </button>
        <button class="home-footer-button" onclick="location.href='carRegister.php'">
            <img src="../assets/images/car-register.png" alt="Car Register">
            <span>Vehicle</span>
        </button>
        <button class="home-footer-button" onclick="location.href='profile_form.php'">
            <img src="../assets/images/user-profile.png" alt="Profile">
            <span>Profile</span>
        </button>
    </div>
</body>
</html>

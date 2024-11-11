<?php
require('../core/sessionValidation.php');
require('../core/db.php');

header('Content-Type: application/json');

// Set inactivity timeout duration (600 seconds = 10 minutes)
$inactivityLimit = 600;

// Check if last activity is set and if the timeout period has passed
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactivityLimit)) {
    // Destroy session and log out user if inactive for too long
    session_unset();
    session_destroy();
    header("Location: ../core/logout.php"); // Redirect to logout page
    exit();
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['oldPassword'])) { // If updating the password
        // Handle only password update
        $userId = $_SESSION['Acc_ID'];
        $oldPassword = $_POST['oldPassword'] ?? '';
        $newPassword = $_POST['newPassword'] ?? '';
        $confirmPassword = $_POST['confirmPassword'] ?? '';

        // Validate password length and matching
        if (strlen($newPassword) < 8 || strlen($newPassword) > 16) {
            echo json_encode(["success" => false, "message" => "Password must be between 8 and 16 characters."]);
            exit();
        }

        if ($newPassword !== $confirmPassword) {
            echo json_encode(["success" => false, "message" => "Passwords do not match."]);
            exit();
        }

        // Verify old password
        $checkPasswordSql = "SELECT Password FROM accounts WHERE Acc_ID = ?";
        $stmt = $conn->prepare($checkPasswordSql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (!password_verify($oldPassword, $user['Password'])) {
                echo json_encode(["success" => false, "message" => "Old password is incorrect."]);
                exit();
            }
        } else {
            echo json_encode(["success" => false, "message" => "User not found."]);
            exit();
        }
        $stmt->close();

        // Start a transaction to update the password
        $conn->begin_transaction();

        try {
            // Hash the new password
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

            // Update password in the database and set status to 'Offline'
            $updatePasswordSql = "UPDATE accounts SET Password = ?, Status = 'Offline' WHERE Acc_ID = ?";
            $stmt = $conn->prepare($updatePasswordSql);
            $stmt->bind_param("si", $hashedPassword, $userId);

            if ($stmt->execute()) {
                $conn->commit();
                echo json_encode(["success" => true, "message" => "Password updated successfully. Please log in again."]);
                session_destroy(); // Log the user out
            } else {
                $conn->rollback();
                echo json_encode(["success" => false, "message" => "Failed to update password."]);
            }

            $stmt->close();
            $conn->close();
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
            $conn->close();
        }
        exit();

    } else { // If updating profile information only
        $userId = $_SESSION['Acc_ID'];
        $fname = $_POST['fname'] ?? '';
        $lname = $_POST['lname'] ?? '';
        $mobile = $_POST['mobile'] ?? '';
        $username = $_POST['username'] ?? '';
        $address = $_POST['address'] ?? '';

        // Start a transaction for updating profile
        $conn->begin_transaction();

        try {
            // Check if username has changed
            $currentUsername = $_SESSION['username'];
            if ($username !== $currentUsername) {
                $statusSql = "UPDATE accounts SET Status = 'Offline' WHERE Acc_ID = ?";
                $statusStmt = $conn->prepare($statusSql);
                $statusStmt->bind_param("i", $userId);
                $statusStmt->execute();
                $statusStmt->close();
            }

            // Update user details
            $updateProfileSql = "UPDATE car_owner_credentials AS c
                                 INNER JOIN accounts AS a ON c.Acc_ID = a.Acc_ID
                                 SET c.F_Name = ?, c.L_Name = ?, c.Phone_Number = ?, c.Address = ?, a.Username = ?
                                 WHERE c.Acc_ID = ?";
            $stmt = $conn->prepare($updateProfileSql);
            $stmt->bind_param("sssssi", $fname, $lname, $mobile, $address, $username, $userId);

            if ($stmt->execute()) {
                $conn->commit();
                $_SESSION['username'] = $username;

                if ($username !== $currentUsername) {
                    echo json_encode(["success" => true, "message" => "Profile updated successfully. Please log in with your new username."]);
                    session_destroy();
                } else {
                    echo json_encode(["success" => true, "message" => "Profile updated successfully."]);
                }
            } else {
                $conn->rollback();
                echo json_encode(["success" => false, "message" => "Failed to update profile."]);
            }

            $stmt->close();
            $conn->close();
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
            $conn->close();
        }
        exit();
    }
} elseif (isset($_GET['getUserData']) && $_GET['getUserData'] === 'true') {
    // Serve current user data
    if (!isset($_SESSION['Acc_ID'])) {
        echo json_encode(["success" => false, "message" => "You are not logged in."]);
        exit();
    }

    $userId = $_SESSION['Acc_ID'];
    $query = "SELECT c.F_Name, c.L_Name, c.Phone_Number, c.Address, a.Username FROM car_owner_credentials AS c
              INNER JOIN accounts AS a ON c.Acc_ID = a.Acc_ID
              WHERE c.Acc_ID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode(["success" => true, "data" => $data]);
    } else {
        echo json_encode(["success" => false, "message" => "User data not found."]);
    }

    $stmt->close();
    $conn->close();
    exit();
}

// Change content-type to text/html for serving the HTML form
header('Content-Type: text/html');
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
        <!-- Profile Update Form -->
        <form id="updateProfileForm" method="POST">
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
                <span class="label">Address</span>
                <input type="text" id="address" name="address">
            </div>
            <button class="btn" type="submit">Update</button>
        </form>

        <!-- Button to Show Password Update Form -->
        <button class="btn" id="showPasswordFields">Update Password</button>

        <!-- Password Update Form (Hidden Initially) -->
        <form id="updatePasswordForm" method="POST" style="display: none;">
            <div class="update-field">
                <span class="label">Old Password</span>
                <input type="password" id="oldPassword" name="oldPassword" required>
            </div>
            <div class="update-field">
                <span class="label">New Password</span>
                <input type="password" id="newPassword" name="newPassword" required>
            </div>
            <div class="update-field">
                <span class="label">Confirm New Password</span>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
            </div>
            <button class="btn" type="submit">Update Password</button>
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

    <script>
        // Set inactivity limit in milliseconds (600000ms = 10 minutes)
        const inactivityLimit = 600000;
        let inactivityTimer;

        // Function to reset the inactivity timer
        function resetInactivityTimer() {
            // Clear existing timer
            clearTimeout(inactivityTimer);

            // Set a new timer that redirects after inactivity
            inactivityTimer = setTimeout(() => {
                window.location.href = '../core/logout.php';
            }, inactivityLimit);
        }

        // Event listeners for resetting the timer on user activity
        window.onload = resetInactivityTimer;
        document.onmousemove = resetInactivityTimer;
        document.onkeypress = resetInactivityTimer;
        document.onscroll = resetInactivityTimer;
    </script>
</body>
</html>

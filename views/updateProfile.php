<?php
require('../core/sessionValidation.php');
require('../core/db.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['Acc_ID'])) {
        echo json_encode(["success" => false, "message" => "You are not logged in."]);
        exit();
    }

    $userId = $_SESSION['Acc_ID'];
    $fname = $_POST['fname'] ?? '';
    $lname = $_POST['lname'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $address = $_POST['address'] ?? '';
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $conn->begin_transaction();

    try {
        $query = "SELECT a.Username, c.Phone_Number FROM accounts AS a
                  INNER JOIN car_owner_credentials AS c ON a.Acc_ID = c.Acc_ID
                  WHERE a.Acc_ID = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $userData = $result->fetch_assoc();
        $currentUsername = $userData['Username'];
        $currentPhoneNumber = $userData['Phone_Number'];
        $stmt->close();

        if ($username !== $currentUsername) {
            $checkUsernameQuery = "SELECT 1 FROM accounts WHERE Username = ?";
            $stmt = $conn->prepare($checkUsernameQuery);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                echo json_encode(["success" => false, "message" => "Username is not available."]);
                exit();
            }
            $stmt->close();
        }

        if ($mobile !== $currentPhoneNumber) {
            $checkPhoneQuery = "SELECT 1 FROM car_owner_credentials WHERE Phone_Number = ?";
            $stmt = $conn->prepare($checkPhoneQuery);
            $stmt->bind_param("s", $mobile);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                echo json_encode(["success" => false, "message" => "Phone number is already in use."]);
                exit();
            }
            $stmt->close();
        }

        if ($username !== $currentUsername) {
            $statusSql = "UPDATE accounts SET Status = 'Offline' WHERE Acc_ID = ?";
            $statusStmt = $conn->prepare($statusSql);
            $statusStmt->bind_param("i", $userId);
            $statusStmt->execute();
            $statusStmt->close();
        }

        $updateSql = "UPDATE car_owner_credentials AS c
                      INNER JOIN accounts AS a ON c.Acc_ID = a.Acc_ID
                      SET c.F_Name = ?, c.L_Name = ?, c.Phone_Number = ?, c.Address = ?, a.Username = ?, a.Password = ?
                      WHERE c.Acc_ID = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("ssssssi", $fname, $lname, $mobile, $address, $username, $hashedPassword, $userId);

        if ($updateStmt->execute()) {
            $conn->commit();
            if ($username === $currentUsername) {
                $statusSql = "UPDATE accounts SET Status = 'Online' WHERE Acc_ID = ?";
                $statusStmt = $conn->prepare($statusSql);
                $statusStmt->bind_param("i", $userId);
                $statusStmt->execute();
                $statusStmt->close();
            }

            $_SESSION['username'] = $username;

            echo json_encode(["success" => true, "message" => "Profile updated successfully."]);
        } else {
            $conn->rollback();
            echo json_encode(["success" => false, "message" => "Failed to update profile"]);
        }

        $updateStmt->close();
        $conn->close();
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
        $conn->close();
    }

    exit();
} elseif (isset($_GET['getUserData']) && $_GET['getUserData'] === 'true') {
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
<script>
    window.addEventListener("beforeunload", function(event) {
        // Create an AJAX request to call the logout script
        navigator.sendBeacon("../core/logout.php");
    });</script>
</html>

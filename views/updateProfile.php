<?php
require('../core/sessionValidation.php');
require('../core/db.php');

// Check if Acc_ID is set in the session
if (!isset($_SESSION['Acc_ID'])) {
    echo "You are not logged in.";
    exit;
}

// Initialize variables with default values to avoid undefined variable warnings
$fname = '';
$lname = '';
$mobile = '';

// Fetch user data based on session Acc_ID
$userId = $_SESSION['Acc_ID'];

$sql = "SELECT F_Name, L_Name, Phone_Number FROM car_owner_credentials WHERE Acc_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $fname = $user['F_Name'];
    $lname = $user['L_Name'];
    $mobile = $user['Phone_Number'];
}

// Handle form submission for updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $mobile = $_POST['mobile'];

    // Update user details
    $updateSql = "UPDATE car_owner_credentials SET F_Name = ?, L_Name = ?, Phone_Number = ? WHERE Acc_ID = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param('sssi', $fname, $lname, $mobile, $userId);

    // Handle JSON response for all cases (since the request is coming from fetch())
    if ($updateStmt->execute()) {
        echo "<script>
        alert('Account Updated Successfuly');
        window.location.href = '../views/homepage.php';
       </script>";
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update profile"]);
    }
    exit; // Prevent further execution after sending JSON response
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
                <input type="text" id="fname" name="fname" value="<?php echo htmlspecialchars($fname); ?>" required>
            </div>
            
            <div class="update-field">
                <span class="label">Last Name</span>
                <input type="text" id="lname" name="lname" value="<?php echo htmlspecialchars($lname); ?>" required>
            </div>
            
            <div class="update-field">
                <span class="label">Mobile</span>
                <input type="tel" id="mobile" name="mobile" value="<?php echo htmlspecialchars($mobile); ?>" required>
            </div>

            <div class="update-field">
                <span class="label">Update Profile Picture</span>
                <input type="file" accept="image/jpeg, image/png, image/jpg" id="file-path" name="profile_picture">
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

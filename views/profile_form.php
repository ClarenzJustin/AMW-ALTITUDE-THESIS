<?php
require('../core/sessionValidation.php');
require('../core/profile.php');
require('../core/db.php');

$loggedInAccID = $_SESSION['Acc_ID']; 

// Query to check if any cars owned by the user have appointments not marked as "Done"
$disableButtonQuery = "
    SELECT 1 
    FROM appointments a
    INNER JOIN car_information c ON a.Car_ID = c.Car_ID
    INNER JOIN car_owner_credentials co ON c.CarOwner_ID = co.CarOwner_ID
    WHERE co.Acc_ID = ? AND a.Status != 'Done'
    LIMIT 1
";

$disableButtonStmt = $conn->prepare($disableButtonQuery);
$disableButtonStmt->bind_param("i", $loggedInAccID);
$disableButtonStmt->execute();
$disableButtonResult = $disableButtonStmt->get_result();
$disableUpdate = ($disableButtonResult->num_rows > 0); // If a result exists, disable the button

$disableButtonStmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        /* Styling for disabled button */
        button:disabled {
            background-color: gainsboro;
            color: gray;
            cursor: not-allowed;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body class="profile-page">
    <div class="profile-header">
        <h1>Profile</h1>
    </div>

    <div class="profile-container">

        <div class="profile-field">
            <span class="label">First Name</span>
            <span class="value"><?php echo htmlspecialchars($firstName); ?></span>
        </div>

        <div class="profile-field">
            <span class="label">Last Name</span>
            <span class="value"><?php echo htmlspecialchars($lastName); ?></span>
        </div>

        <div class="profile-field">
            <span class="label">Mobile Number</span>
            <span class="value"><?php echo htmlspecialchars($mobileNumber); ?></span>
        </div>

        <div class="profile-field">
            <span class="label">Address</span>
            <span class="value"><?php echo htmlspecialchars($address); ?></span>
        </div>

        <!-- Disable button if there are appointments not marked as "Done" -->
        <button id="updateProfile" class="btn" alt="updateProfile" <?php echo $disableUpdate ? 'disabled' : ''; ?>>Update Profile</button>
        <div class="profile-dropdown">
            <button class="btn" type="button" onclick="location.href='carRegister.php'">Register a Vehicle</button>
        </div>
        <button class="btn" type="button" onclick="location.href='../core/logout.php'">Logout</button>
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
    <button class="home-footer-button" onclick="location.href='estimates.php'">
        <img src="../assets/images/calculator.png" alt="Estimation">
        <span>Estimation</span>
    </button>
    <button class="home-footer-button" onclick="location.href='carList.php'">
            <img src="../assets/images/car-register.png" alt="Car Register">
            <span>Your Vehicles</span>
    </button>
    <button class="home-footer-button" onclick="location.href='profile_form.php'">
        <img src="../assets/images/user-profile.png" alt="Profile">
        <span>Profile</span>
    </button>
</div>
    <script src="../assets/js/profileForm.js"></script>
</body>
</html>

<?php
$conn->close();
?>

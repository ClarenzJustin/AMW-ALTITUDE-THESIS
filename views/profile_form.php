<?php
require('../core/sessionValidation.php');
require('../core/profile.php');
require('../core/db.php');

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

$loggedInAccID = $_SESSION['Acc_ID']; 
$carQuery = "SELECT Plate_Num FROM car_information WHERE CarOwner_ID = (SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?)";
$carStmt = $conn->prepare($carQuery);
$carStmt->bind_param("i", $loggedInAccID);
$carStmt->execute();
$carResult = $carStmt->get_result();

$cars = [];
while ($carRow = $carResult->fetch_assoc()) {
    $cars[] = $carRow['Plate_Num'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="profile-page">
    <div class="profile-header">
        <h1>Profile</h1>
    </div>

    <div class="profile-container">
        <img src="../assets/images/Logo3.png" alt="Logo2">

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

        <button id="updateProfile" class="btn" alt="updateProfile">Update Profile</button>
        <div class="profile-dropdown">
            <button class="btn" type="button" onclick="location.href='carList.php'">List of Cars</button>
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
    <script src="../assets/js/profileForm.js"></script>
</body>
</html>

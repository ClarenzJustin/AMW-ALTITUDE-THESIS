<?php
require('../core/sessionValidation.php');
require('../core/db.php');

// Set inactivity timeout duration (600 seconds = 10 minutes)
$inactivityLimit = 600;

// Check if last activity is set and if the timeout period has passed
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactivityLimit)) {
    // Destroy session and log out user if inactive for too long
    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
      
        $updateStatusSQL = "UPDATE accounts SET Status = 'Offline' Where Username = ?";
        $updateStatusStmt = $conn->prepare($updateStatusSQL);
        $updateStatusStmt->bind_param("s", $username);
        $updateStatusStmt->execute();
        $updateStatusStmt->close();
      
        session_unset();
        session_destroy();
      }

    session_unset();
    session_destroy();
    header("Location: ../core/logout.php"); // Redirect to logout page
    exit();
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();

$loggedInAccID = $_SESSION['Acc_ID']; 

$carOwnerQuery = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
$carOwnerStmt = $conn->prepare($carOwnerQuery);
$carOwnerStmt->bind_param("i", $loggedInAccID);
$carOwnerStmt->execute();
$carOwnerResult = $carOwnerStmt->get_result();

if ($carOwnerResult->num_rows > 0) {
    $carOwnerRow = $carOwnerResult->fetch_assoc();
    $carOwnerID = $carOwnerRow['CarOwner_ID'];

    $carQuery = "SELECT Plate_Num FROM car_information WHERE CarOwner_ID = ?";
    $carStmt = $conn->prepare($carQuery);
    $carStmt->bind_param("i", $carOwnerID);
    $carStmt->execute();
    $carResult = $carStmt->get_result();

    $plateNumbers = [];
    
    while ($carRow = $carResult->fetch_assoc()) {
        $plateNumbers[] = $carRow['Plate_Num'];
    }
} else {
    $plateNumbers = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/service.css">
</head>
<body class="homepage-body">
    <div class="header-home">
        <img src="../assets/images/Logo2.png" alt="Logo2">
        <h1>Good day, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    </div>

    <div class="service-main-content">
        <h2>Maintenances by Autobarts</h2>
        <div class="service-container" id="serviceList">
            <button class="#" onclick="location.href='Preventive.php'">
                <img src="../assets/images/Preventive.png" alt="Preventive">
                <span>Preventive Maintenance</span>
            </button>
        </div>
        <div class="service-container" id="serviceList">
            <button class="#" onclick="location.href='Corrective.php'">
                <img src="../assets/images/Corrective.png" alt="Corrective">
                <span>Corrective Maintenance</span>
            </button>
        </div>
        <div class="service-container" id="serviceList">
            <button class="#" onclick="location.href='conBased.php'">
                <img src="../assets/images/Condition-Based.png" alt="ConditionBased">
                <span>Condition-Based Maintenance</span>
            </button>
        </div>
        <div class="service-container" id="serviceList">
            <button class="#" onclick="location.href='Scheduled.php'">
                <img src="../assets/images/Scheduled.png" alt="Scheduled">
                <span>Scheduled Maintenance</span>
            </button>
        </div>
        <div class="service-container" id="serviceList">
            <<button class="#" onclick="location.href='Emergency.php'">
                <img src="../assets/images/Emergency.png" alt="Emergency">
                <span>Emergency Maintenance</span>
            </button>
        </div>
        <div class="service-container" id="serviceList">
            <button class="#" onclick="location.href='Predictive.php'">
                <img src="../assets/images/Predictive.png" alt="Predictive">
                <span>Predictive Maintenance</span>
            </button>
        </div>
    </div>

    <div class="service-dimmed-background" style="display: none;" onclick="closePopup()"></div>
    <div class="service-popup-container" style="display: none;">
        <button class="popup-close-button" onclick="closePopup()">×</button>
        <h2>Choose Mode of Appointment</h2>
        <div class="service-button-container">
            <button class="service-button" onclick="redirectToServicePage('homeServ.php')">Home Service</button>
        <button class="service-button" onclick="redirectToServicePage('shopServ.php')">Shop Appointment</button>
        </div>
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
    <button class="home-footer-button" onclick="location.href='carRegister.php'">
        <img src="../assets/images/car-register.png" alt="Car Register">
        <span>Vehicle</span>
    </button>
    <button class="home-footer-button" onclick="location.href='profile_form.php'">
        <img src="../assets/images/user-profile.png" alt="Profile">
        <span>Profile</span>
    </button>
</div>

    <script src="../assets/js/homepage.js"></script>
    <script>
        // Function to filter services based on user input in the search bar
        function filterServices() {
            const searchInput = document.getElementById('serviceSearch').value.toLowerCase();
            const serviceCards = document.getElementsByClassName('service-card');

            for (let card of serviceCards) {
                const description = card.getAttribute('data-description');
                if (description.indexOf(searchInput) > -1) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            }
        }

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

<?php
require('../core/sessionValidation.php');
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Registration</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    
</head>
<body class="carRegister_body">

<div class="carRegistration-header">
    <h1>Vehicle Registration</h1>
</div>


<div class="carRegister_container">
    <form id="carRegisterForm" method="POST" action="../core/carReg.php">
        <label for="carManufacturer">Vehicle Manufacturer</label>
        <select id="carManufacturer" name="carManufacturer" required>
            <option value="">Select Manufacturer</option>
        </select>

        <label for="carModel">Vehicle Model</label>
        <select id="carModel" name="carModel" required>
            <option value="">Select Model</option>
        </select>

        <label for="fuelType">Fuel Type</label>
        <input type="text" id="fuelType" name="fuelType" placeholder="Enter Fuel Type" required>

        <label for="yearModel">Year Model</label>
        <input type="number" id="yearModel" name="yearModel" min="1990" max="2025" placeholder="Year Model" required>

        <script>
            function toUpperCase(element){
                element.value = element.value.toUpperCase();
            }
        </script>
        <label for="plateNumber">Plate Number</label>
        <input type="text" id="plateNumber" name="plateNumber" placeholder="Enter Plate Number"
               oninput="toUpperCase(this)">

        <button type="submit">Register Vehicle</button>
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
<script src="../assets/js/carRegister.js"></script>

</body>
</html>


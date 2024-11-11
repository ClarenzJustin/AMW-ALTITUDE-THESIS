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
    <title>Request a Service</title>
    <link rel="stylesheet" href="../assets/css/service.css">
</head>
<body class="service-body">

    <div class="service-navbar">
        Request a Service
    </div>

    <div class="service-dimmed-background"></div>

    <div class="service-popup-container">
        <h2>Choose Mode of Appointment</h2>
        <div class="service-button-container">
            <button class="service-button" onclick="location.href='homeServ.php'">Home Service</button>
            <button class="service-button" onclick="location.href='shopServ.php'">Shop Appointment</button>
        </div>
    </div>

    <div class="service-footer">
        <button class="service-footer-button" onclick="location.href='homepage.php'">
            <img src="../assets/images/home.png" alt="Home">
            <span>Home</span>
        </button>
        <button class="service-footer-button" onclick="location.href='views/servRequest.php'">
            <img src="../assets/images/request.png" alt="Request">
            <span>Request</span>
        </button>
        <button class="service-footer-button" onclick="location.href='../core/logout.php'">
            <img src="../assets/images/logout.png" alt="Logout">
            <span>Logout</span>
        </button>
    </div>

</body>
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
</html>

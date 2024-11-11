<?php
require('../core/sessionValidation.php');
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
    window.addEventListener("beforeunload", function(event) {
        // Create an AJAX request to call the logout script
        navigator.sendBeacon("../core/logout.php");
    });
</script>
</html>

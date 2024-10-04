<?php
require('../core/adminSesVal.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="homepage-body">
    <div class="header-home">
        <img src="../assets/images/Logo2.png" alt="Logo2">
    </div>

    <div class="container-home">
        <h1>Good Morning, Admin!</h1>
        <div class="adminbox">
            <img src="../assets/images/insurance.png" alt="insurance">
            <button class="information" onclick="window.location.href='carMechanics.php'" alt="information">Car Mechanics</button>
        </div>
        <div class="adminbox">
            <img src="../assets/images/sedan.png" alt="sedan">
            <button class="information" onclick="window.location.href='adminApps.php'" alt="information">APPOINTMENTS</button>
        </div>
    </div>

    <div class="footer-home">
        <button class="footer-button" onclick="window.location.href='adminServices.php'" alt="services-home">
            <img src="../assets/images/services.png" alt="servicesButton">
            Services
        </button>
        <button class="footer-button" onclick="window.location.href='adminRecords.php'" alt="records-home">
            <img src="../assets/images/request.png" alt="recordsButton">
            Records
        </button>
        <button class="footer-button" onclick="window.location.href='../core/adminlogout.php'" alt="logout-home">
            <img src="../assets/images/logout.png" alt="logoutButton">
            Logout
        </button>
    </div>
</body>
</html>

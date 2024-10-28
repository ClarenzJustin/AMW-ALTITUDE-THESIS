<?php
require('../core/sessionValidation.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="homepage-body">
    <div class="header-home">
        <img src="../assets/images/Logo2.png" alt="Logo2">
    </div>

    <div class="container-home">
        <h1>Goodmorning, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <a href="profile_form.php" div class="profile-pic"></a></div>
        <div class="box">
            <img src="../assets/images/car.png" alt="sedan">
            <button id ="carRegister" class="carRegister" alt="carRegister">Register New Car Information</button>
        </div>
        <div class="box">
            <img src="../assets/images/appointment.png" alt="id">
            <button id ="appointment" class="appointment" alt="appointment">My Appointments</button>
        </div>
    </div>

    <div class="home-footer">
        <button class="home-footer-button" onclick="location.href='homepage.php'">
            <img src="../assets/images/home.png" alt="Home">
            <span>Home</span>
        </button>
        <button class="home-footer-button" onclick="location.href='servRequest.php'">
            <img src="../assets/images/request.png" alt="Request">
            <span>Request</span>
        </button>
        <button class="home-footer-button" onclick="location.href='../core/logout.php'">
            <img src="../assets/images/logout.png" alt="Logout">
            <span>Logout</span>
        </button>
    </div>
    
    <script src="../assets/js/homepage.js"></script>
</body>
</html>
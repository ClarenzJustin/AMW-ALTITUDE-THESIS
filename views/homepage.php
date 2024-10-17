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
            <img src="../assets/images/id2.png" alt="id">
            <button id ="updateProfile" class="updateProfile" alt="updateProfile">Update Profile Information</button>
        </div>
    </div>

    <div class="footer-home">
        <button class="footer-button" alt="home-home">
            <img src="../assets/images/home.png" alt="homeButton">
            Home
        </button>
        <button onclick="window.location.href='views/servRequest.php';" class="footer-button">
            <img src="../assets/images/request.png" alt="Request Button">
            Request
        </button>
        <button id="logout-home" class="footer-button" alt="logout-home">
            <img src="../assets/images/logout.png" alt="logoutButton">
            Logout
        </button>
    </div>

    <script src="../assets/js/homepage.js"></script>

</body>
</html>
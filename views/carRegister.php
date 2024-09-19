<?php
require('../core/sessionValidation.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Register</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="carRegister-body">
    <div class="inv-navbar">
        <button id="back-button" onclick="window.location.href='homepage.php'">Back</button> 
    </div>

    <div id="content-wrapper">
        <h1 id="topQuestion">Which car do you drive?</>
        <select name="car-dropdown" id="car-dropdown">
            <!-- car-dropdown options -->
        </select>
        <div id="register-container">
            <!-- Mga Generated Boxes dito mapupunta -->
        </div>
    </div>

    <script src="../assets/js/carRegister.js"></script>
</body>
</html>
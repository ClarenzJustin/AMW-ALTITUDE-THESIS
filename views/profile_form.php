<?php
require('../core/sessionValidation.php');
require('../core/profile.php'); // This file should fetch the user data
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
        <span class="value"><?php echo $firstName; ?></span>
      </div>

      <div class="profile-field">
        <span class="label">Last Name</span>
        <span class="value"><?php echo $lastName; ?></span>
      </div>

      <div class="profile-field">
        <span class="label">Mobile Number</span>
        <span class="value"><?php echo $mobileNumber; ?></span>
      </div>

      <button id ="updateProfile" class="btn" alt="updateProfile">Update Profile </button>
      <button id ="carList" class="btn" alt="carList">List of Cars</button>
    </div>

    <script src="../assets/js/profileForm.js"></script>
</body>
</html>

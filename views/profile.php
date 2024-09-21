<?php
require('../core/sessionValidation.php');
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
        <span class="value" id="firstName"></span>
      </div>

      <div class="profile-field">
        <span class="label">Last Name</span>
        <span class="value" id="lastName"></span>
      </div>
      
      <div class="profile-field">
        <span class="label">Mobile Number</span>
        <span class="value" id="mobileNumber"></span>
      </div>

      <button class="btn">Edit Profile</button>
      <button class="btn">List of Cars</button>
    </div>
</body>
</html>


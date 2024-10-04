<?php
require('../core/sessionValidation.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="update-profile">
    <div class="update-header">
        <h1>Update Profile</h1>
    </div>

    <div class="update-container">
        <div class="update-field">
            <span class="label">First Name</span>
            <input type="text" id="fname">
         </div>
         
        <div class="update-field">
            <span class="label">Last Name</span>
            <input type="text" id="lname">
        </div>
        
        <div class="update-field">
            <span class="label">Mobile</span>
            <input type="tel" id="mobile">
        </div>

        <div class="update-field">
            <span class="label">Update Profile Picture</span>
            <input type="file" accept="image/jpeg, image/png, image/jpg" id="file-path">
        </div>
        
        <button class="btn">Update Profile</button>
    </div>
</body>
</html>
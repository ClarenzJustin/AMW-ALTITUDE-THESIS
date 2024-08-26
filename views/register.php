<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <div class="overlay" id="overlay"></div>
    <div class="container">
        <form class="registration-form" id="registration-form" action="../core/reg.php" method="POST">
            <h1>Registration</h1>
            <input type="text" id="fName" name="fName" placeholder="First Name" required>
            <input type="text" id="lName" name="lName" placeholder="Last Name" required>
            <input type="text" id="userName" name="userName" placeholder="Username" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <input type="password" id="cpassword" name="cpassword" placeholder="Confirm Password" required>
            <input type="tel" id="pNum" name="pNum" placeholder="Phone Number" required>
            <button type="submit">Register</button>
        </form>
    </div>

<!--
    <div class="popup" id="popup">
        <div class="popup-content">
            <img src="../assets/images/check.png" alt="Check Logo" class="check-logo">
            <h1>Success!</h1>
            <h2>Thank you  for registering</h2>
            <p class="message">message</p>
            <button id="okButton">OK</button>
        </div>
    </div>
    <script src="../assets/js/register.js"></script> -->
</body>
</html>

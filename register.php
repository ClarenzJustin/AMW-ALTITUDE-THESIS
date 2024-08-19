<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="overlay" id="overlay"></div>
    <div class="container">
        <form class="registration-form" id="registrationForm">
            <h1>Registration</h1>
            <input type="text" placeholder="First Name" required>
            <input type="text" placeholder="Last Name" required>
            <input type="text" placeholder="Username" required>
            <input type="password" placeholder="Password" required>
            <input type="confirmPassword" placeholder="Confirm Password" required>
            <input type="tel" placeholder="Phone Number" required>
            <button type="submit">Register</button>
        </form>
    </div>

    <div class="popup" id="popup">
        <div class="popup-content">
            <img src="images\check.png" alt="Check Logo" class="check-logo">
            <h1>Success!</h1>
            <h2>Thank you  for registering</h2>
            <p class="message">message</p>
            <button id="okButton">OK</button>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>

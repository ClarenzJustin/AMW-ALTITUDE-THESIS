<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

<div class="logo-container">
            <img src="../assets/images/Logo.png" alt="App Logo" class="logo">
</div>

<div class="container">
    <form class="registration-form" id="registration-form" action="../core/reg.php" method="POST">

        <h1>Welcome to Altitude</h1>
        <h3> One stop auto repair shop </h3>
        
        <h6> First Name </h6>
        <input type="text" id="fName" name="fName" placeholder="First Name" required>
        <div class="error-message" id="fNameError">Invalid name!</div>
        <h6> Last Name </h6>
        <input type="text" id="lName" name="lName" placeholder="Last Name" required>
        <div class="error-message" id="lNameError">Invalid name!</div>
        <h6> Username </h6>
        <input type="text" id="userName" name="userName" placeholder="Username" required>
        <div class="error-message" id="userNameError">Invalid username! </div>
        <h6> Phone Number </h6>
        <input type="tel" id="pNum" name="pNum" placeholder="Phone Number" required>
        <h6> Password </h6>
        <input type="password" id="password" name="password" placeholder="Password" required>
        <h6> Confirm Password </h6>
        <input type="password" id="cpassword" name="cpassword" placeholder="Confirm Password" required>


        <button type="submit">Register</button>
    </form>

</div>

<script>
    function validateInput(input, errorElement) {
        const invalidChars = /[0-9\+\-\_\=]/;
        if (invalidChars.test(input.value)) {
            errorElement.style.display = 'block'; // Show error message
        } else {
            errorElement.style.display = 'none'; // Hide error message
        }
    }

    // Get input fields and error message elements
    const fNameInput = document.getElementById('fName');
    const fNameError = document.getElementById('fNameError');

    const lNameInput = document.getElementById('lName');
    const lNameError = document.getElementById('lNameError');

    const userNameInput = document.getElementById('userName');
    const userNameError = document.getElementById('userNameError');

    // Add event listeners for real-time validation
    fNameInput.addEventListener('input', () => validateInput(fNameInput, fNameError));
    lNameInput.addEventListener('input', () => validateInput(lNameInput, lNameError));
    userNameInput.addEventListener('input', () => validateInput(userNameInput, userNameError));
</script>
</body>
</html>

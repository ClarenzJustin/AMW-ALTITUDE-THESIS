<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        /* Add styles for the Terms and Conditions Modal */
        .modal {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0, 0, 0, 0.5); /* Black background with opacity */
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%; /* Could be adjusted */
            max-width: 600px;
        }

        .modal-header {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .modal-body {
            font-size: 16px;
            margin-bottom: 20px;
            max-height: 300px;
            overflow-y: auto;
        }

        .modal-footer {
            text-align: right;
        }

        .terms-btn {
            margin-top: 15px;
            cursor: pointer;
            color: #007bff;
            text-decoration: underline;
        }

        .error-message {
            color: red;
            display: none;
        }

        .modal-close {
            color: #aaa;
            text-decoration: none;
        }

        .modal-close:hover,
        .modal-close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        /* Additional styles for form elements */
        .registration-form {
            max-width: 500px;
            margin: 0 auto;
        }

        .terms-container {
            margin-bottom: 20px;
        }

        .register-btn-container {
            display: flex;
            justify-content: center;
        }

        .done-btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            opacity: 0.6;
            pointer-events: none;
        }

        .done-btn.active {
            opacity: 1;
            pointer-events: auto;
        }
    </style>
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
        
        <div class="terms-container">
            <input type="checkbox" id="agree-terms" name="agree-terms">
            <label for="agree-terms">I agree to the <span class="terms-btn" id="open-terms-btn">Terms and Conditions</span></label>
        </div>

        <div class="register-btn-container">
            <button type="submit" class="done-btn" id="done-btn" disabled>Done</button>
        </div>
    </form>
</div>

<!-- Modal for Terms and Conditions -->
<div id="terms-modal" class="modal">
    <div class="modal-content">
        <span class="modal-close" id="close-terms-btn">&times;</span>
        <div class="modal-header">Terms and Conditions</div>
        <div class="modal-body">
            <h4>Terms of Service</h4>
            <p>By registering for this service, you agree to the following terms:</p>
            <ul>
                <li>You must be 18 years or older or have a valid driver's license or be a student to secure an appointment.</li>
                <li>Services are available at both home and shop locations, subject to availability.</li>
                <li>Appointments can be canceled or rescheduled with at least 24 hours notice.</li>
                <li>All vehicles must be in a safe and drivable condition.</li>
                <li>We reserve the right to refuse service to any customer at our discretion.</li>
                <li>All services are subject to our standard warranty and limitations.</li>
                <li>Payments must be made in full before the completion of service unless other arrangements have been agreed upon.</li>
            </ul>
        </div>
    </div>
</div>

<script>
    // Terms and Conditions modal control
    const openTermsBtn = document.getElementById('open-terms-btn');
    const termsModal = document.getElementById('terms-modal');
    const closeTermsBtn = document.getElementById('close-terms-btn');
    const doneBtn = document.getElementById('done-btn');
    const agreeTermsCheckbox = document.getElementById('agree-terms');

    // Open the terms modal
    openTermsBtn.addEventListener('click', () => {
        termsModal.style.display = "block";
    });

    // Close the terms modal
    closeTermsBtn.addEventListener('click', () => {
        termsModal.style.display = "none";
    });

    // Disable or enable the Done button based on checkbox state
    agreeTermsCheckbox.addEventListener('change', () => {
        if (agreeTermsCheckbox.checked) {
            doneBtn.classList.add('active');
            doneBtn.disabled = false;
        } else {
            doneBtn.classList.remove('active');
            doneBtn.disabled = true;
        }
    });
</script>

</body>
</html>

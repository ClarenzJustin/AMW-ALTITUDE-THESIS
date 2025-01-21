<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100vw;
        height: 100vh;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.7);
        padding: 20px;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .modal-content {
        background-color: #ffffff;
        margin: auto;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        width: 90%;
        max-width: 600px;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        font-size: 20px;
        font-weight: bold;
        color: #333;
        border-bottom: 1px solid #ddd;
        padding-bottom: 10px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-body {
        font-size: 14px;
        line-height: 1.5;
        color: #555;
        max-height: 250px;
        overflow-y: auto;
        margin-bottom: 15px;
    }

    .modal-footer {
        text-align: right;
        padding-top: 10px;
        border-top: 1px solid #ddd;
        margin-top: 10px;
    }

    .terms-btn {
        display: inline-block;
        margin-top: 15px;
        cursor: pointer;
        color: #007bff;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    .terms-btn:hover {
        text-decoration: underline;
    }

    .error-message {
        color: #ff4d4f;
        font-size: 12px;
        display: none;
    }

    .modal-close {
        color: #999;
        font-size: 25px;
        text-decoration: none;
        cursor: pointer;
        position: absolute;
        top: 10px;
        right: 15px;
    }

    .modal-close:hover,
    .modal-close:focus {
        color: #333;
    }

    .registration-form {
        max-width: 90%;
        margin: 0 auto;
    }

    .terms-container {
        margin-bottom: 20px;
        font-weight: lighter;
        color: white;
        font-size: small;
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
        font-size: 14px;
    }

    .done-btn.active {
        opacity: 1;
        pointer-events: auto;
    }

    /* Mobile-specific styles */
    @media (max-width: 768px) {
        .modal-content {
            padding: 15px;
        }

        .modal-header {
            font-size: 18px;
        }

        .modal-body {
            font-size: 14px;
        }

        .terms-btn {
            font-size: 12px;
        }

        .done-btn {
            padding: 8px 16px;
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .modal-header {
            font-size: 16px;
        }

        .modal-body {
            font-size: 12px;
        }

        .done-btn {
            padding: 6px 12px;
            font-size: 12px;
        }

        .modal-close {
            font-size: 20px;
        }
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

            <h6> Address </h6>
            <input type="text" id="address" name="address" placeholder="Address" required>

            <h6> Username </h6>
            <input type="text" id="userName" name="userName" placeholder="Username" required>
            <div class="error-message" id="userNameError">Invalid username! </div>

            <h6> Phone Number </h6>
            <input type="tel" id="pNum" name="pNum" placeholder="Phone Number" pattern="[0-9]{11}" maxlength="11" required>


            <h6> Password </h6>
            <input type="password" id="password" name="password" placeholder="Password" required>

            <h6> Confirm Password </h6>
            <input type="password" id="cpassword" name="cpassword" placeholder="Confirm Password" required>

            <div class="terms-container">
                <input type="checkbox" id="agree-terms" name="agree-terms">
                <label for="agree-terms">I have read and agree to the <span class="terms-btn" id="open-terms-btn">Terms
                        and Privacy Policy.</span></label>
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
            <div class="modal-header">Terms and Privacy Policy</div>
            <div class="modal-body">
                <h4>Effective Date: 1/1/2025 </h4>
                <h4>Last Updated: 1/1/2025 </h4>

                <h4>1. Introduction</h4>
                <p>Welcome to Altitude! By using Altitude, you agree to be bound by these Terms and Privacy Policy.
                    Please read them carefully. If you do not agree to these Terms, please do not use the Website.</p>

                <h4>2. Account Registration</h4>
                <h4>2.1 Registration Process</h4>
                <p>When registering a new account, Altitude will ask to provide personal information about the user,
                    including:
                </p>
                <ul>
                    <li>Full Name</li>
                    <li>Email Address</li>
                    <li>Phone Number</li>
                    <li>Address</li>
                </ul>
                <p>Registered users should have full responsibility for maintaining the confidentiality of your account
                    information and are fully responsible for all activities that occur under the account. </p>

                <h4>2.2 Account Security</h4>
                <p>Registered users agree to notify us immediately of any unauthorized use of the account or any other
                    breach of security.
                </p>

                <h4>3. User-Submitted Content</h4>
                <h4>3.1 Vehicle Information Registration</h4>
                <p>Registered users may register information regarding their vehicle, including, but not limited to,
                    plate number, manufacturer, model and year manufactured, and other related information.
                </p>

                <h4>3.2 Prohibited Content</h4>
                <p>Registered users should agree to not upload any content that:</p>
                <ul>
                    <li>Is false, inaccurate, or misleading</li>
                    <li>Violates any third-party rights, including intellectual property rights</li>
                    <li>Contains harmful and illegal material</li>
                </ul>

                <h4>4. Feedback & Reviews</h4>
                <h4>4.1 Providing Feedback</h4>
                <p>Users may provide feedback or reviews based on their satisfaction with their experience.
                    By submitting a feedback, you agree that it becomes a property of Altitude and may be used for
                    future
                    purposes without any compensation.
                </p>

                <h4>4.2 Review Guidelines</h4>
                <p>Feedback and reviews must be honest and not violate any applicable laws or third-party rights.
                    We reserve the right to remove any feedback that violates these guidelines.
                </p>

                <h4>5. Disclaimers and Limitation of Liability</h4>
                <h4>5.1 Disclaimers</h4>
                <p>Altitude is provided on an “as is” and “as available” basis. We make no warranties or representations
                    about the accuracy or completeness of any content on the Website.</p>

                <h4>5.2 Limitation of Liability</h4>
                <p>To the maximum extent permitted by law, Altitude will not be liable for any damages arising from the
                    use or inability to use the Website or from any content uploaded by users.
                </p>

                <h4>6. Privacy Policy</h4>
                <h4>6.1 Information Collected</h4>
                <p>When using Altitude, the following information may or will be collected: </p>
                <ul>
                    <li>Personal information (Full name, Email address, Phone number, Address)</li>
                    <li>Usage Data (IP Address, Browser type, Operating system, Pages viewed, visit duration, and other
                        diagnostic data)</li>
                    <li>Feedback & Reviews</li>
                </ul>

                <h4>6.2 How Information is Used</h4>
                <p>Information collected may be used for the following purposes:</p>
                <ul>
                    <li>Account Management</li>
                    <li>Service Improvement</li>
                    <li>Communication</li>
                    <li>Legal Obligation</li>
                </ul>

                <h4>6.3 How Information is Shared</h4>
                <p>Information may be shared in the following purposes:</p>
                <ul>
                    <li>Service Providers</li>
                    <li>Legal Requirements</li>
                    <li>Business Transfers</li>
                </ul>

                <h4>6.4 User Right & Choices</h4>
                <p>With information collected, users have the following rights regarding personal data:</p>
                <ul>
                    <li>Right to access to personal data</li>
                    <li>Right to correct inaccurate information</li>
                    <li>Right to delete personal data</li>
                    <li>Right to request a copy of personal data</li>
                    <li>Right to withdraw consent at any time</li>
                </ul>

                <h4>6.5 Data Security</h4>
                <p>We implement appropriate technical and organizational security measures to protect personal data.
                    However, no internet transmission is completely secure, and we cannot guarantee absolute security.
                </p>

                <h4>6.6 Data Retention</h4>
                <p>We will retain user personal data only for as long as necessary to fulfill the purposes outlined in
                    this policy, unless a longer retention period is required or permitted by law.</p>

                <h4>7. Amendments to Terms</h4>
                <p>We may update these Terms from time to time. When we do, we will update the Effective Date at the
                    top of this page. Continued use of the Website after such updates constitutes acceptance
                    of the new Terms.</p>

                <h4>8. Contact Us</h4>
                <p>If you have any questions or concerns about these Terms and Privacy Policy, please contact us with
                    the following:</p>
                <ul>
                    <li>Phone Number: 0922 887 6800</li>
                    <li>Email Address: admin.autobarts@gmail.com</li>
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
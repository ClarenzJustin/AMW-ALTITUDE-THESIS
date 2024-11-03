<?php
require('../core/sessionValidation.php');
require('../core/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="my-appoints">
    <div class="appoints-header">
        <h1>My Appointments</h1>
    </div>
    
    <div class="tab-container">
        <div class="tab active" onclick="openTab(event, 'current')">Current</div>
        <div class="tab" onclick="openTab(event, 'done')">Done</div>
    </div>
    
    <div id="current" class="tab-content active">
        <div class="appointment-detail">
            <label>Date:</label>
            <span>2024-10-29</span>
        </div>
        <div class="appointment-detail">
            <label>Time:</label>
            <span>10:00 AM</span>
        </div>
        <div class="appointment-detail">
            <label>Type:</label>
            <span>Maintenance</span>
        </div>
        <div class="appointment-detail">
            <label>Service:</label>
            <span>Oil Change</span>
        </div>
        <div class="appointment-detail">
            <label>Mechanic:</label>
            <span>John Doe</span>
        </div>
        <div class="appointment-detail">
            <label>Expected Completion:</label>
            <span>2024-10-29, 2:00 PM</span>
        </div>
        <div class="appointment-detail">
            <label>Status:</label>
            <span>In Progress</span>
        </div>
    </div>
    
    <div id="done" class="tab-content">
        <div class="appointment-detail">
            <label>Date:</label>
            <span>2024-10-28</span>
        </div>
        <div class="appointment-detail">
            <label>Time:</label>
            <span>09:00 AM</span>
        </div>
        <div class="appointment-detail">
            <label>Type:</label>
            <span>Repair</span>
        </div>
        <div class="appointment-detail">
            <label>Service:</label>
            <span>Tire Replacement</span>
        </div>
        <div class="appointment-detail">
            <label>Mechanic:</label>
            <span>Jane Smith</span>
        </div>
        <div class="appointment-detail">
            <label>Completion Date:</label>
            <span>2024-10-28, 1:00 PM</span>
        </div>
        <div class="appointment-detail">
            <label>Status:</label>
            <span>Completed</span>
        </div>
    </div>

    <div class="home-footer">
        <button class="home-footer-button" onclick="location.href='homepage.php'">
            <img src="../assets/images/home.png" alt="Home">
            <span>Home</span>
        </button>
        <button class="home-footer-button" onclick="location.href='myAppointments.php'">
            <img src="../assets/images/user-appoint.png" alt="Appointments">
            <span>Appointments</span>
        </button>
        <button class="home-footer-button" onclick="location.href='carRegister.php'">
            <img src="../assets/images/car-register.png" alt="Car Register">
            <span>Vehicle</span>
        </button>
        <button class="home-footer-button" onclick="location.href='profile_form.php'">
            <img src="../assets/images/user-profile.png" alt="Profile">
            <span>Profile</span>
        </button>
    </div>

    <script>
        function openTab(event, tabId) {
            // Remove active class from all tabs and content
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            // Add active class to clicked tab and corresponding content
            event.currentTarget.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        }
    </script>
</body>
</html>

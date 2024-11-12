<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Service</title>
    <link rel="stylesheet" href="../assets/css/service.css">
</head>
<body class="service-body">

    <div class="service-navbar">
        Request a Service
    </div>

    <div class="service-dimmed-background"></div>

    <div class="service-popup-container">
        <h2>Choose Mode of Appointment</h2>
        <div class="service-button-container">
            <button class="service-button" onclick="location.href='homeServ.php'">Home Service</button>
            <button class="service-button" onclick="location.href='shopServ.php'">Shop Appointment</button>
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
    <button class="home-footer-button" onclick="location.href='estimates.php'">
        <img src="../assets/images/calculator.png" alt="Estimation">
        <span>Estimation</span>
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

</body>
</html>

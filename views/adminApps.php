<?php
require('../core/sessionValidation.php');
require('../core/db.php');

$query = "SELECT * FROM appointments";
$result = mysqli_query($conn, $query);
$appointments = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $appointments[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments Management</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="homepage-body">
    <div class="header-home">
        <img src="../assets/images/Logo2.png" alt="Logo2">
    </div>

    <div class="container-home">
        <h1>Appointments</h1>
        <div class="adminbox">
            <h2>Name:               Booking Type:</h2>
            <div id="appointments-container">
                <?php foreach ($appointments as $appointment): ?>
                    <div class="appointment-item">
                        <span>Appointment ID: <?php echo $appointment['Appointment_ID']; ?></span>
                        <span>Date: <?php echo $appointment['Date']; ?></span>
                        <span>Time: <?php echo $appointment['Time']; ?></span>
                        <span>Mechanic: <?php echo $appointment['Mech_ID']; ?></span>
                        <span>Car Owner: <?php echo $appointment['CarOwner_ID']; ?></span>
                        <span>Type: <?php echo $appointment['Type']; ?></span>
                        <span>Location: <?php echo $appointment['Location']; ?></span>
                        <span>Service ID: <?php echo $appointment['Service_ID']; ?></span>
                        <span>Status: <?php echo $appointment['Status']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="button-container">
            <button class="appointment-history-button" onclick="window.location.href='appointmentHistory.php'">
                Appointment History
            </button>
        </div>
        
    </div>

    <div class="footer-home">
        <button class="footer-button" onclick="window.location.href='adminhp.php'" alt="home-home">
            <img src="../assets/images/home.png" alt="homeButton">
            Home
        </button>
        <button class="footer-button" onclick="window.location.href='adminServices.php'" alt="services-home">
            <img src="../assets/images/services.png" alt="servicesButton">
            Services
        </button>
        <button class="footer-button" onclick="window.location.href='adminRecords.php'" alt="records-home">
            <img src="../assets/images/request.png" alt="recordsButton">
            Records
        </button>
        <button class="footer-button" onclick="window.location.href='../core/logout.php'" alt="logout-home">
            <img src="../assets/images/logout.png" alt="logoutButton">
            Logout
        </button>
    </div>
</body>
</html>

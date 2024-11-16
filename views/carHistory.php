<?php
require('../core/sessionValidation.php');
require('../core/db.php');

$loggedInAccID = $_SESSION['Acc_ID'];
$Car_ID = isset($_GET['Car_ID']) ? $_GET['Car_ID'] : null;

if ($Car_ID) {
    $carQuery = "SELECT Plate_Num, Brand, Model, Year, Fuel_Type 
                 FROM car_information 
                 WHERE Car_ID = ? AND CarOwner_ID = (SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?)";
    $carStmt = $conn->prepare($carQuery);
    $carStmt->bind_param("ii", $Car_ID, $loggedInAccID);
    $carStmt->execute();
    $carResult = $carStmt->get_result();

    if ($carResult->num_rows > 0) {
        $carDetails = $carResult->fetch_assoc();
        $plateNum = $carDetails['Plate_Num'];
    } else {
        echo "<p>Car not found or you do not have access to it.</p>";
        exit();
    }

    $historyQuery = "SELECT Job_Order, Plate_Num, Car_Info, Vehicle_Owner, Service, Mechanic, Date, Location, Feedback, View 
                     FROM appointment_logs 
                     WHERE Plate_Num = ?";
    $historyStmt = $conn->prepare($historyQuery);
    $historyStmt->bind_param("s", $plateNum);
    $historyStmt->execute();
    $historyResult = $historyStmt->get_result();
} else {
    echo "<p>No car selected.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Car History</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="profile-page">
    <div class="profile-header">
        <h1>History for <?php echo htmlspecialchars($carDetails['Brand'] . ' ' . $carDetails['Model']); ?> (<?php echo htmlspecialchars($carDetails['Plate_Num']); ?>)</h1>
    </div>
    
    <div class="car-history-container">
        <?php if ($historyResult->num_rows > 0): ?>
            <table class="car-history-table">
                <thead>
                    <tr>
                        <th>Job Order</th>
                        <th>Car Info</th>
                        <th>Vehicle Owner</th>
                        <th>Service</th>
                        <th>Mechanic</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Feedback</th>
                        <th>View</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($historyRow = $historyResult->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($historyRow['Job_Order']); ?></td>
                            <td><?php echo htmlspecialchars($historyRow['Car_Info']); ?></td>
                            <td><?php echo htmlspecialchars($historyRow['Vehicle_Owner']); ?></td>
                            <td><?php echo htmlspecialchars($historyRow['Service']); ?></td>
                            <td><?php echo htmlspecialchars($historyRow['Mechanic']); ?></td>
                            <td><?php echo htmlspecialchars($historyRow['Date']); ?></td>
                            <td><?php echo htmlspecialchars($historyRow['Location']); ?></td>
                            <td><?php echo htmlspecialchars($historyRow['Feedback']); ?></td>
                            <td><?php echo htmlspecialchars($historyRow['View']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No history available for this car.</p>
        <?php endif; ?>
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
        <button class="home-footer-button" onclick="location.href='carList.php'">
            <img src="../assets/images/car-register.png" alt="Car Register">
            <span>Your Vehicles</span>
    </button>
        <button class="home-footer-button" onclick="location.href='profile_form.php'">
            <img src="../assets/images/user-profile.png" alt="Profile">
            <span>Profile</span>
        </button>
    </div>
</body>
</html>

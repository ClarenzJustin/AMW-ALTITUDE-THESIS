<?php
require('../core/sessionValidation.php');
require('../core/db.php');

$loggedInAccID = $_SESSION['Acc_ID'];

$carQuery = "SELECT Car_ID, Brand, Model, Year, Plate_Num, Fuel_Type 
             FROM car_information 
             WHERE CarOwner_ID = (SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?)";
$carStmt = $conn->prepare($carQuery);
$carStmt->bind_param("i", $loggedInAccID);
$carStmt->execute();
$carResult = $carStmt->get_result();

$appointmentQuery = "SELECT Car_ID FROM appointments WHERE Car_ID = ? AND Status IN ('Pending', 'Requested')";
$appointmentStmt = $conn->prepare($appointmentQuery);
$appointmentStmt->bind_param("i", $carID);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cars</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="profile-page">
    <div class="profile-header">
        <h1>My Registered Cars</h1>
    </div>
    <div class="car-list-container">
        <table class="car-list-table">
            <thead>
                <tr>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Year</th>
                    <th>Plate Number</th>
                    <th>Fuel Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
               <?php
               if ($carResult->num_rows > 0) {
                   while ($carRow = $carResult->fetch_assoc()) {
                       $carID = $carRow['Car_ID'];
                       
                       // Check if the car has a pending or requested appointment
                       $appointmentStmt->execute();
                       $appointmentStmt->store_result();
                       
                       $disabled = '';
                       if ($appointmentStmt->num_rows > 0) {
                           $disabled = 'disabled';  // Disable the button
                       }

                       echo "<tr>
                               <td>" . htmlspecialchars($carRow['Brand']) . "</td>
                               <td>" . htmlspecialchars($carRow['Model']) . "</td>
                               <td>" . htmlspecialchars($carRow['Year']) . "</td>
                               <td>" . htmlspecialchars($carRow['Plate_Num']) . "</td>
                               <td>" . htmlspecialchars($carRow['Fuel_Type']) . "</td>
                               <td>
                                   <button onclick=\"location.href='carHistory.php?Car_ID=" . $carRow['Car_ID'] . "'\">History</button>
                                   <button onclick=\"location.href='updateVehicle.php?Car_ID=" . $carRow['Car_ID'] . "'\" $disabled>Update</button>
                               </td>
                             </tr>";
                   }
               } else {
                   echo "<tr><td colspan='6'>No registered cars found.</td></tr>";
               }
               ?> 
            </tbody>
        </table>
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

<?php
$appointmentStmt->close();
$carStmt->close();
$conn->close();
?>

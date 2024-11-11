<?php
require('../core/sessionValidation.php');
require('../core/db.php');

// Set inactivity timeout duration (600 seconds = 10 minutes)
$inactivityLimit = 600;

// Check if last activity is set and if the timeout period has passed
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactivityLimit)) {
    // Destroy session and log out user if inactive for too long
    session_unset();
    session_destroy();
    header("Location: ../core/logout.php"); // Redirect to logout page
    exit();
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();

$loggedInAccID = $_SESSION['Acc_ID'];

$carQuery = "SELECT Car_ID, Brand, Model, Year, Plate_Num, Fuel_Type 
             FROM car_information 
             WHERE CarOwner_ID = (SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?)";
$carStmt = $conn->prepare($carQuery);
$carStmt->bind_param("i", $loggedInAccID);
$carStmt->execute();
$carResult = $carStmt->get_result();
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
        <table class = "car-list-table">
            <thead>
                <tr>
                <th>Brand</th>
                <th>Model</th>
                <th>Year</th>
                <th>Plate Number</th>
                <th>Fuel Type</th>
            </tr>
            </thead>
            <tbody>
               <?php
            if ($carResult->num_rows > 0) {
                while ($carRow = $carResult->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($carRow['Brand']) . "</td>
                            <td>" . htmlspecialchars($carRow['Model']) . "</td>
                            <td>" . htmlspecialchars($carRow['Year']) . "</td>
                            <td>" . htmlspecialchars($carRow['Plate_Num']) . "</td>
                            <td>" . htmlspecialchars($carRow['Fuel_Type']) . "</td>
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
<script>
    // Set inactivity limit in milliseconds (600000ms = 10 minutes)
    const inactivityLimit = 600000;
    let inactivityTimer;

    // Function to reset the inactivity timer
    function resetInactivityTimer() {
        // Clear existing timer
        clearTimeout(inactivityTimer);

        // Set a new timer that redirects after inactivity
        inactivityTimer = setTimeout(() => {
            window.location.href = '../core/logout.php';
        }, inactivityLimit);
    }

    // Event listeners for resetting the timer on user activity
    window.onload = resetInactivityTimer;
    document.onmousemove = resetInactivityTimer;
    document.onkeypress = resetInactivityTimer;
    document.onscroll = resetInactivityTimer;
</script>
</html>

<?php
$carStmt->close();
$conn->close();
?>

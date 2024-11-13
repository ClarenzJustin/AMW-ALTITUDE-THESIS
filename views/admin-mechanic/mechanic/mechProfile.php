<?php
session_start();
include('../vendor/inc/config.php');
include('../vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Mechanic Profile</title>
</head>
<body>
    <!-- Query to fetch details-->
     <?php
        $query = "SELECT CONCAT(m.F_Name, ' ', m.L_Name) AS Mechanic,
        m.Phone_Number, m.Address, m.Specialty, a.Username FROM mechanic_credentials m
        JOIN accounts a ON m.Acc_ID = a.Acc_ID
        WHERE a.Acc_ID = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("i", $aid);
        $stmt->execute();
        $stmt->bind_result($mechanic, $phone, $address, $specialty, $username);
        $stmt->fetch();
        $stmt->close();
    ?>

    <div class="greeting2">
        <span class="value" id="mechName"><?php echo htmlspecialchars($mechanic); ?></span>
    </div>

    <div class="mech-container">
        <img src="logo.png" alt="Logo">
        
        <div class="mech-field">
            <span class="value" id="username">
                <img src="username.png" alt="Username Icon" class="icon">
                <?php echo htmlspecialchars($username); ?>
            </span>
        </div>

        <div class="mech-field">
            <span class="value" id="mobileNumber">
                <img src="mech-num.png" alt="Phone Icon" class="icon">
                <?php
                $phone = htmlspecialchars($phone);
                echo '(+63) ' . substr($phone, 0, 3) . ' ' . substr($phone, 3, 3) . ' ' . substr($phone, 6, 4);
                ?>
            </span>
        </div>
        
        <div class="mech-field">
            <span class="value" id="mechAddress">
                <img src="mech-add.png" alt="Address Icon" class="icon">
                <?php echo htmlspecialchars($address); ?>
            </span>
        </div>
        
        <div class="mech-field">
            <span class="value" id="specialty">
                <img src="mech-spec.png" alt="Specialty Icon" class="icon">
                <?php echo htmlspecialchars($specialty); ?>
            </span>
        </div>
        <div class="button-container">
            <form action="mechUpdate.php" method="post">
                <button class="mech-btn" type="submit">Update Profile</button>
            </form>
            <form action="../admin-logout.php" method="post">
                <button class="mech-btn" type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div class="mech-footer">
        <button class="mech-footer-button" onclick="location.href='index.php'">
            <img src="mechanic.png" alt="Tasks">
            <span>Tasks</span>
        </button>
        <button class="mech-footer-button" onclick="location.href='vehicleHistory.php'">
            <img src="history.png" alt="Vehicle History">
            <span>History</span>
        </button>
        <button class="mech-footer-button" onclick="location.href='appointmentLogs.php'">
            <img src="appointment.png" alt="Appointments">
            <span>Appointment</span>
        </button>
        <button class="mech-footer-button" onclick="location.href='mechProfile.php'">
            <img src="profile.png" alt="Profile">
            <span>Profile</span>
        </button>
    </div>
</body>
</html>
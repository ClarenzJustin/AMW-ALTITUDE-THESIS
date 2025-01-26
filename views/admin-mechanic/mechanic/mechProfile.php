<?php
session_start();
include('../vendor/inc/config.php');
include('../vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

$query = "SELECT COUNT(*) FROM appointments a
          JOIN appointment_mechanic am ON a.Appointment_ID = am.Appointment_ID
          WHERE am.Mech_ID = ? AND a.Status IN ('Pending', 'Accepted')";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $aid);
$stmt->execute();
$stmt->bind_result($ongoingWorkCount);
$stmt->fetch();
$stmt->close();

$queryWalkIn = "SELECT COUNT(*) FROM `walk-in` w
                JOIN mechanic_walk mw ON w.Walk_ID = mw.Walk_ID
                WHERE mw.Mech_ID = ? AND w.Status IN ('Pending', 'Accepted')";
$stmt = $mysqli->prepare($queryWalkIn);
$stmt->bind_param("i", $aid);
$stmt->execute();
$stmt->bind_result($ongoingWalkInCount);
$stmt->fetch();
$stmt->close();

$canUpdateProfile = ($ongoingWorkCount == 0 && $ongoingWalkInCount == 0);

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

$updateClicked = isset($_POST['update_profile']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Mechanic Profile</title>
    <!-- Include SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>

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
            <form action="mechProfile.php" method="post">
                <button class="mech-btn" type="submit" name="update_profile">Update Profile</button>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if ($updateClicked && !$canUpdateProfile): ?>
            Swal.fire({
                icon: 'error',
                title: 'Profile cannot be updated!',
                text: 'Your profile cannot be updated due to an ongoing work.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'mechProfile.php';
            });
        <?php elseif ($updateClicked && $canUpdateProfile): ?>
            window.location.href = 'mechUpdate.php';
        <?php endif; ?>
    </script>

</body>
</html>
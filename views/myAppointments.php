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

function getMechanicName($Mech_ID)
{
    global $conn;

    $mechanicSql = "SELECT F_Name, L_Name FROM mechanic_credentials WHERE Mech_ID = ?";
    $stmt = $conn->prepare($mechanicSql);
    $stmt->bind_param("i", $Mech_ID);
    $stmt->execute();
    $result = $stmt->get_result();

    $mechanicName = $result->fetch_assoc();

    $stmt->close();

    return $mechanicName['F_Name'] . " " . $mechanicName['L_Name'];
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();

try {
    $loggedInAccID = $_SESSION['Acc_ID'];

    $ownerQuery = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
    $stmt = $conn->prepare($ownerQuery);
    $stmt->bind_param("i", $loggedInAccID);
    $stmt->execute();
    $ownerResult = $stmt->get_result();
    $ownerData = $ownerResult->fetch_assoc();
    $carOwnerID = $ownerData['CarOwner_ID'];
    $stmt->close();

    $appointmentsQuery = "SELECT a.Appointment_ID, a.Date, a.Time, s.Service_Desc, a.Mech_ID, a.Car_ID, 
                                 a.Location, a.Status, a.Estimated_Date, a.Request_Status, s.Service_Fee
                          FROM appointments a
                          JOIN car_services s ON a.Service_ID = s.Service_ID
                          WHERE a.Car_ID IN (SELECT Car_ID FROM car_information WHERE CarOwner_ID = ?)
                          AND a.Status != 'Done'
                          ORDER BY a.Date DESC, a.Time DESC";
    $stmt = $conn->prepare($appointmentsQuery);
    $stmt->bind_param("i", $carOwnerID);
    $stmt->execute();
    $appointmentsResult = $stmt->get_result();

    $appointments = [];
    while ($row = $appointmentsResult->fetch_assoc()) {
        $appointments[] = $row;
    }
    $stmt->close();

    $doneAppointmentsQuery = "SELECT a.Appointment_ID, a.Date, a.Time, s.Service_Desc, a.Mech_ID, a.Car_ID, 
                                     a.Location, a.Status, a.Estimated_Date, a.Request_Status, a.Feedback, 
                                     s.Service_Fee
                               FROM appointments a
                               JOIN car_services s ON a.Service_ID = s.Service_ID
                               WHERE a.Car_ID IN (SELECT Car_ID FROM car_information WHERE CarOwner_ID = ?)
                               AND a.Status = 'Done'
                               ORDER BY a.Date DESC, a.Time DESC";
    $stmt = $conn->prepare($doneAppointmentsQuery);
    $stmt->bind_param("i", $carOwnerID);
    $stmt->execute();
    $doneAppointmentsResult = $stmt->get_result();

    $doneAppointments = [];
    while ($row = $doneAppointmentsResult->fetch_assoc()) {
        $doneAppointments[] = $row;
    }
    $stmt->close();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    exit;
}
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
    <?php if (count($appointments) > 0): ?>
        <?php foreach ($appointments as $appointment): ?>
            <div class="appointment-box">
                <div class="appointment-detail">
                        <label>Date:</label>
                        <span><?php echo htmlspecialchars($appointment['Date']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Time:</label>
                        <span><?php echo htmlspecialchars($appointment['Time']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Service:</label>
                        <span><?php echo htmlspecialchars($appointment['Service_Desc']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Fee:</label>
                        <span>₱<?php echo htmlspecialchars($appointment['Service_Fee']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Mechanic ID:</label>
                        <span><?php
                            if ($appointment['Mech_ID'] === null){
                                echo htmlspecialchars("No mechanic assigned at the moment");
                            } else {
                                $name = getMechanicName($appointment['Mech_ID']);
                                echo htmlspecialchars($name);} ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Status:</label>
                        <span><?php echo htmlspecialchars($appointment['Status']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Location:</label>
                        <span><?php echo htmlspecialchars($appointment['Location']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Estimated Date:</label>
                            <span><?php
                                if ($appointment['Estimated_Date'] === null){
                                    echo htmlspecialchars("Estimated date is not yet assigned at the moment");
                                } else {
                                    echo htmlspecialchars($appointment['Estimated_Date']);} ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Request Status:</label>
                        <span><?php echo htmlspecialchars($appointment['Request_Status']); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No current appointments available.</p>
        <?php endif; ?>
    </div>

    
    <div id="done" class="tab-content">
        <?php if (count($doneAppointments) > 0): ?>
            <?php foreach ($doneAppointments as $appointment): ?>
                <div class="appointment-box">
                    <div class="appointment-detail">
                        <label>Date:</label>
                        <span><?php echo htmlspecialchars($appointment['Date']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Time:</label>
                        <span><?php echo htmlspecialchars($appointment['Time']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Service:</label>
                        <span><?php echo htmlspecialchars($appointment['Service_Desc']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Fee:</label>
                        <span>₱<?php echo htmlspecialchars($appointment['Service_Fee']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Mechanic ID:</label>
                        <span><?php echo htmlspecialchars(getMechanicName($appointment['Mech_ID'])); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Location:</label>
                        <span><?php echo htmlspecialchars($appointment['Location']); ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Estimated Date:</label>
                        <span><?php
                            if ($appointment['Estimated_Date'] === null){
                                echo htmlspecialchars("Estimated date is not yet assigned at the moment");
                            } else {
                                echo htmlspecialchars($appointment['Estimated_Date']);} ?></span>
                    </div>
                    <div class="appointment-detail">
                        <label>Feedback:</label>
                        <span>
                            <?php
                                echo $appointment['Feedback'];
                            ?>
                        </span>
                    </div>

                    <?php if ($appointment['Feedback'] === null): ?>
                        <div>
                            <form class='feedback-form' id='feedback-form' action='../core/submitFeedback.php' method='POST'>
                                <input type='hidden' name='appointment_id' value='<?php echo $appointment['Appointment_ID']; ?>'>
                                <input type='text' id='feedback' name='feedback' placeholder='Add a feedback for your experience' required>
                                <button type='submit'>Submit Feedback</button>
                            </form>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No completed appointments available.</p>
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
    </script>
</body>
</html>

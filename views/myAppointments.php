<?php
require('../core/sessionValidation.php');
require('../core/db.php');

function getFeedback($Job_Order)
{
    global $conn;
    $fb_sql = "SELECT Feedback FROM appointment_logs WHERE Job_Order = ?";
    $fb_stmt = $conn->prepare($fb_sql);
    $fb_stmt->bind_param("i", $Job_Order);
    $fb_stmt->execute();
    $fb_stmt->bind_result($feedback);
    $fb_stmt->fetch();
    $fb_stmt->close();

    return $feedback ?: null;
}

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
function getMechanicList($Appointment_ID)
{
    global $conn;
    $sql = "SELECT Mech_ID FROM appointment_mechanic WHERE Appointment_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $Appointment_ID);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $mechanicNames = [];
    while ($row = $result->fetch_assoc()) {
        $Mech_ID = $row['Mech_ID'];
        $mechanicNames[] = getMechanicName($Mech_ID);
    }
    return $mechanicNames;
}


try {
    $loggedInAccID = $_SESSION['Acc_ID'];

    $ownerQuery = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
    $stmt = $conn->prepare($ownerQuery);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("i", $loggedInAccID);
    $stmt->execute();
    $ownerResult = $stmt->get_result();
    $ownerData = $ownerResult->fetch_assoc();
    $carOwnerID = $ownerData['CarOwner_ID'];
    $stmt->close();

    $appointmentsQuery = "SELECT a.Appointment_ID, a.Job_Order, a.Date, a.Time, s.Service_Desc, a.Car_ID, 
                          a.Location, a.Status, a.Estimated_Date, s.Service_Fee, ci.Model AS Car_Model
                          FROM appointments a
                          JOIN car_services s ON a.Service_ID = s.Service_ID
                          JOIN car_information ci ON a.Car_ID = ci.Car_ID
                          WHERE a.Car_ID IN (SELECT Car_ID FROM car_information WHERE CarOwner_ID = ?)
                          AND a.Status != 'Done' AND a.Status != 'Complete'
                          ORDER BY a.Date DESC, a.Time DESC";

    $stmt = $conn->prepare($appointmentsQuery);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("i", $carOwnerID);
    $stmt->execute();
    $appointmentsResult = $stmt->get_result();

    $appointments = [];
    while ($row = $appointmentsResult->fetch_assoc()) {
        $appointments[] = $row;
    }
    $stmt->close();

    $doneAppointmentsQuery = "SELECT a.Appointment_ID, a.Job_Order, a.Date, a.Time, al.Service, a.Car_ID,
                                      a.Location, a.Status, al.Release_Date, s.Service_Fee, ci.Model AS Car_Model
                               FROM appointments a
                               JOIN car_services s ON a.Service_ID = s.Service_ID
                               JOIN car_information ci ON a.Car_ID = ci.Car_ID
                               LEFT JOIN appointment_logs al ON a.Job_Order = al.Job_Order  -- Added the join with appointment_logs
                               WHERE a.Car_ID IN (SELECT Car_ID FROM car_information WHERE CarOwner_ID = ?)
                               AND a.Status IN ('Done', 'Complete')
                               ORDER BY
                                   CASE WHEN a.Status = 'Done' THEN 1
                                        WHEN a.Status = 'Complete' THEN 2
                                   END,
                                   a.Date DESC,
                                   a.Time DESC";

    $stmt = $conn->prepare($doneAppointmentsQuery);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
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
    <style>
        .appointment-details {
            display: none;
            margin-top: 10px;
        }

        .appointment-btn {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            background-color: #f2f2f2;
            text-align: left;
            border: 1px solid #ccc;
            cursor: pointer;
        }
    </style>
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
            <button class="appointment-btn" onclick="toggleDetails('<?php echo $appointment['Appointment_ID']; ?>')">
                <div class="appointment-info">
                    <div class="appointment-info-item"><?php echo htmlspecialchars($appointment['Car_Model']); ?></div>
                    <div class="appointment-info-item"><?php echo htmlspecialchars($appointment['Service_Desc']); ?></div>
                    <div class="appointment-info-item"><?php echo htmlspecialchars($appointment['Date']); ?></div>
                </div>
            </button>
            <div id="details-<?php echo $appointment['Appointment_ID']; ?>" class="appointment-details">
<!--                <div class="appointment-detail">-->
<!--                    <label>Job Order:</label>-->
<!--                    <span>--><?php //echo htmlspecialchars($appointment['Job_Order']); ?><!--</span>-->
<!--                </div>-->
                <div class="appointment-detail">
                    <label>Time:</label>
                    <span><?php if ($appointment['Time'] === null){
                            echo htmlspecialchars("No time is assigned at the moment");
                        } else {
                            echo htmlspecialchars($appointment['Time']);
                        }?></span>
                </div>
                <div class="appointment-detail">
                    <label>Mechanic:</label>
                    <span><?php
                        if (count(getMechanicList($appointment['Appointment_ID'])) === 0){
                            echo htmlspecialchars("No mechanics assigned at the moment");
                        } else {
                            echo htmlspecialchars(implode(", ", getMechanicList($appointment['Appointment_ID'])));;
                        }
                        ?>
                    </span>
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
                        if ($appointment['Estimated_Date'] === null) {
                            echo htmlspecialchars("Estimated date is not yet assigned at the moment");
                        } else {
                            echo htmlspecialchars($appointment['Estimated_Date']);
                        } ?>
                    </span>
                </div>
            </div> <!-- Closing for appointment-details -->
        <?php endforeach; ?>
    <?php else: ?>
        <p>No current appointments available.</p>
    <?php endif; ?>
</div> <!-- Closing for current tab-content -->

<div id="done" class="tab-content">
    <?php if (count($doneAppointments) > 0): ?>
        <?php foreach ($doneAppointments as $appointment): ?>
            <button class="appointment-btn" onclick="toggleDetails('<?php echo $appointment['Appointment_ID']; ?>')">
                <div class="appointment-info">
                    <div class="appointment-info-item"><?php echo htmlspecialchars($appointment['Car_Model']); ?></div>
                    <div class="appointment-info-item"><?php echo htmlspecialchars($appointment['Service']); ?></div>
                    <div class="appointment-info-item"><?php echo htmlspecialchars($appointment['Date']); ?></div>
                </div>s
            </button>

            <div id="details-<?php echo $appointment['Appointment_ID']; ?>" class="appointment-details">
                <div class="appointment-detail">
                    <label>Job Order:</label>
                    <span><?php echo 'po ' . htmlspecialchars($appointment['Job_Order']); ?></span>
                </div>
                <div class="appointment-detail">
                    <label>Time:</label>
                    <span><?php echo htmlspecialchars($appointment['Time']); ?></span>
                </div>
                <div class="appointment-detail">
                    <label>Mechanic:</label>
                    <span><?php
                        if (count(getMechanicList($appointment['Appointment_ID'])) === 0){
                            echo htmlspecialchars("No mechanics assigned at the moment");
                        } else {
                            echo htmlspecialchars(implode(", ", getMechanicList($appointment['Appointment_ID'])));;
                        }
                        ?>
                    </span>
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
                    <label>Release Date:</label>
                    <span><?php
                        if ($appointment['Release_Date'] === null) {
                            echo htmlspecialchars("Release date is not yet assigned at the moment");
                        } else {
                            echo htmlspecialchars($appointment['Release_Date']);
                        } ?>
                    </span>
                </div>
                <div class="appointment-detail">
                    <label>Feedback:</label>
                        <?php if (getFeedback($appointment['Job_Order']) === null): ?>
                        <form class='feedback-form' id='feedback-form' action='../core/submitFeedback.php' method='POST'>
                            <input type='hidden' name='appointment_id' value='<?php echo $appointment['Appointment_ID']; ?>'>
                            <input type='text' id='feedback' name='feedback' placeholder='Add a feedback for your experience' required>
                            <button type='submit'>Submit Feedback</button>
                        </form>
                        <?php else: ?>
                    <span><?php echo htmlspecialchars(getFeedback($appointment['Job_Order'])) ?></span>
                    <?php endif; ?>
                </div>
            </div> <!-- Closing for appointment-details -->
        <?php endforeach; ?>
    <?php else: ?>
        <p>No completed appointments available.</p>
    <?php endif; ?>
</div>  <!-- Closing for done tab-content -->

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

    <script>
        function openTab(event, tabName) {
            var tabContents = document.querySelectorAll('.tab-content');
            var tabs = document.querySelectorAll('.tab');

            tabContents.forEach(function (content) {
                content.classList.remove('active');
            });

            tabs.forEach(function (tab) {
                tab.classList.remove('active');
            });

            document.getElementById(tabName).classList.add('active');
            event.currentTarget.classList.add('active');
        }

        function toggleDetails(appointmentID) {
            var detailsDiv = document.getElementById('details-' + appointmentID);
            if (detailsDiv.style.display === "block") {
                detailsDiv.style.display = "none";
            } else {
                detailsDiv.style.display = "block";
            }
        }
    </script>
</body>

</html>
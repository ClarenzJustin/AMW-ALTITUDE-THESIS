<?php
session_start();
include('../vendor/inc/config.php');
include('../vendor/inc/checklogin.php');
include('../mechanic/fetchAppointmentDetails.php');

check_login();
$aid = $_SESSION['a_id'];

if (empty($aid)) {
    die('No mechanic ID found in session.');
}

$mechQuery = "SELECT Mech_ID FROM mechanic_credentials WHERE Acc_ID = ?";
$mechStmt = $mysqli->prepare($mechQuery);
$mechStmt->bind_param("i", $aid);
$mechStmt->execute();
$mechStmt->bind_result($mech_id);
$mechStmt->fetch();
$mechStmt->close();

$getAppointments = "SELECT Appointment_ID FROM appointment_mechanic WHERE Mech_ID = ?";
$getAppointmentsStmt = $mysqli->prepare($getAppointments);
$getAppointmentsStmt->bind_param("i", $mech_id);
$getAppointmentsStmt->execute();
$appointmentResult = $getAppointmentsStmt->get_result();
$getAppointmentsStmt->close();
$apIDs = [];

while ($row = $appointmentResult->fetch_assoc()){
    $ap_id = $row['Appointment_ID'];
    $apIDs[] = $ap_id;
}

$appointments = [];

foreach ($apIDs as $appointmentID) {
// Query to fetch appointment data for the mechanic
    $sql = "
    SELECT ap.Estimated_Date, ap.Service_ID, cs.Service_Desc
    FROM appointments ap
    JOIN car_services cs ON ap.Service_ID = cs.Service_ID
    WHERE ap.Appointment_ID = ? AND ap.Status != 'Done' AND ap.Status != 'Rejected' AND ap.Status != 'Cancelled' 
";

    $stmt = $mysqli->prepare($sql);
    if ($stmt === false) {
        die('Query preparation failed: ' . $mysqli->error);
    }

    $stmt->bind_param("i", $appointmentID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $appointments[] = [
                'title' => $row['Service_Desc'],
                'start' => date('Y-m-d', strtotime($row['Estimated_Date'])),
            ];
        }
    } else {
        if ($result->num_rows < 0) {
            $no_appointments_message = "No appointments found for this mechanic.";
        }
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <link rel="stylesheet" href="style.css">
    <title>Appointment Logs</title>
</head>
<body>

<header>
    <div class="greeting2">
        <h2>Appointment Logs</h2>
    </div>
</header>

<!-- Display "No appointments" message above the calendar if no appointments found -->
<?php if (isset($no_appointments_message)) : ?>
    <div class="no-appointments">
        <?php echo $no_appointments_message; ?>
    </div>
<?php endif; ?>

<!-- FullCalendar -->
<div id="calendar"></div>

<!-- Modal for displaying appointment details -->
<div id="appointment-details-modal">
    <h3>Appointment Details</h3>
    <p><strong>Car Owner:</strong> <span id="car-owner-name"></span></p>
    <p><strong>Plate Number:</strong> <span id="plate-number"></span></p>
    <p><strong>Estimated Date:</strong> <span id="estimated-date"></span></p>
    <p><strong>Service Type:</strong> <span id="service-type"></span></p>
    <p><strong>Service Description:</strong> <span id="service-description"></span></p>
    <p><strong>Service Fee:</strong> <span id="service-fee"></span></p>
    <p><strong>Location:</strong> <span id="service-location"></span></p>
    <button onclick="closeModal()">Close</button>
</div>

<!-- Modal for notifications -->
<div id="notification-modal">
    <p id="notification-message"></p>
    <button onclick="closeNotification()">Close</button>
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
    
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');

    const appointments = <?php echo json_encode($appointments); ?>;

    // Get today's date for comparison
    const today = new Date().toISOString().split('T')[0]; // Format as YYYY-MM-DD

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        contentHeight: 400, // Adjust this number to your preferred height
        events: appointments.map(app => ({
            title: app.title,
            start: app.start,
            // Assign CSS classes based on status
            classNames: [
                app.status === 'Done' ? 'appointment-completed' :
                app.status === 'Pending' ? 'appointment-pending' :
                app.status === 'Accepted' ? 'appointment-other' : 'appointment-other'
            ],
            description: app.status
        })),

        // Add CSS class to Sundays and today's date
        dayCellClassNames: function(info) {
            const dateStr = info.dateStr; // Date in format YYYY-MM-DD
            if (info.date.getDay() === 0) {
                return 'sunday'; // Apply 'sunday' class for Sundays
            } else if (dateStr === today) {
                return 'today'; // Apply 'today' class for today's date
            }
            return ''; // No class for other days
        },

        dateClick: function(info) {
            const clickedDate = info.dateStr;
            fetchAppointmentDetails(clickedDate);
        }
    });

    calendar.render();
});

function showNotification(message) {
    document.getElementById('notification-message').innerText = message;
    document.getElementById('notification-modal').style.display = 'block';
}

function closeNotification() {
    document.getElementById('notification-modal').style.display = 'none';
}

// Fetch appointment details (unchanged)
function fetchAppointmentDetails(date) {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", `fetchAppointmentDetails.php?date=${date}`, true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            const appointment = JSON.parse(xhr.responseText);
            if (appointment) {
                document.getElementById('car-owner-name').innerText = appointment.carOwner;
                document.getElementById('plate-number').innerText = appointment.plateNumber;
                document.getElementById('estimated-date').innerText = appointment.estimatedDate;
                document.getElementById('service-type').innerText = appointment.serviceType;
                document.getElementById('service-description').innerText = appointment.serviceDescription;
                document.getElementById('service-fee').innerText = appointment.serviceFee;
                document.getElementById('service-location').innerText = appointment.location;

                document.getElementById('appointment-details-modal').style.display = 'block';
            }
        }
    };
    xhr.send();
}

function closeModal() {
    document.getElementById('appointment-details-modal').style.display = 'none';
}

</script>
</body>
</html>

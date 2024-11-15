<?php
session_start();
include('../vendor/inc/config.php');
include('../vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Get the current date and the start of the week
$currentDate = new DateTime();
$currentWeekStart = new DateTime();
$currentWeekStart->modify('monday this week');
$currentWeekEnd = new DateTime();
$currentWeekEnd->modify('sunday this week');

$nextWeekStart = new DateTime();
$nextWeekStart->modify('monday next week');
$nextWeekEnd = new DateTime();
$nextWeekEnd->modify('sunday next week');

// Fetch mechanic's username
$query = "SELECT Username FROM accounts WHERE Acc_ID = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $aid);
$stmt->execute();
$stmt->bind_result($username);
$stmt->fetch();
$stmt->close();

// Fetch mechanic ID from mechanic_credentials
$mechQuery = "SELECT Mech_ID FROM mechanic_credentials WHERE Acc_ID = ?";
$mechStmt = $mysqli->prepare($mechQuery);
$mechStmt->bind_param("i", $aid);
$mechStmt->execute();
$mechStmt->bind_result($mech_id);
$mechStmt->fetch();
$mechStmt->close();

$tasks = [];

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

foreach ($apIDs as $apID) {
    // Fetch tasks assigned to the mechanic from appointments
    $taskQuery = "
    SELECT ci.Brand, ci.Model, ci.Plate_Num, cs.Service_Desc, ap.Date, ap.Time, ap.Location, ap.Status, ap.Estimated_Date
    FROM appointments ap
    JOIN car_information ci ON ap.Car_ID = ci.Car_ID
    JOIN car_services cs ON ap.Service_ID = cs.Service_ID
    WHERE ap.Appointment_ID = ? AND ap.Status != 'Done'
    ";

    $taskStmt = $mysqli->prepare($taskQuery);
    if (!$taskStmt) {
        die("Failed to prepare statement: " . $mysqli->error);
    }

    $taskStmt->bind_param("i", $apID); // Bind the correct Appointment ID
    $taskStmt->execute();
    $taskResult = $taskStmt->get_result();

    // Iterate over the fetched results
    while ($taskRow = $taskResult->fetch_assoc()) {
        $taskDate = new DateTime($taskRow['Date']);            // Task Date
        $estimatedDate = new DateTime($taskRow['Estimated_Date']); // Estimated Date

        // Check if the task is in the current week
        $isThisWeek = $estimatedDate >= $currentWeekStart && $estimatedDate <= $currentWeekEnd;

        // Check if the task is in the next week
        $isNextWeek = $estimatedDate >= $nextWeekStart && $estimatedDate <= $nextWeekEnd;

        // Append task details to the tasks array
        $tasks[] = [
            'brand' => $taskRow['Brand'],
            'model' => $taskRow['Model'],
            'plate' => $taskRow['Plate_Num'],
            'service' => $taskRow['Service_Desc'],
            'date' => $taskRow['Date'],
            'time' => $taskRow['Time'],
            'location' => $taskRow['Location'],
            'status' => $taskRow['Status'],
            'estimated_date' => $taskRow['Estimated_Date'],
            'is_this_week' => $isThisWeek,
            'is_next_week' => $isNextWeek
        ];
    }

    $taskStmt->close(); // Close the statement for each iteration
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Mechanic Taskbar</title>
</head>
<body>
    <div class="greeting">
        <h1><?php echo htmlspecialchars($username); ?></h1>
        <h3> Task Manager </h3>
    </div>

    <div class="content">
    <div class="header-container">
        <h1>Task Lists</h1>
        <button id="searchButton" class="search-btn">
            <img src="search.png" alt="Search" class="search-icon">
        </button>
    </div>

    <!-- Search Input Field -->
    <input type="text" id="searchInput" class="search-bar" placeholder="Search tasks..." style="display:none;">

    <ul class="task-list" id="taskList">
    <?php if (empty($tasks)) : ?>
        <li>No tasks assigned at the moment.</li>
    <?php else : ?>
        <?php foreach ($tasks as $index => $task) : ?>
            <li class="task-item" data-task="task<?php echo $index; ?>" data-service="<?php echo htmlspecialchars($task['service']); ?>">
                <!-- Circle Color Logic: Red for this week, Green for next week, Grey for later -->
                <span class="circle 
                    <?php 
                        if ($task['is_this_week']) {
                            echo 'red-circle'; // Red circle for this week
                        } elseif ($task['is_next_week']) {
                            echo 'green-circle'; // Green circle for next week
                        } else {
                            echo 'grey-circle'; // Grey circle for later tasks
                        }
                    ?>
                "></span>
                <?php echo htmlspecialchars($task['service']); ?> <?php echo htmlspecialchars($task['plate']); ?>
            </li>
            <div class="customer-details" id="details-task<?php echo $index; ?>" style="display: none;">
                <h2>Customer Details</h2>
                <p><strong>Car:</strong> <?php echo htmlspecialchars($task['brand'] . ' ' . $task['model']); ?></p>
                <p><strong>Plate Number:</strong> <?php echo htmlspecialchars($task['plate']); ?></p>
                <p><strong>Service:</strong> <?php echo htmlspecialchars($task['service']); ?></p>
                <p><strong>Due Date:</strong> <?php echo htmlspecialchars($task['estimated_date']); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($task['location']); ?></p>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($task['status']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</ul>


    <!-- No tasks found message -->
    <p id="noTasksMessage" class="no-tasks-message" style="display:none;">Task does not exist.</p>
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
        // Toggle visibility of task details on click
        document.getElementById('taskList').addEventListener('click', function(event) {
            if (event.target.tagName === 'LI') {
                const detailsDiv = event.target.nextElementSibling;
                detailsDiv.style.display = detailsDiv.style.display === 'none' ? 'block' : 'none';
            }
        });

        // JavaScript to handle search functionality
document.getElementById('searchButton').addEventListener('click', function() {
    const searchInput = document.getElementById('searchInput');
    searchInput.style.display = searchInput.style.display === 'none' ? 'block' : 'none';
});

document.getElementById('searchInput').addEventListener('input', function() {
    const searchQuery = this.value.toLowerCase();
    const tasks = document.querySelectorAll('.task-item');
    let foundTask = false;

    tasks.forEach(function(task) {
        const serviceText = task.getAttribute('data-service').toLowerCase();
        if (serviceText.includes(searchQuery)) {
            task.style.display = 'block'; // Show matching task
            foundTask = true;
        } else {
            task.style.display = 'none'; // Hide non-matching task
        }
    });

    // Show "No Tasks Found" message if no tasks are displayed
    const noTasksMessage = document.getElementById('noTasksMessage');
    if (foundTask) {
        noTasksMessage.style.display = 'none';
    } else {
        noTasksMessage.style.display = 'block';
    }
});
    </script>
</body>
</html>

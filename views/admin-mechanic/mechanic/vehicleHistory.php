<?php
session_start();
include('../vendor/inc/config.php');
include('../vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['plateNumber'])) {
    $plateNumber = $_POST['plateNumber'];

    $normalizedPlateNumber = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $plateNumber)); 

    $sql = "SELECT ci.Brand, ci.Model, ci.Year, ci.Fuel_Type,
                   al.Job_Order, al.Service AS Service_Desc, al.Mechanic, ap.Location, al.Release_Date,
                   co.L_Name, co.F_Name
            FROM car_information ci
            JOIN appointments ap ON ci.Car_ID = ap.Car_ID
            JOIN appointment_logs al ON ap.Job_Order = al.Job_Order
            JOIN car_owner_credentials co ON ci.CarOwner_ID = co.CarOwner_ID
            WHERE REPLACE(UPPER(ci.Plate_Num), ' ', '') = ?
            AND ap.Status IN ('Done', 'Complete');";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $normalizedPlateNumber);
    $stmt->execute();
    $result = $stmt->get_result();

    $infoSql = "SELECT ci.Brand, ci.Model, ci.Year, ci.Fuel_Type, co.L_Name, co.F_Name
        FROM car_information ci
        JOIN car_owner_credentials co ON ci.CarOwner_ID = co.CarOwner_ID
        WHERE REPLACE(UPPER(ci.Plate_Num), ' ', '') = ?";

    $infoStmt = $mysqli->prepare($infoSql);
    $infoStmt->bind_param("s", $normalizedPlateNumber);
    $infoStmt->execute();
    $infoResult = $infoStmt->get_result();

    $output = '';

    if ($infoResult->num_rows > 0) {
        $infoRow = $infoResult->fetch_assoc();
        $vehicleInfo = $infoRow['Brand'] . " " . $infoRow['Model'] . " " . $infoRow['Year'] . " " . $infoRow['Fuel_Type'];
        $customerName = $infoRow['F_Name'] . " " . $infoRow['L_Name'];

        $output .= "<h2 class='center-text'>Service History for " . htmlspecialchars($plateNumber) . "</h2>";
        $output .= "<p class='center-text vehicle-info'>" . htmlspecialchars($vehicleInfo) . "</p>";
        $output .= "<p class='center-text customer-name'>Customer name: " . htmlspecialchars($customerName) . "</p>";

        if ($result->num_rows > 0) {
            $output .= "<table class='vehicle-history'>";
            $output .= "<tr><th>Job Order</th><th>Service Description</th><th>Mechanic</th><th>Location</th><th>Release Date</th></tr>";

            while ($row = $result->fetch_assoc()) {
                $output .= "<tr>";
                $output .= "<td>" . htmlspecialchars($row['Job_Order']) . "</td>";
                $output .= "<td>" . htmlspecialchars($row['Service_Desc']) . "</td>";
                $output .= "<td>" . htmlspecialchars($row['Mechanic']) . "</td>";
                $output .= "<td>" . htmlspecialchars($row['Location']) . "</td>";
                $output .= "<td>" . htmlspecialchars($row['Release_Date']) . "</td>";
                $output .= "</tr>";
            }

            $output .= "</table>";
        } else {
            $output .= "<p>No completed service found for this vehicle.</p>";
        }
    } else {
        $output .= "<p>No record found for plate number: " . htmlspecialchars($plateNumber) . "</p>";
    }

    $stmt->close();
    $infoStmt->close();
    echo $output;
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle History</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="greeting-vehicle">
        <h2>Vehicle History</h2>
    </div>

    <div class="content">
        <div class="header-container">
            <h1>Search Vehicle</h1>
            <form id="searchForm" method="POST" onsubmit="return false;">
                <input type="text" id="searchInput" name="plateNumber" class="search-bar" placeholder="Enter plate number..." autocomplete="off" required>
            </form>
        </div>

        <div id="history" class="history">
            <!-- Dynamic content will be loaded here -->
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

    <script>
        document.getElementById('searchInput').addEventListener('input', function() {
            const plateNumber = this.value;

            if (plateNumber.length >= 1) {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', '', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        document.getElementById('history').innerHTML = xhr.responseText;
                    }
                };

                xhr.send('plateNumber=' + encodeURIComponent(plateNumber));
            } else {
                document.getElementById('history').innerHTML = '';
            }
        });
    </script>
</body>
</html>
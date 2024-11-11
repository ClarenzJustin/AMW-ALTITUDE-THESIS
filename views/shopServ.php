<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

try {
    $loggedInAccID = $_SESSION['Acc_ID'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        header('Content-Type: application/json');
        $inputData = json_decode(file_get_contents("php://input"), true);
    
        if ($inputData && isset($inputData['serviceID'])) {
            $selectedCar = $inputData['car'];
            $selectedDate = $inputData['date'];
            $selectedTime = $inputData['time'];
            
            // Validate that selected date and time are not in the past
            $currentDateTime = new DateTime();
            $appointmentDateTime = new DateTime($selectedDate . ' ' . $selectedTime);
    
         /***    if ($appointmentDateTime < $currentDateTime) {
              echo json_encode(["success" => false, "message" => "Cannot select a past time."]);
               exit;
                
           } 
        */
    
            // Proceed with inserting into database if validation passes
            $location = "Shop";
            $serviceID = $inputData['serviceID'];
            $status = "Pending";
            $requestStatus = "Requested";
    
            $appointmentQuery = "
                INSERT INTO appointments 
                (Date, Time, Car_ID, Type, Service_ID, Location, Status, Request_Status) 
                VALUES (?, ?, ?, 'Shop Service', ?, ?, ?, ?)";
            $stmt = $conn->prepare($appointmentQuery);
            $stmt->bind_param("ssissss", $selectedDate, $selectedTime, $selectedCar, $serviceID, $location, $status, $requestStatus);
    
            if ($stmt->execute()) {
                echo json_encode(["success" => true]);
            } else {
                echo json_encode(["success" => false, "message" => "Failed to submit appointment."]);
            }
            $stmt->close();
        } else {
            echo json_encode(["success" => false, "message" => "Invalid input data or missing Service ID."]);
        }
        exit;
    }
    

    if (isset($_GET['serviceID'])) {
        $serviceID = intval($_GET['serviceID']);

        $serviceQuery = "SELECT Service_Desc, Service_Fee FROM car_services WHERE Service_ID = ?";
        $stmt = $conn->prepare($serviceQuery);
        $stmt->bind_param("i", $serviceID);
        $stmt->execute();
        $serviceResult = $stmt->get_result();

        if ($serviceResult->num_rows > 0) {
            $serviceData = $serviceResult->fetch_assoc();
            $serviceDesc = $serviceData['Service_Desc'];
            $serviceFee = $serviceData['Service_Fee'];
        } else {
            $serviceDesc = "Service not found";
            $serviceFee = 0;
        }
        $stmt->close();
    } else {
        $serviceDesc = "No Service ID provided";
        $serviceFee = 0;
    }

    $carOwnerQuery = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
    $carOwnerStmt = $conn->prepare($carOwnerQuery);
    $carOwnerStmt->bind_param("i", $loggedInAccID);
    $carOwnerStmt->execute();
    $carOwnerResult = $carOwnerStmt->get_result();

    $plateNumbers = [];
    if ($carOwnerResult->num_rows > 0) {
        $carOwnerRow = $carOwnerResult->fetch_assoc();
        $carOwnerID = $carOwnerRow['CarOwner_ID'];

        $carQuery = "SELECT Car_ID, Plate_Num FROM car_information WHERE CarOwner_ID = ?";
        $carStmt = $conn->prepare($carQuery);
        $carStmt->bind_param("i", $carOwnerID);
        $carStmt->execute();
        $carResult = $carStmt->get_result();

        while ($carRow = $carResult->fetch_assoc()) {
            $plateNumbers[] = [
                'Car_ID' => $carRow['Car_ID'],
                'Plate_Num' => $carRow['Plate_Num']
            ];
        }
        $carStmt->close();
    }
} catch (Exception $e) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
        exit;
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Appointment Services</title>
    <link rel="stylesheet" href="../assets/css/service.css">
</head>
<body class="service-body">
    <div class="service-popup-container" id="servicePopup">
        <h2 class="popup-title">Shop Appointment</h2>
        <p>Service: <?php echo htmlspecialchars($serviceDesc); ?></p>
        <p>Service Fee: ₱<?php echo htmlspecialchars($serviceFee); ?></p>

        <input type="hidden" id="serviceID" value="<?php echo htmlspecialchars($serviceID); ?>">

        <select class="popup-input" id="carSelect">
            <option value="">Select a Car</option>
            <?php if (count($plateNumbers) > 0): ?>
                <?php foreach ($plateNumbers as $car): ?>
                    <option value="<?php echo htmlspecialchars($car['Car_ID']); ?>">
                        <?php echo htmlspecialchars($car['Plate_Num']); ?>
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option disabled>No cars available</option>
            <?php endif; ?>
        </select>

        <?php
        $currentDate = date('Y-m-d');
        $maxDate = date('Y-m-d', strtotime('+7 days'));
        ?>

        <input type="date" class="popup-input" id="dateSelect" min="<?= $currentDate ?>" max="<?= $maxDate ?>">

      <!-- Custom time dropdown for 30-minute intervals -->
        <select class="popup-input" id="timeSelect">
            <?php
            // Loop from 8:00 AM to 5:00 PM
            for ($hour = 8; $hour < 17; $hour++) { // Stop before 5:00 PM
                foreach ([0, 30] as $minute) {
                    $timeValue = sprintf("%02d:%02d", $hour, $minute);
                    $displayTime = date("g:i A", strtotime($timeValue));
                    echo "<option value='$timeValue'>$displayTime</option>";
                }
            }
            // Add 5:00 PM as the last option
            echo "<option value='17:00'>5:00 PM</option>";
            ?>
        </select>
        <button class="popup-submit-button" onclick="submitAppointment()">Submit</button>
    </div>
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
</body>
</html>

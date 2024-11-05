<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require('../core/sessionValidation.php');
require('../core/db.php');

try {
    $loggedInAccID = $_SESSION['Acc_ID']; 

    $carOwnerQuery = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
    $carOwnerStmt = $conn->prepare($carOwnerQuery);
    $carOwnerStmt->bind_param("i", $loggedInAccID);
    $carOwnerStmt->execute();
    $carOwnerResult = $carOwnerStmt->get_result();

    if ($carOwnerResult->num_rows > 0) {
        $carOwnerRow = $carOwnerResult->fetch_assoc();
        $carOwnerID = $carOwnerRow['CarOwner_ID'];

        $carQuery = "SELECT Car_ID, Plate_Num FROM car_information WHERE CarOwner_ID = ?";
        $carStmt = $conn->prepare($carQuery);
        $carStmt->bind_param("i", $carOwnerID);
        $carStmt->execute();
        $carResult = $carStmt->get_result();

        $plateNumbers = [];
        while ($carRow = $carResult->fetch_assoc()) {
            $plateNumbers[] = [
                'Car_ID' => $carRow['Car_ID'],
                'Plate_Num' => $carRow['Plate_Num']
            ];
        }
    } else {
        $plateNumbers = [];
    }

    // Retrieve service information if serviceID is provided in the URL
    if (isset($_GET['serviceID'])) {
        $serviceID = $_GET['serviceID'];

        // Fetch service details from the database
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
            $serviceDesc = "Unknown Service";
            $serviceFee = "N/A";
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Service ID not provided."]);
        exit;
    }

    // Handle the form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $inputData = json_decode(file_get_contents("php://input"), true);

        if ($inputData) {
            $selectedCar = $inputData['car'];
            $selectedDate = $inputData['date'];
            $selectedTime = $inputData['time'];
            $location = $inputData['location'];
            $status = "Pending";
            $requestStatus = "Requested";

            $appointmentQuery = "
                INSERT INTO appointments 
                (Date, Time, Car_ID, Type, Service_ID, Location, Status, Request_Status) 
                VALUES (?, ?, ?, 'Home Service', ?, ?, ?, ?)";
            $stmt = $conn->prepare($appointmentQuery);
            $stmt->bind_param("ssissss", $selectedDate, $selectedTime, $selectedCar, $serviceID, $location, $status, $requestStatus);

            if ($stmt->execute()) {
                echo json_encode(["success" => true]);
            } else {
                echo json_encode(["success" => false, "message" => "Failed to submit appointment."]);
            }

            $stmt->close();
            exit;
        } else {
            echo json_encode(["success" => false, "message" => "Invalid input data."]);
            exit;
        }
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Appointment Services</title>
    <link rel="stylesheet" href="../assets/css/service.css">
</head>
<body class="service-body">

    <div class="service-popup-container hidden" id="servicePopup">
    <h2 class="popup-title">Home Service</h2>
    <p>Service: <?php echo htmlspecialchars($serviceDesc); ?></p>
    <p>Service Fee: ₱<?php echo htmlspecialchars($serviceFee); ?></p>
    
    <!-- Hidden input to store the selected service ID -->
    <input type="hidden" id="serviceID" value="">
    <input type="text" class="popup-input" placeholder="Location" id="location">
    
    <!-- Car Selection Dropdown -->
    <select class="popup-input" id="carSelect">
        <option value="">Select a Car</option>
        <?php foreach ($plateNumbers as $car): ?>
            <option value="<?php echo htmlspecialchars($car['Car_ID']); ?>">
                <?php echo htmlspecialchars($car['Plate_Num']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php
    // Calculate the date range for the date picker
    $currentDate = date('Y-m-d');
    $maxDate = date('Y-m-d', strtotime('+7 days'));
    ?>

    <input type="date" class="popup-input" id="dateSelect" min="<?= $currentDate ?>" max="<?= $maxDate ?>">
    <input type="time" class="popup-input" id="timeSelect" min="08:00" max="17:00">

    <button class="popup-submit-button" onclick="submitAppointment()">Submit</button>
</div>

    <script src="../assets/js/service.js"></script>
</body>
</html>

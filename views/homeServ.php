<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require('../core/sessionValidation.php');
require('../core/db.php');

try {
    $loggedInAccID = $_SESSION['Acc_ID'];

    // If this is a POST request, handle it as an API call for form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        header('Content-Type: application/json'); // Ensure JSON response for API call
        $inputData = json_decode(file_get_contents("php://input"), true);

        if ($inputData && isset($inputData['serviceID'])) {
            $selectedCar = $inputData['car'];
            $selectedDate = $inputData['date'];
            $selectedTime = $inputData['time'];
            $location = $inputData['location'];
            $serviceID = $inputData['serviceID'];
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
        } else {
            echo json_encode(["success" => false, "message" => "Invalid input data or missing Service ID."]);
        }
        exit; // Ensure no further output
    }

    // If this is a GET request, prepare data for HTML rendering
    if (isset($_GET['serviceID'])) {
        $serviceID = intval($_GET['serviceID']);

        // Fetch service details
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
            echo "Invalid Service ID.";
            exit;
        }
        $stmt->close();
    } else {
        echo "Service ID not provided.";
        exit;
    }

    // Fetch user's car plate numbers for the dropdown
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
    <title>Home Appointment Services</title>
    <link rel="stylesheet" href="../assets/css/service.css">
</head>
<body class="service-body">
    <div class="service-popup-container" id="servicePopup">
        <h2 class="popup-title">Home Service</h2>
        <p>Service: <?php echo htmlspecialchars($serviceDesc); ?></p>
        <p>Service Fee: ₱<?php echo htmlspecialchars($serviceFee); ?></p>
        
        <!-- Hidden input to store the selected service ID -->
        <input type="hidden" id="serviceID" value="<?php echo htmlspecialchars($serviceID); ?>">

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

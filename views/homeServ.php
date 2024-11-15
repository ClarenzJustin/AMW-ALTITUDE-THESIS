<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require('../core/sessionValidation.php');
require('../core/db.php');

try {
    $loggedInAccID = $_SESSION['Acc_ID'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        header('Content-Type: application/json');
        $inputData = json_decode(file_get_contents("php://input"), true);

        if ($inputData && isset($inputData['serviceID'])) {
            $selectedCar = $inputData['car'];
            $selectedDate = $inputData['date'];
            $location = $inputData['location'];
            $serviceID = $inputData['serviceID'];
            $status = "Requested";

            // Validate the selected date is not in the past
            $currentDate = new DateTime();
            $selectedDateObj = new DateTime($selectedDate);

            if ($selectedDateObj < $currentDate) {
                echo json_encode(["success" => false, "message" => "Cannot select a past date."]);
                exit;
            }

            // Check if the service is ECU mapping
            $serviceQuery = "SELECT Service_Desc FROM car_services WHERE Service_ID = ?";
            $serviceStmt = $conn->prepare($serviceQuery);
            $serviceStmt->bind_param("i", $serviceID);
            $serviceStmt->execute();
            $serviceResult = $serviceStmt->get_result();
            
            if ($serviceResult->num_rows > 0) {
                $serviceData = $serviceResult->fetch_assoc();
                $serviceDesc = $serviceData['Service_Desc'];
                
                // If the service is ECU Mapping, validate the car brand
                if (strtolower($serviceDesc) === "ecu mapping") {
                    $allowedBrands = ['Toyota', 'Mitsubishi', 'Honda', 'Ford', 'Isuzu', 'Nissan', 'Hyundai'];
                    
                    // Fetch the brand of the selected car
                    $brandQuery = "SELECT Brand FROM car_information WHERE Car_ID = ?";
                    $brandStmt = $conn->prepare($brandQuery);
                    $brandStmt->bind_param("i", $selectedCar);
                    $brandStmt->execute();
                    $brandResult = $brandStmt->get_result();

                    if ($brandResult->num_rows > 0) {
                        $brandRow = $brandResult->fetch_assoc();
                        $carBrand = $brandRow['Brand'];

                        // Check if the car brand is allowed for ECU mapping
                        if (!in_array($carBrand, $allowedBrands)) {
                            echo json_encode([
                                "success" => false,
                                "message" => "ECU mapping service is only available for the following brands: " 
                                             . implode(", ", $allowedBrands) . "."
                            ]);
                            exit;
                        }
                    } else {
                        echo json_encode(["success" => false, "message" => "Invalid car selected."]);
                        exit;
                    }

                    $brandStmt->close();
                }
            } else {
                echo json_encode(["success" => false, "message" => "Invalid Service ID."]);
                exit;
            }

            $serviceStmt->close();

            // Insert appointment into the database if all validations pass
            $appointmentQuery = "
                INSERT INTO appointments 
                (Date, Car_ID, Type, Service_ID, Location, Status) 
                VALUES (?, ?, 'Home Service', ?, ?, ?)";
            $stmt = $conn->prepare($appointmentQuery);
            $stmt->bind_param("sisss", $selectedDate, $selectedCar, $serviceID, $location, $status);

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
            echo "Invalid Service ID.";
            exit;
        }
        $stmt->close();
    } else {
        echo "Service ID not provided.";
        exit;
    }

    $carOwnerQuery = "SELECT CarOwner_ID, Address FROM car_owner_credentials WHERE Acc_ID = ?";
    $carOwnerStmt = $conn->prepare($carOwnerQuery);
    $carOwnerStmt->bind_param("i", $loggedInAccID);
    $carOwnerStmt->execute();
    $carOwnerResult = $carOwnerStmt->get_result();
    $address = '';

    $plateNumbers = [];
    if ($carOwnerResult->num_rows > 0) {
        $carOwnerRow = $carOwnerResult->fetch_assoc();
        $carOwnerID = $carOwnerRow['CarOwner_ID'];
        $address = $carOwnerRow['Address'];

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

    // Fetch all services for additional services popup
    $services = [];
    $serviceQueryAll = "SELECT Service_Desc, Service_Fee FROM car_services";
    $serviceStmtAll = $conn->prepare($serviceQueryAll);
    $serviceStmtAll->execute();
    $serviceResultAll = $serviceStmtAll->get_result();
    while ($serviceRow = $serviceResultAll->fetch_assoc()) {
        $services[] = $serviceRow;
    }
    $serviceStmtAll->close();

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <style>
        .toggle-group .toggle-on {
            background-color: #28a745 !important;
            color: white !important;
        }
        .toggle-group .toggle-off {
            background-color: #0d6efd !important;
            color: white !important;
        }
        .slider-toggle {
            position: relative;
            display: inline-block;
            width: 54px;
            height: 30.6px;
        }
        .slider-toggle input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: grey;
            transition: .4s;
        }
        .slider:before {
            position: absolute;
            content: "NO";
            height: 23.4px;
            width: 23.4px;
            left: 3.6px;
            bottom: 3.6px;
            background-color: white;
            color: black;
            font-size: 10px;
            font-weight: bold;
            text-align: center;
            line-height: 23.4px;
            transition: .4s;
        }
        input:checked + .slider {
            background-color: #0052cc;
        }
        input:checked + .slider:before {
            transform: translateX(23.4px);
            content: "YES";
        }
        .slider.round {
            border-radius: 34px;
        }
        .slider.round:before {
            border-radius: 50%;
        }
        .form-label {
            font-weight: bold;
        }
    </style>
</head>
<body class="service-body">
    <div class="service-popup-container" id="servicePopup">
        <h2 class="popup-title">Home Service</h2>
        <p>Service: <?php echo htmlspecialchars($serviceDesc); ?></p>
        <p>Service Fee: ₱<?php echo htmlspecialchars($serviceFee); ?></p>

        <input type="hidden" id="serviceID" value="<?php echo htmlspecialchars($serviceID); ?>">

        <p>Location:</p>
        <input type="text" class="popup-input" placeholder="Location" id="location"
               value="<?php echo htmlspecialchars($address)?>" required>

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

        <div class="d-flex align-items-center mb-3">
            <label class="me-2 form-label">Do you want to add more services?</label>
            <label class="slider-toggle">
                <input type="checkbox" id="addMoreServices" onchange="toggleAdditionalServices()">
                <span class="slider round"></span>
            </label>
        </div>

        <div id="additionalServicesPopup" class="service-popup-container" style="display: none;">
    <h3 class="popup-title">Additional Services</h3>
    <table id="servicesTable" class="table table-bordered">
        <thead>
            <tr>
                <th>Service</th>
                <th>Price</th>
                <th>Select</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($services as $service): ?>
                <tr>
                    <td><?php echo htmlspecialchars($service['Service_Desc']); ?></td>
                    <td>₱<?php echo htmlspecialchars($service['Service_Fee']); ?></td>
                    <td><input type="checkbox" name="services[]" value="<?php echo htmlspecialchars($service['Service_Desc']); ?>"></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <button class="btn btn-secondary mt-2" onclick="closeAdditionalServicesPopup()">Close</button>
</div>


        <button class="popup-submit-button" onclick="submitAppointment()">Submit</button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <script src="../assets/js/service.js"></script>
    <script>
        function toggleAdditionalServices() {
            const checkbox = document.getElementById('addMoreServices');
            const additionalServicesPopup = document.getElementById('additionalServicesPopup');

            if (checkbox.checked) {
                additionalServicesPopup.style.display = 'block';
            } else {
                additionalServicesPopup.style.display = 'none';
            }
        }

        function closeAdditionalServicesPopup() {
            document.getElementById('additionalServicesPopup').style.display = 'none';
            document.getElementById('addMoreServices').checked = false;
        }
    </script>
</body>
</html>

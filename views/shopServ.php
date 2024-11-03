<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require('../core/sessionValidation.php');
require('../core/db.php');

try {
    $loggedInAccID = $_SESSION['Acc_ID']; 

    // Retrieve CarOwner_ID for the logged-in user
    $carOwnerQuery = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
    $carOwnerStmt = $conn->prepare($carOwnerQuery);
    $carOwnerStmt->bind_param("i", $loggedInAccID);
    $carOwnerStmt->execute();
    $carOwnerResult = $carOwnerStmt->get_result();

    if ($carOwnerResult->num_rows > 0) {
        $carOwnerRow = $carOwnerResult->fetch_assoc();
        $carOwnerID = $carOwnerRow['CarOwner_ID'];

        // Retrieve cars owned by the logged-in user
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

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $inputData = json_decode(file_get_contents("php://input"), true);

        if ($inputData) {
            $selectedCar = $inputData['car'];
            $selectedDate = $inputData['date'];
            $selectedTime = $inputData['time'];
            $serviceID = $inputData['serviceID'];
            $status = "Pending";
            $requestStatus = "Requested";

            // Validate time range (08:00 AM to 05:00 PM)
            $timeParts = explode(':', $selectedTime);
            $hours = (int) $timeParts[0];
            $minutes = (int) $timeParts[1];
            if ($hours < 8 || ($hours >= 17 && $minutes > 0)) {
                echo json_encode(["success" => false, "message" => "Please select a time between 08:00 AM and 05:00 PM."]);
                exit;
            }

            // Check if the selected date and time are valid (not in the past)
            $currentDateTime = new DateTime();
            $selectedDateTime = new DateTime("$selectedDate $selectedTime");
            if ($selectedDateTime < $currentDateTime) {
                echo json_encode(["success" => false, "message" => "Cannot select a past date or time."]);
                exit;
            }

            // Insert the appointment into the database
            $appointmentQuery = "
                INSERT INTO appointments 
                (Date, Time, Car_ID, Type, Service_ID, Status, Request_Status) 
                VALUES (?, ?, ?, 'Shop Service', ?, ?, ?)";
            $stmt = $conn->prepare($appointmentQuery);
            $stmt->bind_param("ssis", $selectedDate, $selectedTime, $selectedCar, $serviceID, $status, $requestStatus);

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
    <title>Shop Appointment Services</title>
    <link rel="stylesheet" href="../assets/css/service.css">
</head>
<body class="service-body">

    <div class="service-navbar">
        Shop Appointment Services
    </div>

    <div class="service-main-content">
        <h2 style="text-align: center;">List of Services by Autobarts</h2>
        
        <div class="service-container">
            <?php
            // Retrieve available services for shop appointments
            $query = "SELECT Service_ID, Service_Desc, Service_Fee, Service_Icon FROM car_services WHERE Status = 1";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $serviceID = htmlspecialchars($row['Service_ID']);
                    $serviceDesc = htmlspecialchars($row['Service_Desc']);
                    $serviceFee = htmlspecialchars($row['Service_Fee']);
                    $serviceIcon = ($row['Service_Icon']);
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $image_mime_type = $finfo->buffer($serviceIcon);

                    $base64_image = base64_encode($serviceIcon);
                    ?>
                    <div class="service-card" onclick="openPopup('<?php echo $serviceID; ?>')">
                        <img id="service_icon_<?php echo $serviceID; ?>"
                             src="data:<?php echo $image_mime_type; ?>;base64,<?php echo $base64_image; ?>"
                             alt="<?php echo $serviceDesc; ?>"
                             class="service-image">
                        <h3 class="service-title"><?php echo $serviceDesc; ?></h3>
                        <p class="service-price">₱<?php echo $serviceFee; ?></p>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No services available.</p>";
            }
            ?>
        </div>
    </div>

    <div class="service-footer">
        <button class="service-footer-button" onclick="location.href='homepage.php'">
            <img src="../assets/images/home.png" alt="Home">
            <span>Home</span>
        </button>
        <button class="service-footer-button" onclick="location.href='servRequest.php'">
            <img src="../assets/images/request.png" alt="Request">
            <span>Request</span>
        </button>
        <button class="service-footer-button" onclick="location.href='../core/logout.php'">
            <img src="../assets/images/logout.png" alt="Logout">
            <span>Logout</span>
        </button>
    </div>

    <div class="service-dimmed-background hidden" id="dimmedBackground" onclick="closePopup()"></div>

    <div class="service-popup-container hidden" id="servicePopup">
        <h2 class="popup-title">Service Details</h2>
        <input type="hidden" id="serviceID" value="">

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


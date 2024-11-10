<?php
session_start();
require 'db.php';

header('Content-Type: application/json');
if (!isset($_SESSION['Acc_ID'])) {
    echo json_encode(['error' => 'Unauthorized access. Please log in.']);
    exit;
}

function containsInvalidCharacters($input) {
    return !preg_match('/^[A-Z0-9]+$/', $input) || empty($input);
}

$accountID = $_SESSION['Acc_ID'];

$query = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    echo json_encode(['error' => 'Query preparation failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param('i', $accountID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['error' => 'No matching CarOwner_ID found.']);
    exit;
}

$row = $result->fetch_assoc();
$carOwnerID = $row['CarOwner_ID'];
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carManufacturer = $_POST['carManufacturer'] ?? null;
    $carModel = $_POST['carModel'] ?? null;
    $fuelType = $_POST['fuelType'] ?? null;
    $yearModel = $_POST['yearModel'] ?? null;
    $plateNumber = $_POST['plateNumber'] ?? null;

    if (!$carManufacturer || !$carModel || !$fuelType || !$yearModel || !$plateNumber) {
        echo json_encode(['error' => 'All fields are required.']);
        exit;
    }

    $checkPlateQuery = "SELECT COUNT(*) FROM car_information WHERE Plate_Num = ?";
    $checkStmt = $conn->prepare($checkPlateQuery);
    $checkStmt->bind_param('s', $plateNumber);
    $checkStmt->execute();
    $checkStmt->bind_result($plateCount);
    $checkStmt->fetch();
    $checkStmt->close();

    if ($plateCount > 0) {
        echo json_encode(['error' => 'Plate number already exists.']);
        return;
    }

    $insertQuery = "INSERT INTO car_information (CarOwner_ID, Brand, Model, Year, Plate_Num, Fuel_Type) 
                    VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);

    if (!$stmt) {
        echo json_encode(['error' => 'Insert query preparation failed: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param('ississ', $carOwnerID, $carManufacturer, $carModel, $yearModel, $plateNumber, $fuelType);

    if ($stmt->execute()) {
        echo json_encode(['success' => 'Car registered successfully!']);
    } else {
        echo json_encode(['error' => 'Insert failed: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['error' => 'Invalid request method.']);
}
?>

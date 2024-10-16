<?php
session_start();
require 'db.php';

if (!isset($_SESSION['Acc_ID'])) {
    header("Location: login.php");
    exit;
}

$accountID = $_SESSION['Acc_ID'];

$query = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    die('Query Prepare Failed: ' . $conn->error);
}

$stmt->bind_param('i', $accountID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('No matching CarOwner_ID found for this account.');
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
        die('Error: All form fields are required.');
    }

    $insertQuery = "INSERT INTO car_information (CarOwner_ID, Brand, Model, Year, Plate_Num, Fuel_Type) 
                    VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);

    if (!$stmt) {
        die('Insert Query Prepare Failed: ' . $conn->error);
    }

    $stmt->bind_param('ississ', $carOwnerID, $carManufacturer, $carModel, $yearModel, $plateNumber, $fuelType);

    if ($stmt->execute()) {
        echo "<script>alert('Car registered successfully!'); window.location.href='homepage.php';</script>";
    } else {
        die('Insert Failed: ' . $stmt->error);
    }

    $stmt->close();
    $conn->close();
} else {
    die('Invalid request method.');
}
?>

<?php
require_once '../core/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carID = $_POST['carID'];
    $brand = $_POST['carManufacturer'];
    $model = $_POST['carModel'];
    $fuelType = $_POST['fuelType'];
    $year = $_POST['yearModel'];
    $plateNum = strtoupper($_POST['plateNumber']);

    $stmt = $conn->prepare("UPDATE car_information SET Brand = ?, Model = ?, Fuel_Type = ?, Year = ?, Plate_Num = ? WHERE Car_ID = ?");
    $stmt->bind_param("sssssi", $brand, $model, $fuelType, $year, $plateNum, $carID);

    if ($stmt->execute()) {
        echo "Car updated successfully!";
        header("Location: ../views/carList.php");
        exit;
    } else {
        echo "Failed to update car: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

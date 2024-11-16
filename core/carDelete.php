<?php
require_once '../core/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carID = $_POST['carID'];

    $stmt = $conn->prepare("DELETE FROM car_information WHERE Car_ID = ?");
    $stmt->bind_param("i", $carID);

    if ($stmt->execute()) {
        echo "Car deleted successfully!";
        header("Location: ../views/carList.php");
        exit;
    } else {
        echo "Failed to delete car: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

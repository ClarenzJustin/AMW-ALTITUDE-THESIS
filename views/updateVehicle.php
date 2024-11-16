<?php
require_once '../core/db.php';

// Fetch car details using Car_ID from the query string
$carID = $_GET['Car_ID'] ?? null;

if ($carID) {
    $stmt = $conn->prepare("SELECT * FROM car_information WHERE Car_ID = ?");
    $stmt->bind_param("i", $carID);
    $stmt->execute();
    $result = $stmt->get_result();
    $car = $result->fetch_assoc();
    $stmt->close();

    if (!$car) {
        echo "Car not found.";
        exit;
    }
} else {
    echo "No Car ID provided.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Vehicle</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="carRegister_body">

    <div class="profile-header">
        <h1>My Registered Cars</h1>
    </div>

<div class="carRegister_container">
    <form id="carUpdateForm" method="POST" action="../core/carUpdate.php">
        <input type="hidden" name="carID" value="<?= htmlspecialchars($car['Car_ID']) ?>">

        <label for="carManufacturer">Vehicle Manufacturer</label>
        <select id="carManufacturer" name="carManufacturer" required>
            <option value="<?= htmlspecialchars($car['Brand']) ?>" selected>
                <?= htmlspecialchars($car['Brand']) ?>
            </option>
        </select>

        <label for="carModel">Vehicle Model</label>
        <select id="carModel" name="carModel" required>
            <option value="<?= htmlspecialchars($car['Model']) ?>" selected>
                <?= htmlspecialchars($car['Model']) ?>
            </option>
        </select>

        <label for="fuelType">Fuel Type</label>
        <select id="fuelType" name="fuelType" required>
            <option value="<?= htmlspecialchars($car['Fuel_Type']) ?>" selected>
                <?= htmlspecialchars($car['Fuel_Type']) ?>
            </option>
            <option value="Unleaded">Unleaded</option>
            <option value="Diesel">Diesel</option>
            <option value="Regular">Regular</option>
            <option value="Premium">Premium</option>
            <option value="Premium+">Premium+</option>
        </select>

        <label for="yearModel">Year Model</label>
        <input type="number" id="yearModel" name="yearModel" min="1990" max="2025" 
               value="<?= htmlspecialchars($car['Year']) ?>" required>

        <label for="plateNumber">Plate Number</label>
        <input type="text" id="plateNumber" name="plateNumber" 
               value="<?= htmlspecialchars($car['Plate_Num']) ?>" oninput="toUpperCase(this)" required>

        <button type="submit">Update Vehicle</button>
    </form>

    <form method="POST" action="../core/carDelete.php" onsubmit="return confirm('Are you sure you want to delete this vehicle?')">
        <input type="hidden" name="carID" value="<?= htmlspecialchars($car['Car_ID']) ?>">
        <button type="submit" style="background-color: red; color: white;">Delete Vehicle</button>
    </form>
</div>

<div class="home-footer">
    <button class="home-footer-button" onclick="location.href='homepage.php'">
        <img src="../assets/images/home.png" alt="Home">
        <span>Home</span>
    </button>
    <button class="home-footer-button" onclick="location.href='myAppointments.php'">
        <img src="../assets/images/user-appoint.png" alt="Appointments">
        <span>Appointments</span>
    </button>
    <button class="home-footer-button" onclick="location.href='carList.php'">
        <img src="../assets/images/car-register.png" alt="Car Register">
        <span>Your Vehicles</span>
    </button>
    <button class="home-footer-button" onclick="location.href='profile_form.php'">
        <img src="../assets/images/user-profile.png" alt="Profile">
        <span>Profile</span>
    </button>
</div>

<script src="../assets/js/carRegister.js"></script>
</body>
</html>
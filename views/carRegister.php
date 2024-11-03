<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Registration</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</head>
<body class="carRegister_body">

<button class="carRegister_back-button" onclick="history.back()">
    <i class="fas fa-arrow-left"></i> Back
</button>

<div class="carRegister_container">
    <h1>Car Registration</h1>
    <form id="carRegisterForm" method="POST" action="../core/carReg.php">
        <label for="carManufacturer">Car Manufacturer</label>
        <select id="carManufacturer" name="carManufacturer" required>
            <option value="">Select Manufacturer</option>
        </select>

        <label for="carModel">Car Model</label>
        <select id="carModel" name="carModel" required>
            <option value="">Select Model</option>
        </select>

        <label for="fuelType">Fuel Type</label>
        <input type="text" id="fuelType" name="fuelType" placeholder="Enter Fuel Type" required>

        <label for="yearModel">Year Model</label>
        <input type="number" id="yearModel" name="yearModel" min="1990" max="2025" placeholder="Year Model" required>

        <label for="plateNumber">Plate Number</label>
        <input type="text" id="plateNumber" name="plateNumber" placeholder="Enter Plate Number" required>

        <button type="submit">Register Car</button>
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
        <button class="home-footer-button" onclick="location.href='carRegister.php'">
            <img src="../assets/images/car-register.png" alt="Car Register">
            <span>Vehicle</span>
        </button>
        <button class="home-footer-button" onclick="location.href='profile_form.php'">
            <img src="../assets/images/user-profile.png" alt="Profile">
            <span>Profile</span>
        </button>
    </div>
<script src="../assets/js/carRegister.js"></script>

</body>
</html>


<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Registration</title>
    <link rel="stylesheet" href="..\assets\css\styles.css">
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</head>

<style>
.carRegister_back-button {
    position: absolute;
    top: 10px;
    left: 10px;
    background-color: #f0f0f0;
    border: none;
    padding: 10px 15px;
    font-size: 16px;
    cursor: pointer;
    display: flex; 
    align-items: center;
    transition: background-color 0.3s ease;
}

.carRegister_back-button:hover {
    background-color: #e0e0e0;
}

.carRegister_back-button i {
    margin-right: 5px;
    font-size: 16px;
}
</style>

<body class="carRegister_body">

<button class="carRegister_back-button" onclick="history.back()">
    <i class="fas fa-arrow-left"></i> Back
</button>

<div class="carRegister_container">
    <h1>Car Registration</h1>
    <form id="carRegisterForm">
    
        <label for="carManufacturer">Car Manufacturer</label>
        <select id="carManufacturer" required>
            <option value="">Select Manufacturer</option>
        </select>

        <label for="carModel">Car Model</label>
        <select id="carModel" required>
            <option value="">Select Model</option>
        </select>

        <label for="fuelType">Fuel Type</label>
        <input type="text" id="fuelType" placeholder="Enter Fuel Type" required>

        <label for="yearModel">Year Model</label>
        <input type="number" id="yearModel" name="yearModel" min="1960" max="2025" placeholder="Year Model" required>

        <label for="plateNumber">Plate Number</label>
        <input type="text" id="plateNumber" placeholder="Enter Plate Number" required>

        <button type="submit">Register Car</button>
    </form>
</div>

<script src="..\assets\js\carRegister.js"></script>

</body>
</html> -->

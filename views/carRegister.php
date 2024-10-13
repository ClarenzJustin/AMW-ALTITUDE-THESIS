<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Registration</title>
    <link rel="stylesheet" href="..\assets\css\styles.css">
</head>

<body class="carRegister_body">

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
        <input type="number" id="yearModel" name="yearModel" min="1990" max="2025" placeholder="Year Model (1990-2025)" required>

        <label for="plateNumber">Plate Number</label>
        <input type="text" id="plateNumber" placeholder="Enter Plate Number" required>

        <button type="submit">Register Car</button>
    </form>
</div>

<script src="..\assets\js\carRegister.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Registration</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    
</head>
<body class="carRegister_body">

<div class="carRegistration-header">
    <h1>Vehicle Registration</h1>
</div>


<div class="carRegister_container">
    <form id="carRegisterForm" method="POST" action="../core/carReg.php">
        <label for="carManufacturer">Vehicle Manufacturer</label>
        <select id="carManufacturer" name="carManufacturer" required>
            <option value="">Select Manufacturer</option>
        </select>

        <label for="carModel">Vehicle Model</label>
        <select id="carModel" name="carModel" required>
            <option value="">Select Model</option>
        </select>

        <label for="fuelType">Fuel Type</label>
        <input type="text" id="fuelType" name="fuelType" placeholder="Enter Fuel Type" required>

        <label for="yearModel">Year Model</label>
        <input type="number" id="yearModel" name="yearModel" min="1990" max="2025" placeholder="Year Model" required>

        <script>
            function toUpperCase(element){
                element.value = element.value.toUpperCase();
            }
        </script>
        <label for="plateNumber">Plate Number</label>
        <input type="text" id="plateNumber" name="plateNumber" placeholder="Enter Plate Number"
               oninput="toUpperCase(this)">

        <button type="submit">Register Vehicle</button>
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
<script>
    window.addEventListener("beforeunload", function(event) {
        // Create an AJAX request to call the logout script
        navigator.sendBeacon("../core/logout.php");
    });
</script>
<script src="../assets/js/carRegister.js"></script>

</body>
</html>


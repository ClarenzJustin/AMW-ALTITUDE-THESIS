<?php
require('../core/sessionValidation.php');
require('../core/db.php');

$query = "SELECT F_Name, L_Name, Status FROM mechanic_credentials";
$result = mysqli_query($conn, $query);
$mechanics = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $mechanics[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Mechanics</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="car-mechanics">
    <div class="cmech-header">
        <img src="../assets/images/Logo2.png" alt="Altitude">
    </div>

    <div class="cmech-content">
        <h1>Car Mechanics</h1>

        <div class="cmech-labels">
            <span>Name:</span>
            <span>Status</span>
        </div>

        <ul class="mechanic-list">
            <?php foreach ($mechanics as $mechanic): ?>
                <li class="mechanic-item">
                    <span class="mechanic-name"><?php echo $mechanic['F_Name'] . ' ' . $mechanic['L_Name']; ?></span>
                    <button class="status <?php echo strtolower(str_replace(' ', '-', $mechanic['Status'])); ?>" 
                    onclick="openPopup('<?php echo $mechanic['F_Name'] . ' ' . $mechanic['L_Name']; ?>', '<?php echo $mechanic['Status']; ?>')">
                <?php echo $mechanic['Status']; ?>
                </button>
            </li>
        <?php endforeach; ?>
    </ul>

        <div class="add-remove-container">
            <button id="add-remove-mechanic-btn" onclick="showAddRemovePopup()">
                <div class="icon-container">
                    <img src="../assets/images/editmech.png" alt="Edit Mechanic">
                </div>
                <span>ADD/REMOVE <br> MECHANIC</span>
            </button>
        </div>
    </div>
    
    <div class="footer-home">
        <button class="footer-button" onclick="window.location.href='adminhp.php'" alt="home-home">
            <img src="../assets/images/home.png" alt="homeButton">Home</button>
        <button class="footer-button" onclick="window.location.href='adminServices.php'" alt="services-home">
            <img src="../assets/images/services.png" alt="servicesButton">Services</button>
        <button class="footer-button" onclick="window.location.href='adminRecords.php'" alt="records-home">
            <img src="../assets/images/request.png" alt="recordsButton">Records</button>
        <button class="footer-button" onclick="window.location.href='../core/logout.php'" alt="logout-home">
            <img src="../assets/images/logout.png" alt="logoutButton">Logout</button>
    </div>

    <div id="status-popup" class="popup">
        <div class="status-content">
            <span class="close" onclick="closePopup()">&times;</span>
            <h2>Select Status</h2>
            <div class="status-options">
                <button onclick="changeStatus('AVAILABLE')">AVAILABLE</button>
                <button onclick="changeStatus('ON GOING JOB')">ON GOING JOB</button>
                <button onclick="changeStatus('UNAVAILABLE')">UNAVAILABLE</button>
                <button onclick="changeStatus('OFF DUTY')">OFF DUTY</button>
            </div>
        </div>
    </div>

    <div id="add-remove-popup" class="popup">
    <div class="add-remove-content">
        <span class="close" onclick="closeAddRemovePopup()">&times;</span>
        <h2>Add or Remove Mechanic</h2>
        <div id="add-mechanic">
            <h3>Add Mechanic</h3>
            <input type="text" id="add-first-name" placeholder="First Name" required>
            <input type="text" id="add-last-name" placeholder="Last Name" required>
            <input type="text" id="add-phone-number" placeholder="Phone Number" required>
            <button onclick="addMechanic()">Add Mechanic</button>
        </div>
        <div id="remove-mechanic">
            <h3>Remove Mechanic</h3>
            <select id="remove-mechanic-select">
                <option value="" disabled selected>Select a Mechanic</option>
                <?php foreach ($mechanics as $mechanic): ?>
                    <option value="<?php echo $mechanic['F_Name'] . ' ' . $mechanic['L_Name']; ?>">
                        <?php echo $mechanic['F_Name'] . ' ' . $mechanic['L_Name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button onclick="removeMechanic()">Remove Mechanic</button>
        </div>
    </div>
</div>

    <script src="../assets/js/carMechanics.js"></script>
</body>
</html>
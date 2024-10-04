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
<body class="homepage-body">
    <div class="header-home">
        <img src="../assets/images/Logo2.png" alt="Logo2">
    </div>

    <div class="container-home">
        <h1>Car Mechanics Management</h1>
        <div class="adminbox">
            <h2>Mechanics List</h2>
            <div id="mechanics-container">
                <?php foreach ($mechanics as $mechanic): ?>
                    <div class="mechanic-item">
                        <span>Name: <?php echo $mechanic['F_Name'] . ' ' . $mechanic['L_Name']; ?></span>
                        <button class="status-button <?php echo strtolower(str_replace(' ', '-', $mechanic['Status'])); ?>" onclick="showPopup('<?php echo $mechanic['F_Name'] . ' ' . $mechanic['L_Name']; ?>', '<?php echo $mechanic['Status']; ?>')">
                            <?php echo $mechanic['Status']; ?>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="add-remove-container">
            <button id="add-remove-mechanic-btn" onclick="showAddRemovePopup()">
                <div class="icon-container">
                    <img src="../assets/images/editmech.png" alt="Edit Mechanic">
                </div>
            <span>Add / Remove Mechanic</span>
            </button>
        </div>
    </div>

    <div class="footer-home">
        <button class="footer-button" onclick="window.location.href='adminhp.php'" alt="home-home">
            <img src="../assets/images/home.png" alt="homeButton">
            Home
        </button>
        <button class="footer-button" onclick="window.location.href='adminServices.php'" alt="services-home">
            <img src="../assets/images/services.png" alt="servicesButton">
            Services
        </button>
        <button class="footer-button" onclick="window.location.href='adminRecords.php'" alt="records-home">
            <img src="../assets/images/request.png" alt="recordsButton">
            Records
        </button>
        <button class="footer-button" onclick="window.location.href='../core/logout.php'" alt="logout-home">
            <img src="../assets/images/logout.png" alt="logoutButton">
            Logout
        </button>
    </div>

    <div class="cmpopup" id="cmpopup">
        <div class="cmpopup-content" id="cmpopup-content">
            <h3 id="mechanic-name"></h3>
            <p id="mechanic-status"></p>
            <button onclick="closePopup()">Close</button>
        </div>
    </div>

    <div class="add-remove-popup" id="add-remove-popup">
        <div class="add-remove-popup-content">
            <h3>What would you like to do?</h3>
            <button onclick="addMechanic()">Add</button>
            <button onclick="removeMechanic()">Remove</button>
            <button onclick="closeAddRemovePopup()">Close</button>
        </div>
    </div>

    <script src="../assets/js/carMechanics.js"></script>
</body>
</html>

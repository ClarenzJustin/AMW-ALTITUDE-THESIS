<?php
require('../core/sessionValidation.php');
require('../core/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Appointment Services</title>
    <link rel="stylesheet" href="../assets/css/service.css">
</head>
<body class="service-body">

    <div class="service-navbar">
        Shop Appointment Services
    </div>

    <div class="service-main-content">
        <h2 style="text-align: center;">List of Services by Autobarts</h2>
        
        <div class="service-container">
            <?php
            $query = "SELECT Service_Desc, Service_Fee, Service_Icon FROM car_services";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $serviceDesc = htmlspecialchars($row['Service_Desc']);
                    $serviceFee = htmlspecialchars($row['Service_Fee']);
                    $serviceIcon = !empty($row['Service_Icon']) ? htmlspecialchars($row['Service_Icon']) : 'servicetest1.png';
                    ?>
                    <div class="service-card" onclick="openPopup('<?php echo $serviceDesc; ?>')">
                        <img src="../assets/images/<?php echo $serviceIcon; ?>" alt="<?php echo $serviceDesc; ?>" class="service-image">
                        <h3 class="service-title"><?php echo $serviceDesc; ?></h3>
                        <p class="service-price">$<?php echo $serviceFee; ?></p>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No services available.</p>";
            }
            ?>
        </div>
    </div>

    <div class="service-footer">
        <button class="service-footer-button" onclick="location.href='homepage.php'">
            <img src="../assets/images/home.png" alt="Home">
            <span>Home</span>
        </button>
        <button class="service-footer-button" onclick="location.href='servRequest.php'">
            <img src="../assets/images/request.png" alt="Request">
            <span>Request</span>
        </button>
        <button class="service-footer-button" onclick="location.href='../core/logout.php'">
            <img src="../assets/images/logout.png" alt="Logout">
            <span>Logout</span>
        </button>
    </div>

    <div class="service-dimmed-background hidden" id="dimmedBackground" onclick="closePopup()"></div>

    <div class="service-popup-container hidden" id="servicePopup">
        <h2 class="popup-title">Service Details</h2>
        <h3 id="popupServiceDesc" class="popup-title"></h3>
        <button class="popup-button">Select a Car</button>
        <button class="popup-button">Date</button>
        <button class="popup-button">Time</button>
        <button class="popup-submit-button">Submit</button>
    </div>

    <script src="../assets/js/service.js"></script>
</body>
</html>

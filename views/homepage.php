<?php
require('../core/sessionValidation.php');
require('../core/db.php');

$loggedInAccID = $_SESSION['Acc_ID']; 

$carOwnerQuery = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?";
$carOwnerStmt = $conn->prepare($carOwnerQuery);
$carOwnerStmt->bind_param("i", $loggedInAccID);
$carOwnerStmt->execute();
$carOwnerResult = $carOwnerStmt->get_result();

if ($carOwnerResult->num_rows > 0) {
    $carOwnerRow = $carOwnerResult->fetch_assoc();
    $carOwnerID = $carOwnerRow['CarOwner_ID'];

    $carQuery = "SELECT Plate_Num FROM car_information WHERE CarOwner_ID = ?";
    $carStmt = $conn->prepare($carQuery);
    $carStmt->bind_param("i", $carOwnerID);
    $carStmt->execute();
    $carResult = $carStmt->get_result();

    $plateNumbers = [];
    
    while ($carRow = $carResult->fetch_assoc()) {
        $plateNumbers[] = $carRow['Plate_Num'];
    }
} else {
    $plateNumbers = [];
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/service.css">
</head>
<body class="homepage-body">
    <div class="header-home">
        <img src="../assets/images/Logo2.png" alt="Logo2">
        <h1>Goodmorning, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    </div>

    <div class="service-main-content">
        <h2>List of Services by Autobarts</h2>
        <div class="service-container">
            <?php
                $query = "SELECT Service_ID, Service_Desc, Service_Fee, Service_Icon, Home_Service FROM car_services";
                $result = mysqli_query($conn, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $serviceID = htmlspecialchars($row['Service_ID']);
                        $serviceDesc = htmlspecialchars($row['Service_Desc']);
                        $serviceFee = htmlspecialchars($row['Service_Fee']);
                        $serviceIcon = ($row['Service_Icon']);
                        $isHomeServ = ($row['Home_Service']);
                        $finfo = new finfo(FILEINFO_MIME_TYPE);
                        $image_mime_type = $finfo->buffer($serviceIcon);
                        $base64_image = base64_encode($serviceIcon);
                        ?>
                    <div class="service-card" onclick="openPopup('<?php echo $serviceID; ?>', <?php echo $isHomeServ; ?>)">
                        <img id="service_icon_<?php echo $serviceID; ?>"
                             src="data:<?php echo $image_mime_type; ?>;base64,<?php echo $base64_image; ?>"
                             alt="<?php echo $serviceDesc; ?>"
                             class="service-image">
                        <h3 class="service-title"><?php echo $serviceDesc; ?></h3>
                        <p class="service-price">₱<?php echo $serviceFee; ?></p>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No services available.</p>";
            }
            ?>
        </div>
    </div>

    <div class="service-dimmed-background" style="display: none;" onclick="closePopup()"></div>
    <div class="service-popup-container" style="display: none;">
        <button class="popup-close-button" onclick="closePopup()">×</button>
        <h2>Choose Mode of Appointment</h2>
        <div class="service-button-container">
            <button class="service-button" onclick="redirectToServicePage('homeServ.php')">Home Service</button>
        <button class="service-button" onclick="redirectToServicePage('shopServ.php')">Shop Appointment</button>
        </div>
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
    <script src="../assets/js/homepage.js"></script>
</body>
</html>

<?php
require('../core/sessionValidation.php');
require('../core/db.php');

// Set inactivity timeout duration (600 seconds = 10 minutes)
$inactivityLimit = 600;

// Check if last activity is set and if the timeout period has passed
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactivityLimit)) {
    // Destroy session and log out user if inactive for too long
    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
      
        $updateStatusSQL = "UPDATE accounts SET Status = 'Offline' Where Username = ?";
        $updateStatusStmt = $conn->prepare($updateStatusSQL);
        $updateStatusStmt->bind_param("s", $username);
        $updateStatusStmt->execute();
        $updateStatusStmt->close();
      
        session_unset();
        session_destroy();
      }

    session_unset();
    session_destroy();
    header("Location: ../core/logout.php"); // Redirect to logout page
    exit();
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();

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
</head>
<body class="my-appoints">
    <div class="appoints-header">
        <img src="../assets/images/Logo2.png" alt="Logo2">
        <h1>Good day, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    </div>
    
    <div class="tab-container">
        <div class="tab active" onclick="openTab(event, 'home')">Home</div>
        <div class="tab" onclick="openTab(event, 'allServ')">All Services</div>
    </div>
    
    <div id="home" class="tab-content active">
        <div class="service-main-content">
            <div class="service-container">
                <button class="#" onclick="location.href='Preventive.php'">
                    <img src="../assets/images/Preventive.png" alt="Preventive">
                    <span>Preventive Maintenance</span>
                </button>
            </div>
            <div class="service-container">
                <button class="#" onclick="location.href='Corrective.php'">
                    <img src="../assets/images/Corrective.png" alt="Corrective">
                    <span>Corrective Maintenance</span>
                </button>
            </div>
            <div class="service-container">
                <button class="#" onclick="location.href='conBased.php'">
                    <img src="../assets/images/Condition-Based.png" alt="Condition-Based">
                    <span>Condition-Based Maintenance</span>
                </button>
            </div>
            <div class="service-container">
                <button class="#" onclick="location.href='Scheduled.php'">
                    <img src="../assets/images/Scheduled.png" alt="Scheduled">
                    <span>Scheduled Maintenance</span>
                </button>
            </div>
            <div class="service-container">
                <button class="#" onclick="location.href='Emergency.php'">
                    <img src="../assets/images/Emergency.png" alt="Emergency">
                    <span>Emergency Maintenance</span>
                </button>
            </div>
            <div class="service-container">
                <button class="#" onclick="location.href='Predictive.php'">
                    <img src="../assets/images/Predictive.png" alt="Predictive">
                    <span>Predictive Maintenance</span>
                </button>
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
            <button class="home-footer-button" onclick="location.href='estimates.php'">
                <img src="../assets/images/calculator.png" alt="Estimation">
                <span>Estimation</span>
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
    </div>
    <style>
        .service-main-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 20px;
            padding: 20px;
        }

        .service-container {
            flex: 1 1 calc(33% - 40px);
            max-width: 30%;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #f8f8f8;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .service-container:hover {
            transform: scale(1.05);
        }

        .service-container img {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
        }

        .service-container span {
            font-size: 1.2em;
            font-weight: bold;
        }
    </style>

    
    <div id="allServ" class="tab-content">
    <div class="service-search-container">
            <input type="text" id="serviceSearch" onkeyup="filterServices()" placeholder="Search for services...">
        </div>
        
        <div class="service-container" id="serviceList">
            <?php
                $query = "SELECT Service_ID, Service_Desc, Service_Fee, Service_Icon, Home_Service FROM car_services WHERE Status = 1";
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
                    <div class="service-card" data-description="<?php echo strtolower($serviceDesc); ?>" onclick="openPopup('<?php echo $serviceID; ?>', <?php echo $isHomeServ; ?>)">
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

                <div class="service-dimmed-background" style="display: none;" onclick="closePopup()"></div>
                <div class="service-popup-container" style="display: none;">
                <button class="popup-close-button" onclick="closePopup()">×</button>
                    <h2>Choose Mode of Appointment</h2>
                <div class="service-button-container">
                    <button class="service-button" onclick="redirectToServicePage('homeServ.php')">Home Service</button>
                    <button class="service-button" onclick="redirectToServicePage('shopServ.php')">Shop Appointment</button>
                </div>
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
        <button class="home-footer-button" onclick="location.href='estimates.php'">
            <img src="../assets/images/calculator.png" alt="Estimation">
            <span>Estimation</span>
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
    <script>
        function openTab(event, tabId) {
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            event.currentTarget.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        }
    </script>
    <script src="../assets/js/homepage.js"></script>
    <script>
        // Function to filter services based on user input in the search bar
        function filterServices() {
            const searchInput = document.getElementById('serviceSearch').value.toLowerCase();
            const serviceCards = document.getElementsByClassName('service-card');

            for (let card of serviceCards) {
                const description = card.getAttribute('data-description');
                if (description.indexOf(searchInput) > -1) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            }
        }

        // Set inactivity limit in milliseconds (600000ms = 10 minutes)
        const inactivityLimit = 600000;
        let inactivityTimer;

        // Function to reset the inactivity timer
        function resetInactivityTimer() {
            // Clear existing timer
            clearTimeout(inactivityTimer);

            // Set a new timer that redirects after inactivity
            inactivityTimer = setTimeout(() => {
                window.location.href = '../core/logout.php';
            }, inactivityLimit);
        }

        // Event listeners for resetting the timer on user activity
        window.onload = resetInactivityTimer;
        document.onmousemove = resetInactivityTimer;
        document.onkeypress = resetInactivityTimer;
        document.onscroll = resetInactivityTimer;
    </script>
</body>
</html>

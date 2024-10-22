<?php
require('../core/sessionValidation.php');
require('../core/profile.php');
require('../core/db.php');

$loggedInAccID = $_SESSION['Acc_ID']; 
$carQuery = "SELECT Plate_Num FROM car_information WHERE CarOwner_ID = (SELECT CarOwner_ID FROM car_owner_credentials WHERE Acc_ID = ?)";
$carStmt = $conn->prepare($carQuery);
$carStmt->bind_param("i", $loggedInAccID);
$carStmt->execute();
$carResult = $carStmt->get_result();

$cars = [];
while ($carRow = $carResult->fetch_assoc()) {
    $cars[] = $carRow['Plate_Num'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="profile-page">
    <div class="profile-header">
        <h1>Profile</h1>
    </div>

    <div class="profile-container">
        <img src="../assets/images/Logo3.png" alt="Logo2">

        <div class="profile-field">
            <span class="label">First Name</span>
            <span class="value"><?php echo htmlspecialchars($firstName); ?></span>
        </div>

        <div class="profile-field">
            <span class="label">Last Name</span>
            <span class="value"><?php echo htmlspecialchars($lastName); ?></span>
        </div>

        <div class="profile-field">
            <span class="label">Mobile Number</span>
            <span class="value"><?php echo htmlspecialchars($mobileNumber); ?></span>
        </div>

        <button id="updateProfile" class="btn" alt="updateProfile">Update Profile</button>

        <div class="profile-dropdown">
            <button class="btn" id="carListButton">List of Cars</button>
            <div class="profile-dropdown-content" id="carDropdown">
                <?php foreach ($cars as $car): ?>
                    <a href="#"><?php echo htmlspecialchars($car); ?></a>
                <?php endforeach; ?>
                <?php if (empty($cars)): ?>
                    <span>No cars available</span>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <script src="../assets/js/profileForm.js"></script>
</body>
</html>

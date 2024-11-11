<?php   
require('../core/db.php');

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'];

// First, query for account type
$sql = "SELECT Acc_ID, Acc_Type FROM accounts WHERE Username = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $accountType = $row['Acc_Type'];
        $accID = $row['Acc_ID'];  // Save the account ID for the next query
    } else {
        echo "No user found!";
        exit();
    }
    $stmt->close();
}


if ($accountType == 'Mechanic') {
    $sql = "SELECT F_Name AS firstName, L_Name AS lastName, Phone_Number AS mobileNumber
            FROM mechanic_credentials WHERE Acc_ID = ?";
} else {
   
    $sql = "SELECT F_Name AS firstName, L_Name AS lastName, Phone_Number AS mobileNumber, Address AS address
            FROM car_owner_credentials WHERE Acc_ID = ?";
}

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $accID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $firstName = $row['firstName'];
        $lastName = $row['lastName'];
        $mobileNumber = $row['mobileNumber'];
        $address = $row['address'];
    } else {
        echo "No data found for the user in their respective table!";
        exit();
    }
    $stmt->close();
}

$conn->close();
?>


<script type="text/javascript">
    window.onload = function() {
        document.getElementById('firstName').innerText = "<?php echo $firstName; ?>";
        document.getElementById('lastName').innerText = "<?php echo $lastName; ?>";
        document.getElementById('mobileNumber').innerText = "<?php echo $mobileNumber; ?>";
        document.getElementById('address').innerText = "<?php echo $address; ?>";
    };
</script>
<?php
require('../core/db.php');

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT mc.F_Name AS firstName, mc.L_Name AS lastName, mc.Phone_Number AS mobileNumber
        FROM accounts a
        JOIN mechanic_credentials mc ON a.Acc_ID = mc.Acc_ID
        WHERE a.Username = ?";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $firstName = $row['firstName'];
        $lastName = $row['lastName'];
        $mobileNumber = $row['mobileNumber'];
    } else {
        echo "No user found!";
        exit();
    }
    $stmt->close();
    $conn->close();
}
?>

<!-- Pass data to js to display in profile_form.php -->
<script type="text/javascript">
    document.getElementById('firstName').innerText = "<?php echo $firstName; ?>";
    document.getElementById('lastName').innerText = "<?php echo $lastName; ?>";
    document.getElementById('mobileNumber').innerText = "<?php echo $mobileNumber; ?>";
</script>

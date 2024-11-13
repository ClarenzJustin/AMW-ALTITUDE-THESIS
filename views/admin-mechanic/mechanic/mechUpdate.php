<?php
session_start();
include('../vendor/inc/config.php');
include('../vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

if (isset($_POST['update'])) {
    // Initializing variables
    $uname = $_POST['username'] ?? null;
    $fname = $_POST['fname'] ?? null;
    $lname = $_POST['lname'] ?? null;
    $phone = $_POST['mobile'] ?? null;
    $addr = $_POST['address'] ?? null;
    $hashed_pwd = $_POST['password'] ?? null;
    $is_valid = true;  // Flag to track validation success
    $err = "";         // Initialize error variable

    // Retrieve the Acc_ID and password hash from the accounts table using the Mech_ID
    $acc_id_query = "SELECT Acc_ID, Password FROM accounts WHERE Acc_ID = ?";
    $stmt_acc_id = $mysqli->prepare($acc_id_query);
    if (!$stmt_acc_id) {
        $err = "Error preparing account query: " . $mysqli->error;
    } else {
        $stmt_acc_id->bind_param('i', $aid);
        $stmt_acc_id->execute();
        $stmt_acc_id->bind_result($acc_id, $Password);
        $stmt_acc_id->fetch();
        $stmt_acc_id->close();
    }

    // If account exists, validate inputs
    if ($acc_id) {
        // Validate the old password
        if (!empty($_POST['oldPass'])) {
            $oldPass = $_POST['oldPass'];
            if (!password_verify($oldPass, $Password)) {
                $err = "Old password is incorrect.";
                $is_valid = false;
            }
        } else {
            $err = "Please enter your old password.";
            $is_valid = false;
        }

        // Validate new password
        if (!empty($_POST['newPass'])) {
            $newPass = $_POST['newPass'];
            if (strlen($newPass) < 8 || strlen($newPass) > 16) {
                $err = "Invalid password. Password must be between 8 and 16 characters.";
                $is_valid = false;
            } else {
                $hashed_pwd = password_hash($newPass, PASSWORD_BCRYPT);  // Hash the new password
            }
        }

        // Validate phone number uniqueness
        if ($is_valid) {
            // Validate that phone number starts with 9 and contains exactly 10 digits
            if (!preg_match('/^9\d{9}$/', $phone)) {
                $err = "Phone number must start with 9 and contain 10 digits.";
                $is_valid = false;
            }

            // Check if phone number exists in the database (Mechanic or CarOwner)
            if ($is_valid) {
                $phone_check_query_mechanic = "SELECT Mech_ID FROM mechanic_credentials WHERE Phone_Number = ? AND Mech_ID != ?";
                $stmt_phone_mechanic = $mysqli->prepare($phone_check_query_mechanic);
                $stmt_phone_mechanic->bind_param('si', $phone, $aid);
                $stmt_phone_mechanic->execute();
                $stmt_phone_mechanic->store_result();

                if ($stmt_phone_mechanic->num_rows > 0) {
                    $err = "Phone number already exists";
                    $is_valid = false;
                }

                $stmt_phone_mechanic->close();
            }
        }

        // Check if username is unique
        if ($is_valid && $uname) {
            $uname_check_query = "SELECT Acc_ID FROM accounts WHERE Username = ? AND Acc_ID != ?";
            $stmt_uname = $mysqli->prepare($uname_check_query);
            $stmt_uname->bind_param('si', $uname, $acc_id);
            $stmt_uname->execute();
            $stmt_uname->store_result();

            if ($stmt_uname->num_rows > 0) {
                $err = "Username already taken";
                $is_valid = false;
            }
            $stmt_uname->close();
        }

        // Proceed with updates if no errors
        if ($is_valid) {
            // Clear any previous error messages
            $err = ''; // Ensure there's no residual error message

            // Prepare and execute the update queries
            // Update the accounts table for Username and Password (if changed)
            if (!empty($uname) || !empty($hashed_pwd)) {
                $update_acc_query = "UPDATE accounts SET ";
                $update_acc_params = [];
                $update_acc_types = '';

                if (!empty($uname)) {
                    $update_acc_query .= "Username = ? ";
                    $update_acc_params[] = $uname;
                    $update_acc_types .= 's';
                }
                if (!empty($hashed_pwd)) {
                    if (!empty($uname)) {
                        $update_acc_query .= ", ";
                    }
                    $update_acc_query .= "Password = ? ";
                    $update_acc_params[] = $hashed_pwd;
                    $update_acc_types .= 's';
                }
                $update_acc_query .= "WHERE Acc_ID = ?";
                $update_acc_params[] = $acc_id;
                $update_acc_types .= 'i';

                $stmt_update_acc = $mysqli->prepare($update_acc_query);
                if ($stmt_update_acc) {
                    $stmt_update_acc->bind_param($update_acc_types, ...$update_acc_params);
                    $stmt_update_acc->execute();
                    $stmt_update_acc->close();
                } else {
                    $err = "Error preparing update query for accounts: " . $mysqli->error;
                }
            }

            // Update mechanic_credentials table (fields like F_Name, L_Name, Phone, Address)
            if (empty($err)) {
                $update_mech_query = "UPDATE mechanic_credentials SET ";
                $update_mech_params = [];
                $update_mech_types = '';

                if (!empty($fname)) {
                    $update_mech_query .= "F_Name = ? ";
                    $update_mech_params[] = $fname;
                    $update_mech_types .= 's';
                }
                if (!empty($lname)) {
                    if (!empty($fname)) {
                        $update_mech_query .= ", ";
                    }
                    $update_mech_query .= "L_Name = ? ";
                    $update_mech_params[] = $lname;
                    $update_mech_types .= 's';
                }
                if (!empty($phone)) {
                    if (!empty($fname) || !empty($lname)) {
                        $update_mech_query .= ", ";
                    }
                    $update_mech_query .= "Phone_Number = ? ";
                    $update_mech_params[] = $phone;
                    $update_mech_types .= 's';
                }
                if (!empty($addr)) {
                    if (!empty($fname) || !empty($lname) || !empty($phone)) {
                        $update_mech_query .= ", ";
                    }
                    $update_mech_query .= "Address = ? ";
                    $update_mech_params[] = $addr;
                    $update_mech_types .= 's';
                }

                $update_mech_query .= "WHERE Acc_ID = ?";
                $update_mech_params[] = $acc_id;
                $update_mech_types .= 'i';

                $stmt_update_mech = $mysqli->prepare($update_mech_query);
                if ($stmt_update_mech) {
                    $stmt_update_mech->bind_param($update_mech_types, ...$update_mech_params);
                    $stmt_update_mech->execute();
                    $stmt_update_mech->close();
                } else {
                    $err = "Error preparing update query for mechanic credentials: " . $mysqli->error;
                }
            }

            // If no errors, set success message
            if (empty($err)) {
                $succ = "Account Updated";
            }
        }
    } else {
        $err = "Mechanic Account not found";
    }
}
?>
<?php if (isset($succ)) { ?>
    <script>
        setTimeout(function () {
            swal("Success!", "<?php echo $succ; ?>", "success");
        }, 100);
    </script>
<?php } ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
    <title>Mechanic Update Profile</title>
</head>
<body>

<div class="greeting2">
    <h2>Update Profile</h2>
</div>

<?php
$query = "SELECT m.F_Name, m.L_Name, m.Phone_Number, m.Address, m.Specialty, a.Username, a.Password
FROM mechanic_credentials m
JOIN accounts a ON m.Acc_ID = a.Acc_ID
WHERE a.Acc_ID = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $aid);
$stmt->execute();
$stmt->bind_result($fname, $lname, $phone, $address, $specialty, $username, $password);
$stmt->fetch();
$stmt->close();
?>

<div class="mech-update">
    <form id="mech-form" method="POST">
        <div class="update-field">
            <span class="label">Username</span>
            <input type="text" value="<?php echo htmlspecialchars($username);?>" id="username" name="username">
        </div>

        <div class="update-field">
            <span class="label">First Name</span>
            <input type="text" value="<?php echo htmlspecialchars($fname);?>" id="fname" name="fname">
        </div>

        <div class="update-field">
            <span class="label">Last Name</span>
            <input type="text" value="<?php echo htmlspecialchars($lname);?>" id="lname" name="lname">
        </div>

        <div class="update-field contact-field">
            <span class="label">Mobile Number</span>
            <div class="phone-input">
                <span class="country-code">+63</span>
                <input type="tel" class="form-control" value="<?php echo $phone; ?>" id="mobile" name="mobile" pattern="[0-9]{10}" maxlength="10">
            </div>
        </div>

        <div class="update-field">
            <span class="label">Address</span>
            <input type="text" value="<?php echo htmlspecialchars($address);?>" id="address" name="address">
        </div>

        <div class="update-field">
            <span class="label">New Password</span>
            <input type="password" id="newPass" placeholder="Enter new password (Optional)" name="newPass">
        </div>

        <div class="update-field">
            <span class="label">Old Password</span>
            <input type="password" id="oldPass" placeholder="Enter old password" name="oldPass">
        </div>

        <div class="update-button-cont">
            <button type="submit" name="update" class="mech-btn2">Update</button>
            <button class="mech-btn2" type="button" onclick="location.href='mechProfile.php'">Back</button>
        </div>
    </form>
</div>

<div class="mech-footer">
    <button class="mech-footer-button" onclick="location.href='index.php'">
        <img src="mechanic.png" alt="Tasks">
        <span>Tasks</span>
    </button>
    <button class="mech-footer-button" onclick="location.href='vehicleHistory.php'">
        <img src="history.png" alt="Vehicle History">
        <span>History</span>
    </button>
    <button class="mech-footer-button" onclick="location.href='appointmentLogs.php'">
        <img src="appointment.png" alt="Appointments">
        <span>Appointment</span>
    </button>
    <button class="mech-footer-button" onclick="location.href='mechProfile.php'">
        <img src="profile.png" alt="Profile">
        <span>Profile</span>
    </button>
</div>

</body>
</html>

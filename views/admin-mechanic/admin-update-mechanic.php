<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Update mechanic
if (isset($_POST['update_mech'])) {
    $m_id = $_GET['u_id'];
    $m_fname = $_POST['m_fname'];
    $m_lname = $_POST['m_lname'];
    $m_phone = $_POST['m_contact'];
    $m_addr = $_POST['m_address'];
    $m_uname = $_POST['m_uname'];
    $m_specialty = $_POST['m_specialty'];
    $new_password = $_POST['m_pwd'];
    $admin_password = $_POST['a_pwd'];
    $error = false;

    // Remove leading/trailing spaces and extra spaces between
    $m_fname = trim(preg_replace('/\s+/', ' ', $m_fname));
    $m_lname = trim(preg_replace('/\s+/', ' ', $m_lname));
    $m_addr = trim(preg_replace('/\s+/', ' ', $m_addr));
    $m_specialty = trim(preg_replace('/\s+/', ' ', $m_specialty));
    $m_uname = trim(preg_replace('/\s+/', ' ', $m_uname));

    // Validate first/last name, specialty, and address (only letters, period, hyphen, and spaces allowed)
    if (!preg_match("/^[a-zA-Z]+(?:[ .-][a-zA-Z]+)*$/", $m_fname)) {
        $err = "First name contains invalid characters.";
        $error = true;
    }

    if (!$error && !preg_match("/^[a-zA-Z]+(?:[ .-][a-zA-Z]+)*$/", $m_lname)) {
        $err = "Last name contains invalid characters.";
        $error = true;
    }

    if (!$error && !preg_match("/^[a-zA-Z0-9\s.,#\/-]+$/", $m_addr)) {
        $err = "Address contains invalid characters";
        $error = true;
    }

    if (!$error && !preg_match("/^[a-zA-Z.-]+(?: [a-zA-Z.-]+)*$/", $m_specialty)) {
        $err = "Specialty contains invalid characters.";
        $error = true;
    }

    // Get the Acc_ID from Mech_ID
    $get_acc_id_query = "SELECT Acc_ID, Pfp FROM mechanic_credentials WHERE Mech_ID = ?";
    $stmt_acc_id = $mysqli->prepare($get_acc_id_query);
    $stmt_acc_id->bind_param('i', $m_id);
    $stmt_acc_id->execute();
    $stmt_acc_id->store_result();
    $stmt_acc_id->bind_result($acc_id, $current_img);
    $stmt_acc_id->fetch();

    // Check if username is unique (excluding the current account)
    $check_username_query = "SELECT * FROM accounts WHERE Username = ? AND Acc_ID != ?";
    $stmt_username = $mysqli->prepare($check_username_query);
    $stmt_username->bind_param('si', $m_uname, $acc_id);
    $stmt_username->execute();
    $result = $stmt_username->get_result();
    if ($result->num_rows > 0) {
        $err = 'Username already taken';
    }

    // Check if phone number is unique for mechanic
    $phone_check_query_mechanic = "SELECT Mech_ID FROM mechanic_credentials WHERE Phone_Number = ? AND Mech_ID != ?";
    $stmt_phone_mechanic = $mysqli->prepare($phone_check_query_mechanic);
    $stmt_phone_mechanic->bind_param('si', $m_phone, $m_id);
    $stmt_phone_mechanic->execute();
    $stmt_phone_mechanic->store_result();
    if ($stmt_phone_mechanic->num_rows > 0) {
        $err = 'Phone Number already exists';
    }

    // Check if phone number is unique for car owner
    $phone_check_query_owner = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Phone_Number = ?";
    $stmt_phone_owner = $mysqli->prepare($phone_check_query_owner);
    $stmt_phone_owner->bind_param('s', $m_phone);
    $stmt_phone_owner->execute();
    $stmt_phone_owner->store_result();
    if ($stmt_phone_owner->num_rows > 0) {
        $err = 'Phone Number already exists';
    }

    // Check password length (only if a new password is provided)
    if (!empty($new_password)) {
        if (strlen($new_password) < 8 || strlen($new_password) > 16) {
            $err = 'Invalid Password! Password must be between 8-16 characters.';
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        }
    }

    // Verify Admin password before updating the mechanic details
    if (empty($admin_password)) {
        $err = "Admin password is required";
    } else {
        $get_admin_password_query = "SELECT Password FROM accounts WHERE Acc_ID = ?";
        $stmt_admin_password = $mysqli->prepare($get_admin_password_query);
        $stmt_admin_password->bind_param('i', $aid);
        $stmt_admin_password->execute();
        $stmt_admin_password->store_result();
        $stmt_admin_password->bind_result($stored_admin_password);
        $stmt_admin_password->fetch();
        if (!password_verify($admin_password, $stored_admin_password)) {
            $err = 'Incorrect admin password!';
        }
    }

    // Update database if no errors
    if (!isset($err)) {
        if (isset($hashed_password)) {
            // Update account with new password
            $update_account_query = "UPDATE accounts SET Username = ?, Password = ? WHERE Acc_ID = ?";
            $stmt = $mysqli->prepare($update_account_query);
            $stmt->bind_param('ssi', $m_uname, $hashed_password, $acc_id);
        } else {
            // Update account without changing the password
            $update_account_query = "UPDATE accounts SET Username = ? WHERE Acc_ID = ?";
            $stmt = $mysqli->prepare($update_account_query);
            $stmt->bind_param('si', $m_uname, $acc_id);
        }
        $stmt->execute();

        // Check if a new image is uploaded
        if (isset($_FILES['u_photo']) && $_FILES['u_photo']['error'] == 0) {
            $imgFile = $_FILES['u_photo']['tmp_name'];
            $imgContent = file_get_contents($imgFile);

            // Update mechanic profile picture if new image is uploaded
            $update_mechanic_query = "UPDATE mechanic_credentials SET F_Name = ?, L_Name = ?, Phone_Number = ?, Address = ?, Specialty = ?, Pfp = ? WHERE Mech_ID = ?";
            $stmt = $mysqli->prepare($update_mechanic_query);
            $stmt->bind_param('ssssssi', $m_fname, $m_lname, $m_phone, $m_addr, $m_specialty, $imgContent, $m_id);
        } else {
            // Retain the old profile picture if no new image is uploaded
            $update_mechanic_query = "UPDATE mechanic_credentials SET F_Name = ?, L_Name = ?, Phone_Number = ?, Address = ?, Specialty = ? WHERE Mech_ID = ?";
            $stmt = $mysqli->prepare($update_mechanic_query);
            $stmt->bind_param('sssssi', $m_fname, $m_lname, $m_phone, $m_addr, $m_specialty, $m_id);
        }

        $stmt->execute();
        $succ = 'Mechanic information updated successfully!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php'); ?>

<body id="page-top">
<!-- Start Navigation Bar -->
<?php include("vendor/inc/nav.php"); ?>
<!-- End Navigation Bar -->

<div id="wrapper">
    <!-- Sidebar -->
    <?php include("vendor/inc/sidebar.php"); ?>
    <!-- End Sidebar -->

    <div id="content-wrapper">
        <div class="container-fluid">
            <?php if (isset($succ)) { ?>
                <script>
                    setTimeout(function () {
                        swal("Success!", "<?php echo $succ; ?>", "success");
                    }, 100);
                </script>
            <?php } ?>

            <?php if (isset($err)) { ?>
                <script>
                    setTimeout(function () {
                        swal("Failed!", "<?php echo $err; ?>", "error");
                    }, 100);
                </script>
            <?php } ?>

            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Mechanic</a>
                </li>
                <li class="breadcrumb-item active">Update Mechanic</li>
            </ol>
            <hr>
            <div class="card">
                <div class="card-header">Update Mechanic</div>
                <div class="card-body">
                    <!-- Update Mechanic Form -->
                    <?php
                    $aid = $_GET['u_id'];
                    $ret = "SELECT * FROM accounts a JOIN mechanic_credentials mc ON a.Acc_ID = mc.Acc_ID WHERE mc.Mech_ID = ?;";
                    $stmt = $mysqli->prepare($ret);
                    $stmt->bind_param('i', $aid);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    while ($row = $res->fetch_object()) {
                    ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="m_fname">First Name</label>
                            <input type="text" value="<?php echo $row->F_Name; ?>" required class="form-control" id="m_fname" name="m_fname">
                        </div>
                        <div class="form-group">
                            <label for="m_lname">Last Name</label>
                            <input type="text" class="form-control" value="<?php echo $row->L_Name; ?>" id="m_lname" name="m_lname">
                        </div>
                        <div class="form-group">
                            <label for="m_contact">Contact</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">+63</span>
                                </div>
                                <input type="text" class="form-control" value="<?php echo $row->Phone_Number; ?>" id="m_contact" name="m_contact" pattern="[0-9]{10}" maxlength="10">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="m_addr">Address</label>
                            <input type="text" class="form-control" value="<?php echo $row->Address; ?>" id="m_addr" name="m_address">
                        </div>

                        <div class="form-group">
                            <label for="m_specialty">Specialty</label>
                            <input type="text" class="form-control" value="<?php echo $row->Specialty; ?>" id="m_specialty" name="m_specialty">
                        </div>

                        <div class="form-group">
                           <label for="m_username">Username</label>
                           <input type="text" class="form-control" value="<?php echo $row->Username; ?>" id="m_username" name="m_uname">
                        </div>

                        <div class="form-group">
                            <label for="m_pwd">Password</label>
                            <input type="password" class="form-control" placeholder="Enter new password if changing" name="m_pwd" id="m_pwd">
                        </div>

                        <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input" id="showPassword">
                            <label class="form-check-label" for="showPassword">Show Password</label>
                        </div>

                        <div class="form-group">
                            <label for="u_photo">Profile Picture</label>
                            <input type="file" class="form-control" name="u_photo">
                        </div>

                        <div class="form-group">
                            <label for="a_pwd">Admin Password</label>
                            <input type="password" class="form-control" placeholder="Enter admin password to update" name="a_pwd" id="a_pwd">
                        </div>

                        <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input" id="ashowPassword">
                            <label class="form-check-label" for="ashowPassword">Show Password</label>
                        </div>

                        <button type="submit" name="update_mech" class="btn btn-success">Update Mechanic</button>
                    </form>
                    <?php } ?>
                    <!-- End Form -->
                </div>
            </div>
            <hr>
            <!-- Sticky Footer -->
            <?php include("vendor/inc/footer.php"); ?>
        </div>
        <!-- /.content-wrapper -->
    </div>
    <!-- /#wrapper -->

   <!-- Scroll to Top Button-->
     <a class="scroll-to-top rounded" href="#page-top">
       <i class="fas fa-angle-up"></i>
     </a>

     <!-- Logout Modal-->
     <?php include('vendor/inc/logoutModal.php');?>

     <!-- JavaScript-->
     <script src="vendor/jquery/jquery.min.js"></script>
     <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
     <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
     <script src="vendor/chart.js/Chart.min.js"></script>
     <script src="vendor/datatables/jquery.dataTables.js"></script>
     <script src="vendor/datatables/dataTables.bootstrap4.js"></script>
     <script src="vendor/js/sb-admin.min.js"></script>
     <script src="vendor/js/demo/datatables-demo.js"></script>
     <script src="vendor/js/demo/chart-area-demo.js"></script>
     <script src="vendor/js/swal.js"></script>
     <script src="vendor/js/mech-admin.js"></script>

</body>
</html>
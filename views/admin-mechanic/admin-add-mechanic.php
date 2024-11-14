<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

$err = '';
$succ = '';

// Add Mechanic
if (isset($_POST['add_mechanic'])) {
    $m_fname = $_POST['m_fname'];
    $m_lname = $_POST['m_lname'];
    $m_phone = $_POST['m_phone'];
    $m_addr = $_POST['m_addr'];
    $m_specialty = $_POST['m_specialty'];
    $m_uname = $_POST['m_uname'];
    $m_pwd = $_POST['m_pwd'];
    $m_category = 'Mechanic';
    $m_accstatus = 'Offline';
    $mechstatus = 'Off Duty';
    $admin_password = $_POST['a_pwd'];
    $error = false;

    // Remove leading/trailing spaces and extra spaces between
    $m_fname = trim(preg_replace('/\s+/', ' ', $m_fname));
    $m_lname = trim(preg_replace('/\s+/', ' ', $m_lname));
    $m_addr = trim(preg_replace('/\s+/', ' ', $m_addr));
    $m_specialty = trim(preg_replace('/\s+/', ' ', $m_specialty));
    $m_uname = trim(preg_replace('/\s+/', ' ', $m_uname));

    // Validate first/last name, specialty, and address (only letters, period, hyphen, and spaces allowed)
    if (!preg_match("/^[a-zA-Z]+(?:[ .-][a-zAZ]+)*$/", $m_fname)) {
        $err = "First name contains invalid characters";
        $error = true;
    }
    if (!$error && !preg_match("/^[a-zA-Z]+(?:[ .-][a-zA-Z]+)*$/", $m_lname)) {
        $err = "Last name contains invalid characters";
        $error = true;
    }
    if (!$error && !preg_match("/^[a-zA-Z0-9\s.,#\/-]+$/", $m_addr)) {
        $err = "Address contains invalid characters";
        $error = true;
    }
    if (!$error && !preg_match("/^[a-zA-Z.-]+(?: [a-zA-Z.-]+)*$/", $m_specialty)) {
        $err = "Specialty contains invalid characters";
        $error = true;
    }

    // Check username if unique
    if (!$error) {
        $stmt = $mysqli->prepare("SELECT Username FROM accounts WHERE Username=?");
        $stmt->bind_param('s', $m_uname);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $err = "Username already taken";
            $error = true;
        }
        $stmt->close();
    }

    // Check phone number/contact if unique
    if (!$error) {
        $stmt = $mysqli->prepare("SELECT Phone_Number FROM car_owner_credentials WHERE Phone_Number=? UNION SELECT Phone_Number FROM mechanic_credentials WHERE Phone_Number=?");
        $stmt->bind_param('ss', $m_phone, $m_phone);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $err = "Phone Number already exists";
            $error = true;
        }
        $stmt->close();
    }

    // Check password length
    if (!$error) {
        if (strlen($m_pwd) < 8 || strlen($m_pwd) > 16) {
            $err = "Invalid Password! Must be 8-16 characters long";
            $error = true;
        }
    }

    // Verify Admin password BEFORE inserting into the database
    if (!$error) {
        if (empty($admin_password)) {
            $err = "Admin password is required";
            $error = true;
        } else {
            $get_admin_password_query = "SELECT Password FROM accounts WHERE Acc_ID = ?";
            $stmt_admin_password = $mysqli->prepare($get_admin_password_query);
            $stmt_admin_password->bind_param('i', $aid);
            $stmt_admin_password->execute();
            $stmt_admin_password->store_result();
            $stmt_admin_password->bind_result($stored_admin_password);
            $stmt_admin_password->fetch();
            if (!password_verify($admin_password, $stored_admin_password)) {
                $err = 'Incorrect admin password';
                $error = true;
            }
            $stmt_admin_password->close();
        }
    }

    // Process file upload
    if (!$error) {
        $imgContent = null;
        if (isset($_FILES['pfp']) && $_FILES['pfp']['error'] == 0) {
            $imgFile = $_FILES['pfp']['tmp_name'];
            $imgContent = file_get_contents($imgFile);
        } else {
            // Use a default image if none is uploaded
            $imgContent = file_get_contents('database/default-profile.png');
        }

        // Hash password only if no errors
        $m_pwd = password_hash($m_pwd, PASSWORD_DEFAULT);

        // Insert into accounts table
        $stmt = $mysqli->prepare("INSERT INTO accounts (Username, Password, Status, Acc_Type) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $m_uname, $m_pwd, $m_accstatus, $m_category);
        if ($stmt->execute()) {
            $acc_id = $stmt->insert_id;
            $stmt->close();

            // Insert into mechanic credentials table with profile picture
            $stmt = $mysqli->prepare("INSERT INTO mechanic_credentials (Acc_ID, F_Name, L_Name, Phone_Number, Status, Address, Specialty, Pfp) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('isssssss', $acc_id, $m_fname, $m_lname, $m_phone, $mechstatus, $m_addr, $m_specialty, $imgContent);

            if ($stmt->execute()) {
                $succ = "Mechanic added successfully";
                $m_fname = $m_lname = $m_phone = $m_addr = $m_specialty = $m_uname = $m_pwd = '';
            } else {
                $err = "Failed to insert into mechanic credentials: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $err = "Failed to insert into accounts: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php'); ?>

<body id="page-top">
    <?php include("vendor/inc/nav.php"); ?>
    <div id="wrapper">
        <?php include("vendor/inc/sidebar.php"); ?>
        <div id="content-wrapper">
            <div class="container-fluid">
                <?php if ($succ) { ?>
                    <script>
                        setTimeout(function () {
                            swal("Success!", "<?php echo $succ; ?>", "success");
                        }, 100);
                    </script>
                <?php } ?>

                <?php if ($err) { ?>
                    <script>
                        setTimeout(function () {
                            swal("Failed!", "<?php echo $err; ?>", "error");
                        }, 100);
                    </script>
                <?php } ?>

                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Mechanics</a></li>
                    <li class="breadcrumb-item active">Add Mechanic</li>
                </ol>
                <hr>
                <div class="card">
                    <div class="card-header">Add Mechanic</div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="m_fname">First Name</label>
                                <input type="text" required class="form-control" id="m_fname" name="m_fname"
                                       value="<?php echo htmlspecialchars($m_fname ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="m_lname">Last Name</label>
                                <input type="text" class="form-control" id="m_lname" name="m_lname"
                                             value="<?php echo htmlspecialchars($m_lname ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="m_phone">Contact</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">+63</span>
                                    </div>
                                    <input type="text" class="form-control" id="m_phone" name="m_phone"
                                           value="<?php echo htmlspecialchars($m_phone ?? ''); ?>"
                                           pattern="[0-9]{10}"
                                           maxlength="10"
                                           required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="m_addr">Address</label>
                                <input type="text" class="form-control" id="m_addr" name="m_addr"
                                       value="<?php echo htmlspecialchars($m_addr ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="m_specialty">Specialty</label>
                                <input type="text" class="form-control" id="m_specialty" name="m_specialty"
                                       value="<?php echo htmlspecialchars($m_specialty ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="m_uname">Username</label>
                                <input type="text" class="form-control" id="m_uname" name="m_uname"
                                       value="<?php echo htmlspecialchars($m_uname ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="m_pwd">Password</label>
                                <input type="password" class="form-control" name="m_pwd" id="m_pwd"
                                       value="<?php echo htmlspecialchars($m_pwd ?? ''); ?>" required>
                            </div>
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="showPassword">
                                <label class="form-check-label" for="showPassword">Show Password</label>
                            </div>
                            <div class="form-group">
                                <label for="pfp">Profile Picture</label>
                                <input type="file" class="form-control" name="pfp">
                            </div>
                            <div class="form-group">
                                <label for="a_pwd">Admin Password</label>
                                <input type="password" class="form-control" placeholder="Enter admin password to create mechanic account" name="a_pwd" id="a_pwd">
                            </div>
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="ashowPassword">
                                <label class="form-check-label" for="ashowPassword">Show Password</label>
                            </div>
                            <button type="submit" name="add_mechanic" class="btn btn-primary">Add Mechanic</button>
                        </form>
                         <!-- End Form-->
                    </div>
                </div>
            <hr>
            <!-- Footer -->
            <?php include("vendor/inc/footer.php");?>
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
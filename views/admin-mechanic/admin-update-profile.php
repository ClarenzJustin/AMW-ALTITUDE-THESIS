<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();

// Retrieve the admin's account ID from the session
$aid = $_SESSION['a_id'];

// Fetch the current username from the database
$query = "SELECT Username FROM accounts WHERE Acc_ID = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param('i', $aid);
$stmt->execute();
$stmt->bind_result($current_username);
$stmt->fetch();
$stmt->close();

// Update profile
if (isset($_POST['update_profile'])) {
    $new_username = $_POST['username'];
    $new_password = $_POST['new_password'];
    $old_password = $_POST['old_password'];
    $error = false;

    // Trim spaces and remove extra spaces between words
    $new_username = trim(preg_replace('/\s+/', ' ', $new_username));

    // Check if username is valid (any character allowed, as per your preference)
    if (empty($new_username)) {
        $err = "Username is required.";
        $error = true;
    }

    // Check if the new username is unique
    if (!$error) {
        $query = "SELECT Acc_ID FROM accounts WHERE Username = ? AND Acc_ID != ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('si', $new_username, $aid);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $err = "Username already taken. Please choose another one.";
            $error = true;
        }
        $stmt->close();
    }

    // Check password length (only if a new password is provided)
    if (!$error && !empty($new_password)) {
        if (strlen($new_password) < 8 || strlen($new_password) > 16) {
            $err = 'Password must be between 8-16 characters.';
            $error = true;
        } else {
            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
        }
    }

    // Verify old password before proceeding with the update
    if (!$error && empty($old_password)) {
        $err = "Old password is required.";
        $error = true;
    } else if (!$error) {
        $query = "SELECT Password FROM accounts WHERE Acc_ID = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('i', $aid);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($stored_password);
        $stmt->fetch();
        if (!password_verify($old_password, $stored_password)) {
            $err = 'Incorrect old password!';
            $error = true;
        }
        $stmt->close();
    }

    // Update database if no errors
    if (!$error) {
        if (isset($hashed_new_password)) {
            // Update username and password
            $update_query = "UPDATE accounts SET Username = ?, Password = ? WHERE Acc_ID = ?";
            $stmt = $mysqli->prepare($update_query);
            $stmt->bind_param('ssi', $new_username, $hashed_new_password, $aid);
        } else {
            // Update only username
            $update_query = "UPDATE accounts SET Username = ? WHERE Acc_ID = ?";
            $stmt = $mysqli->prepare($update_query);
            $stmt->bind_param('si', $new_username, $aid);
        }
        $stmt->execute();
        $succ = 'Profile updated successfully!';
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
                        <a href="#">Admin</a>
                    </li>
                    <li class="breadcrumb-item active">Update Profile</li>
                </ol>
                <hr>
                <div class="card">
                    <div class="card-header">Update Profile</div>
                    <div class="card-body">
                        <!-- Update Profile Form -->
                        <form method="POST">
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" value="<?php echo htmlspecialchars($current_username); ?>" required class="form-control" id="username" name="username">
                            </div>

                            <div class="form-group">
                                <label for="new_password">New Password</label>
                                <input type="password" class="form-control" placeholder="Enter new password if changing" name="new_password" id="new_password">
                            </div>

                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="showPassword">
                                <label class="form-check-label" for="showPassword">Show Password</label>
                            </div>

                            <div class="form-group">
                                <label for="old_password">Old Password</label>
                                <input type="password" class="form-control" placeholder="Enter old password to confirm" name="old_password" id="old_password" required>
                            </div>

                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="oldShowPwd">
                                <label class="form-check-label" for="oldShowPwd">Show Password</label>
                            </div>

                            <button type="submit" name="update_profile" class="btn btn-success">Update Profile</button>
                        </form>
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
         <script src="vendor/js/sb-admin.min.js"></script>
         <script src="vendor/js/swal.js"></script>
         <script>
             // Show/Hide Passwords
             document.getElementById('showPassword').addEventListener('click', function() {
                 const newPassword = document.getElementById('new_password');
                 newPassword.type = newPassword.type === 'password' ? 'text' : 'password';
             });

            // Show/Hide Passwords
             document.getElementById('oldShowPwd').addEventListener('click', function() {
                 const newPassword = document.getElementById('old_password');
                 newPassword.type = newPassword.type === 'password' ? 'text' : 'password';
             });
         </script>
    </body>
</html>
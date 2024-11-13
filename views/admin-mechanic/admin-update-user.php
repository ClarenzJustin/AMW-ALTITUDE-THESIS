<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid = $_SESSION['a_id'];

  // Update user account
  if (isset($_POST['update_user'])) {
      $u_id = $_GET['u_id'];
      $u_fname = $_POST['u_fname'];
      $u_lname = $_POST['u_lname'];
      $u_phone = $_POST['u_phone'];
      $u_addr = $_POST['u_addr'];
      $u_uname = $_POST['u_uname'];
      $u_pwd = $_POST['u_pwd'];
      $admin_password = $_POST['a_pwd'];
      $error = false;

      $u_fname = trim(preg_replace('/\s+/', ' ', $u_fname));
      $u_lname = trim(preg_replace('/\s+/', ' ', $u_lname));
      $u_addr = trim(preg_replace('/\s+/', ' ', $u_addr));
      $u_uname = trim(preg_replace('/\s+/', ' ', $u_uname));

      // Validate first/last name and address
      if (!preg_match("/^[a-zA-Z]+(?:[ .-][a-zA-Z]+)*$/", $u_fname)) {
          $err = "First name contains invalid characters.";
          $error = true;
      }

      if (!$error && !preg_match("/^[a-zA-Z]+(?:[ .-][a-zA-Z]+)*$/", $u_lname)) {
          $err = "Last name contains invalid characters.";
          $error = true;
      }

      if (!$error && !preg_match("/^[a-zA-Z0-9\s.,#\/-]+$/", $u_addr)) {
          $err = "Address contains invalid characters.";
          $error = true;
      }

      // Retrieve the Acc_ID using the VehicleOwner_ID
      $acc_id_query = "SELECT Acc_ID FROM car_owner_credentials WHERE CarOwner_ID = ?";
      $stmt_acc_id = $mysqli->prepare($acc_id_query);
      $stmt_acc_id->bind_param('i', $u_id);
      $stmt_acc_id->execute();
      $stmt_acc_id->bind_result($acc_id);
      $stmt_acc_id->fetch();
      $stmt_acc_id->close();

      if (!$acc_id) {
          $err = "User Account not found";
          $error = true;
      }

      // Check if username is unique (excluding the current account)
      if (!$error) {
          $check_username_query = "SELECT * FROM accounts WHERE Username = ? AND Acc_ID != ?";
          $stmt_username = $mysqli->prepare($check_username_query);
          $stmt_username->bind_param('si', $u_uname, $acc_id);
          $stmt_username->execute();
          $result = $stmt_username->get_result();
          if ($result->num_rows > 0) {
              $err = 'Username already taken';
              $error = true;
          }
      }

      // Check if phone number is unique for car owner
      if (!$error) {
          $phone_check_query_owner = "SELECT CarOwner_ID FROM car_owner_credentials WHERE Phone_Number = ? AND CarOwner_ID != ?";
          $stmt_phone_owner = $mysqli->prepare($phone_check_query_owner);
          $stmt_phone_owner->bind_param('si', $u_phone, $u_id);
          $stmt_phone_owner->execute();
          $stmt_phone_owner->store_result();
          if ($stmt_phone_owner->num_rows > 0) {
              $err = 'Phone Number already exists';
              $error = true;
          }
      }

      // Check if phone number is unique for mechanic
      if (!$error) {
          $phone_check_query_mechanic = "SELECT Mech_ID FROM mechanic_credentials WHERE Phone_Number = ?";
          $stmt_phone_mechanic = $mysqli->prepare($phone_check_query_mechanic);
          $stmt_phone_mechanic->bind_param('s', $u_phone);
          $stmt_phone_mechanic->execute();
          $stmt_phone_mechanic->store_result();
          if ($stmt_phone_mechanic->num_rows > 0) {
              $err = 'Phone Number already exists';
              $error = true;
          }
      }

      // Check password length (only if a new password is provided)
      if (!$error && !empty($u_pwd)) {
          if (strlen($u_pwd) < 8 || strlen($u_pwd) > 16) {
              $err = 'Invalid Password! Password must be between 8-16 characters.';
              $error = true;
          } else {
              $hashed_password = password_hash($u_pwd, PASSWORD_DEFAULT);
          }
      }

      // Verify Admin password
      if (!$error && empty($admin_password)) {
          $err = "Admin password is required";
          $error = true;
      } elseif (!$error) {
          $get_admin_password_query = "SELECT Password FROM accounts WHERE Acc_ID = ?";
          $stmt_admin_password = $mysqli->prepare($get_admin_password_query);
          $stmt_admin_password->bind_param('i', $aid);
          $stmt_admin_password->execute();
          $stmt_admin_password->store_result();
          $stmt_admin_password->bind_result($stored_admin_password);
          $stmt_admin_password->fetch();
          if (!password_verify($admin_password, $stored_admin_password)) {
              $err = 'Incorrect admin password!';
              $error = true;
          }
      }

      // Update if no errors
      if (!$error) {
          // Only update the password if a new one is provided
          if (!empty($u_pwd)) {
              $hashed_password = password_hash($u_pwd, PASSWORD_DEFAULT);
              $acc_query = "UPDATE accounts SET Username = ?, Password = ? WHERE Acc_ID = ?";
              $stmt1 = $mysqli->prepare($acc_query);
              $stmt1->bind_param('ssi', $u_uname, $hashed_password, $acc_id);
          } else {
              // If no new password is provided, just update the username (password remains the same)
              $acc_query = "UPDATE accounts SET Username = ? WHERE Acc_ID = ?";
              $stmt1 = $mysqli->prepare($acc_query);
              $stmt1->bind_param('si', $u_uname, $acc_id);
          }
          $stmt1->execute();

          // Update other user details (if no errors)
          $user_query = "UPDATE car_owner_credentials SET F_Name = ?, L_Name = ?, Phone_Number = ?, Address = ? WHERE Acc_ID = ?";
          $stmt2 = $mysqli->prepare($user_query);
          $stmt2->bind_param('ssisi', $u_fname, $u_lname, $u_phone, $u_addr, $acc_id);
          $stmt2->execute();

          if ($stmt1 && $stmt2) {
              $succ = "User Account Updated";
          } else {
              $err = "Please Try Again Later";
          }
          $stmt1->close();
          $stmt2->close();
      }
  }
?>
<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php');?>

<body id="page-top">
 <!--Start Navigation Bar-->
  <?php include("vendor/inc/nav.php");?>
  <!--Navigation Bar-->

  <div id="wrapper">

    <!-- Sidebar -->
    <?php include("vendor/inc/sidebar.php");?>
    <!--End Sidebar-->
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
            <a href="#">Users</a>
          </li>
          <li class="breadcrumb-item active">Update User</li>
        </ol>
        <hr>
        <div class="card">
        <div class="card-header">
          Update User
        </div>
        <div class="card-body">
          <!--Add User Form-->
          <?php
            $aid=$_GET['u_id'];
            $ret = "SELECT * FROM car_owner_credentials c
                    JOIN accounts a ON c.Acc_ID = a.Acc_ID
                    WHERE c.CarOwner_ID = ?";
            $stmt = $mysqli->prepare($ret);
            $stmt->bind_param('i', $aid);
            $stmt->execute();
            $res = $stmt->get_result();
            while($row=$res->fetch_object())
        {
        ?>
          <form method ="POST">
            <div class="form-group">
                <label for="fname">First Name</label>
                <input type="text" value="<?php echo $row->F_Name;?>" required class="form-control" id="u_fname" name="u_fname">
            </div>

            <div class="form-group">
                <label for="lname">Last Name</label>
                <input type="text" class="form-control" value="<?php echo $row->L_Name;?>" id="u_lname" name="u_lname">
            </div>

            <div class="form-group">
                <label for="m_contact">Contact</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">+63</span>
                        </div>
                        <input type="text" class="form-control" value="<?php echo $row->Phone_Number; ?>" id="u_phone" name="u_phone" pattern="[0-9]{10}" maxlength="10">
                    </div>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" class="form-control" value="<?php echo $row->Address;?>" id="u_addr" name="u_addr">
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" value="<?php echo $row->Username;?>" class="form-control" id="u_uname" name="u_uname">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" placeholder="Enter new password if changing" name="u_pwd" id="u_pwd">
            </div>

            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="showPassword">
                <label class="form-check-label" for="showPassword">Show Password</label>
            </div>

            <div class="form-group">
                <label for="a_pwd">Admin Password</label>
                <input type="password" class="form-control" placeholder="Enter admin password to update" name="a_pwd" id="a_pwd">
            </div>

            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="ashowPassword">
                <label class="form-check-label" for="ashowPassword">Show Password</label>
            </div>

            <button type="submit" name="update_user" class="btn btn-success">Update User</button>
          </form>
          <!-- End Form-->
        <?php }?>
        </div>
      </div>
      <hr>

      <!-- Sticky Footer -->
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
  <script src="vendor/js/user-admin.js"></script>

</body>
</html>
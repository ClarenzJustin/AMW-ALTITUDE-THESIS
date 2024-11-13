<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid = $_SESSION['a_id'];

  $err = "";  // Initialize error message

  // Delete logic
  if (isset($_GET['del'])) {
      $carOwnerID = $_GET['del'];

      // Check if the car has an appointment before deleting
      $query_check_appointment = "SELECT * FROM appointments WHERE Car_ID = (SELECT Car_ID FROM car_information WHERE CarOwner_ID = ?)";
      $stmt_check_appointment = $mysqli->prepare($query_check_appointment);
      $stmt_check_appointment->bind_param('i', $carOwnerID);
      $stmt_check_appointment->execute();
      $result = $stmt_check_appointment->get_result();

      // If the user has an appointment, show the error message using swal
      if ($result->num_rows > 0) {
          $err = "Cannot delete user, they have an active appointment.";
      } else {
          // Proceed with deletion if no appointments found
          $query_delete = "DELETE FROM car_owner_credentials WHERE CarOwner_ID = ?";
          $stmt_delete = $mysqli->prepare($query_delete);
          $stmt_delete->bind_param('i', $carOwnerID);

          if ($stmt_delete->execute()) {
              header("Location: admin-dashboard.php"); // Redirect after successful delete
              exit();
          } else {
              $err = "Error deleting user. Please try again later.";
          }
      }
  }
?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php');?>

<body id="page-top">
  <?php include("vendor/inc/nav.php");?>

  <div id="wrapper">
    <?php include("vendor/inc/sidebar.php");?>

    <div id="content-wrapper">
      <div class="container-fluid">

        <?php if (!empty($err)) { ?>
          <!-- Error Alert -->
          <script>
            setTimeout(function () {
                swal("Failed!", "<?php echo $err; ?>", "error").then(function() {
                    window.location.href = 'admin-dashboard.php'; // Redirect after closing swal
                });
            }, 100);
          </script>
        <?php } ?>

        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">User</a>
          </li>
          <li class="breadcrumb-item active">Manage Users</li>
        </ol>

        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-users"></i> Registered Users</div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <?php
                    $ret = "SELECT * FROM car_owner_credentials ORDER BY RAND() LIMIT 1000";
                    $stmt = $mysqli->prepare($ret);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    $cnt = 1;
                    while ($row = $res->fetch_object()) {
                ?>
                <tbody>
                  <tr>
                    <td><?php echo $row->F_Name; ?> <?php echo $row->L_Name; ?></td>
                    <td><?php echo '(+63) ' . substr($row->Phone_Number, 0, 3) . ' ' . substr($row->Phone_Number, 3, 3) . ' ' . substr($row->Phone_Number, 6, 4); ?></td>
                    <td><?php echo $row->Address; ?></td>
                    <td>
                      <a href="admin-update-user.php?u_id=<?php echo $row->CarOwner_ID; ?>" class="badge badge-success"><i class="fa fa-user-edit"></i> Update</a>
                      <a href="?del=<?php echo $row->CarOwner_ID; ?>" class="badge badge-danger"><i class="fa fa-trash"></i> Delete</a>
                    </td>
                  </tr>
                </tbody>
                <?php $cnt = $cnt + 1; } ?>
              </table>
            </div>
          </div>
          <div class="card-footer small text-muted"> </div>
        </div>
      </div>
    </div>
  </div>

  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

    <!-- Logout Modal-->
    <?php include('vendor/inc/logoutModal.php');?>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.js"></script>
    <script src="vendor/js/sb-admin.min.js"></script>
    <script src="vendor/js/demo/datatables-demo.js"></script>

</body>
</html>
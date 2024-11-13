<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid = $_SESSION['a_id'];

  // Process the status update
  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['appointment_id']) && isset($_POST['status'])) {
      $appointment_id = $_POST['appointment_id'];
      $status = $_POST['status'];

      $query = "UPDATE appointments SET Status = ? WHERE Appointment_ID = ?";
      $stmt = $mysqli->prepare($query);
      $stmt->bind_param('si', $status, $appointment_id);

      if ($stmt->execute()) {
          $_SESSION['msg'] = "Status updated successfully";
      } else {
          $_SESSION['msg'] = "Failed to update status";
      }
      header("Location: admin-view-bookings.php");
      exit();
  }
?>
<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php');?>

<body id="page-top">

  <?php include("vendor/inc/nav.php");?>

  <div id="wrapper">

    <!-- Sidebar -->
    <?php include('vendor/inc/sidebar.php');?>

    <div id="content-wrapper">

      <div class="container-fluid">

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Bookings</a>
          </li>
          <li class="breadcrumb-item active">Manage</li>
        </ol>

        <!-- Bookings -->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Bookings
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Vehicle Owner</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Mechanic</th>
                    <th>Service</th>
                    <th>Location</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                  $query = "SELECT a.Appointment_ID, CONCAT(co.F_Name, ' ', co.L_Name) AS Car_Owner,
                            a.Date, a.Time, CONCAT(m.F_Name, ' ', m.L_Name) AS Mechanic,
                            cs.Service_Desc AS Service, a.Status, a.Location
                            FROM appointments a
                            JOIN car_information ci ON a.Car_ID = ci.Car_ID
                            JOIN car_owner_credentials co ON ci.CarOwner_ID = co.CarOwner_ID
                            JOIN mechanic_credentials m ON a.Mech_ID = m.Mech_ID
                            JOIN car_services cs ON a.Service_ID = cs.Service_ID
                            WHERE a.status != 'Requested' AND a.status != 'Rejected' AND a.status != 'Complete';";
                  $stmt = $mysqli->prepare($query);
                  $stmt->execute();
                  $res = $stmt->get_result();
                  $cnt = 1;
                  while ($row = $res->fetch_object()) {
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars($row->Car_Owner);?></td>
                    <td><?php echo htmlspecialchars($row->Date);?></td>
                    <td><?php echo htmlspecialchars($row->Time);?></td>
                    <td><?php echo htmlspecialchars($row->Mechanic);?></td>
                    <td><?php echo htmlspecialchars($row->Service);?></td>
                    <td><?php echo htmlspecialchars($row->Location);?></td>
                    <td>
                      <!-- Button to update status -->
                      <form action="admin-view-bookings.php" method="POST" style="display: inline;">
                        <input type="hidden" name="appointment_id" value="<?php echo $row->Appointment_ID; ?>">
                        <?php if ($row->Status == 'Accepted'): ?>
                          <button type="submit" name="status" value="Pending" class="btn btn-warning">Pending</button>
                        <?php elseif ($row->Status == 'Pending'): ?>
                          <button type="submit" name="status" value="Done" class="btn btn-success">Done</button>
                        <?php elseif ($row->Status == 'Done'): ?>
                          <button type="button" class="btn btn-secondary" disabled>Done</button>
                        <?php endif; ?>
                      </form>
                    </td>
                  </tr>
                <?php
                    $cnt++;
                  }
                ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer small text-muted"></div>
        </div>
        <!-- /.container-fluid -->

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
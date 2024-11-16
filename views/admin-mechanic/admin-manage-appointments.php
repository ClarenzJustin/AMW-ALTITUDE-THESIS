<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid = $_SESSION['a_id'];

  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['appointment_id']) && isset($_POST['status']) && isset($_POST['source'])) {
      $appointment_id = $_POST['appointment_id'];
      $status = $_POST['status'];
      $source = $_POST['source'];

      if ($source == 'appointments') {
          $query = "UPDATE appointments SET Status = ? WHERE Appointment_ID = ?";
          $stmt = $mysqli->prepare($query);
          $stmt->bind_param('si', $status, $appointment_id);
      } elseif ($source == 'walk-in') {
          $query = "UPDATE `walk-in` SET Status = ? WHERE Walk_ID = ?";
          $stmt = $mysqli->prepare($query);
          $stmt->bind_param('si', $status, $appointment_id);
      }

      if ($stmt->execute()) {
          $_SESSION['msg'] = "Status updated successfully";
      } else {
          $_SESSION['msg'] = "Failed to update status";
      }
      header("Location: admin-manage-appointments.php");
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
                    <th>Set Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $query = "SELECT a.Appointment_ID AS ID,
                                    CONCAT(co.F_Name, ' ', co.L_Name) AS Vehicle_Owner,
                                    a.Date, a.Time, CONCAT(m.F_Name, ' ', m.L_Name) AS Mechanic,
                                    cs.Service_Desc AS Service, a.Status, a.Location, 'appointments' AS source
                            FROM appointments a
                            JOIN car_information ci ON a.Car_ID = ci.Car_ID
                            JOIN car_owner_credentials co ON ci.CarOwner_ID = co.CarOwner_ID
                            JOIN appointment_mechanic am ON a.Appointment_ID = am.Appointment_ID
                            JOIN mechanic_credentials m ON am.Mech_ID = m.Mech_ID
                            JOIN car_services cs ON a.Service_ID = cs.Service_ID
                            WHERE a.Status NOT IN ('Requested', 'Rejected', 'Complete', 'Cancelled')
                            UNION
                            SELECT w.Walk_ID AS ID,
                                   w.Vehicle_Owner AS Vehicle_Owner,
                                   w.Date, 'Walk-In' AS Time, CONCAT(m.F_Name, ' ', m.L_Name) AS Mechanic,
                                   cs.Service_Desc AS Service, w.Status, 'Shop' AS Location, 'walk-in' AS source
                            FROM `walk-in` w
                            JOIN mechanic_walk mw ON w.Walk_ID = mw.Walk_ID
                            JOIN mechanic_credentials m ON mw.Mech_ID = m.Mech_ID
                            JOIN car_services cs ON w.Service_ID = cs.Service_ID
                            WHERE w.Status NOT IN ('Requested', 'Rejected', 'Complete', 'Cancelled');";
                  $stmt = $mysqli->prepare($query);
                  $stmt->execute();
                  $res = $stmt->get_result();
                  $cnt = 1;

                  while ($row = $res->fetch_object()) {
                  ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row->Vehicle_Owner);?></td>
                      <td><?php echo htmlspecialchars($row->Date);?></td>
                      <td><?php echo htmlspecialchars($row->Time);?></td>
                      <td><?php echo htmlspecialchars($row->Mechanic);?></td>
                      <td><?php echo htmlspecialchars($row->Service);?></td>
                      <td><?php echo htmlspecialchars($row->Location);?></td>
                      <td>
                        <form action="admin-manage-appointments.php" method="POST" style="display: inline;">
                          <input type="hidden" name="appointment_id" value="<?php echo $row->ID; ?>">
                          <input type="hidden" name="source" value="<?php echo $row->source; ?>">
                          <?php if ($row->Status == 'Accepted'): ?>
                            <button type="submit" name="status" value="Pending" class="btn btn-warning">Pending</button>
                          <?php elseif ($row->Status == 'Pending'): ?>
                            <button type="submit" name="status" value="Done" class="btn btn-success">Done</button>
                          <?php elseif ($row->Status == 'Done'): ?>
                            <button type="button" class="btn btn-secondary" disabled>Done</button>
                          <?php endif; ?>
                        </form>
                      </td>
                      <td>
                          <a href="admin-update-appointment.php?a_id=<?php echo $row->ID; ?>&source=<?php echo $row->source; ?>" class="badge badge-success">
                              <i class="fa fa-user-edit"></i> Update
                          </a>
                          <a href="#" onclick="confirmDelete(<?php echo $row->ID; ?>, '<?php echo $row->source; ?>')" class="badge badge-danger">
                              <i class="fa fa-trash"></i> Cancel
                          </a>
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

    <!-- Cancel Confirmation Modal -->
    <div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="cancelModalLabel">Confirm Cancellation</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            Are you sure you want to cancel this appointment?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
            <form id="cancelForm" method="POST" action="admin-manage-appointments.php" style="display:inline;">
              <input type="hidden" name="appointment_id" id="appointment_id">
              <input type="hidden" name="status" value="Cancelled">
              <input type="hidden" name="source" id="source">
              <button type="submit" class="btn btn-danger">Yes, Cancel</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.js"></script>
    <script src="vendor/js/sb-admin.min.js"></script>
    <script src="vendor/js/demo/datatables-demo.js"></script>

    <script>
      function confirmDelete(appointment_id, source) {
        document.getElementById('appointment_id').value = appointment_id;
        document.getElementById('source').value = source;

        $('#cancelModal').modal('show');
      }
    </script>
</body>
</html>
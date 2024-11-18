<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid = $_SESSION['a_id'];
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
            <a href="#">Appointments</a>
          </li>
          <li class="breadcrumb-item active">Manage</li>
        </ol>

        <div class="mb-3">
            <strong>Appointment Type:</strong>
            <div class="btn-group">
                <a href="admin-manage-appointments.php" class="btn btn-primary">All Appointments</a>
                <a href="admin-online.php" class="btn btn-secondary">Online Appointments</a>
                <a href="admin-walkin.php" class="btn btn-success">Walk-In</a>
            </div>
        </div>

        <!-- Bookings -->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Appointments
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Vehicle Owner</th>
                    <th>Plate Number</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Mechanic</th>
                    <th>Service</th>
                    <th>Location</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $query = "SELECT a.Appointment_ID AS ID,
                                                      CONCAT(co.F_Name, ' ', co.L_Name) AS Vehicle_Owner,
                                                      a.Date, a.Time, CONCAT(m.F_Name, ' ', m.L_Name) AS Mechanic, ci.Plate_Num,
                                                      cs.Service_Desc AS Service, a.Status, a.Location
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
                                                     w.Date, 'Walk-In' AS Time, CONCAT(m.F_Name, ' ', m.L_Name) AS Mechanic, w.Plate_Num,
                                                     cs.Service_Desc AS Service, w.Status, 'Shop' AS Location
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
                      <td><?php echo htmlspecialchars($row->Plate_Num);?></td>
                      <td><?php echo htmlspecialchars($row->Date);?></td>
                      <td><?php echo htmlspecialchars($row->Time);?></td>
                      <td><?php echo htmlspecialchars($row->Mechanic);?></td>
                      <td><?php echo htmlspecialchars($row->Service);?></td>
                      <td><?php echo htmlspecialchars($row->Location);?></td>
                      <td>
                        <?php
                          if ($row->Status == 'Accepted') {
                            echo '<span class="badge badge-warning">Pending</span>';
                          } elseif ($row->Status == 'Pending') {
                            echo '<span class="badge badge-success">Done</span>';
                          } elseif ($row->Status == 'Done') {
                            echo '<span class="badge badge-secondary">Done</span>';
                          }
                        ?>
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
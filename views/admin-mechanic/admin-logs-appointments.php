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
            <a href="#">Appointment Logs</a>
          </li>
          <li class="breadcrumb-item active">View Appointment Logs</li>
        </ol>

        <!-- DataTables Example -->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-book"></i>
            Appointment Logs
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Plate Number</th>
                    <th>Car Info</th>
                    <th>Vehicle Owner</th>
                    <th>Service</th>
                    <th>Mechanic</th>
                    <th>Release Date</th>
                    <th>Location</th>
                  </tr>
                </thead>
                <?php
                    $query = "SELECT * FROM appointment_logs";
                    $stmt = $mysqli->prepare($query);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    $cnt = 1;
                    while ($row = $res->fetch_object()) {
                        $formattedDate = date("M d, Y", strtotime($row->Date));
                ?>
                <tbody>
                  <tr>
                    <td><?php echo htmlspecialchars($row->Plate_Num); ?></td>
                    <td><?php echo htmlspecialchars($row->Car_Info); ?></td>
                    <td><?php echo htmlspecialchars($row->Vehicle_Owner); ?></td>
                    <td><?php echo htmlspecialchars($row->Service); ?></td>
                    <td><?php echo htmlspecialchars($row->Mechanic); ?></td>
                    <td><?php echo $formattedDate; ?></td>
                    <td><?php echo htmlspecialchars($row->Location); ?></td>
                  </tr>
                </tbody>
                <?php
                    $cnt = $cnt + 1;
                    }
                ?>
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
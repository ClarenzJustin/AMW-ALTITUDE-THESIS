<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid = $_SESSION['a_id'];

  if (isset($_GET['view']) && isset($_GET['f_id'])) {
      $view = $_GET['view'];
      $f_id = $_GET['f_id'];

      $update_query = "UPDATE appointment_logs SET View = ? WHERE Log_ID = ?";
      $stmt = $mysqli->prepare($update_query);
      $stmt->bind_param("ii", $view, $f_id);
      $stmt->execute();

      header("Location: admin-feedback.php");
      exit;
  }
?>

<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php'); ?>

<body id="page-top">

  <?php include("vendor/inc/nav.php"); ?>

  <div id="wrapper">

    <!-- Sidebar -->
    <?php include('vendor/inc/sidebar.php'); ?>

    <div id="content-wrapper">

      <div class="container-fluid">

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Feedbacks</a>
          </li>
          <li class="breadcrumb-item active">Manage</li>
        </ol>

        <!--Bookings-->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa fa-comments"></i>
            Client Feedbacks
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Feedback</th>
                    <th>Vehicle Owner</th>
                    <th>Date</th>
                    <th>Mechanic</th>
                    <th>Service</th>
                    <th>Action</th>
                  </tr>
                </thead>

                <tbody>
                  <?php
                    $query = "SELECT Log_ID, Vehicle_Owner, Service, Mechanic, Date, Feedback, View
                              FROM appointment_logs WHERE Feedback != 'None'
                              ORDER BY View ASC, Date DESC"; // Sort by View (unviewed first) and Date
                    $stmt = $mysqli->prepare($query);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    $cnt = 1;
                    while ($row = $res->fetch_object()) {
                  ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row->Feedback); ?></td>
                      <td><?php echo htmlspecialchars($row->Vehicle_Owner); ?></td>
                      <td><?php echo htmlspecialchars($row->Date); ?></td>
                      <td><?php echo htmlspecialchars($row->Mechanic); ?></td>
                      <td><?php echo htmlspecialchars($row->Service); ?></td>
                      <td>
                        <?php if ($row->View == 0): ?>
                          <a href="admin-feedback.php?f_id=<?php echo $row->Log_ID; ?>&view=1" class="badge badge-success"><i class="fa fa-check"></i> Read</a>
                        <?php else: ?>
                          <a href="admin-feedback.php?f_id=<?php echo $row->Log_ID; ?>&view=0" class="badge badge-warning"><i class="fa fa-eye-slash"></i> Unread</a>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php $cnt = $cnt + 1; } ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer small text-muted"></div>
        </div>
        <!-- /.container-fluid -->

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
    <?php include('vendor/inc/logoutModal.php'); ?>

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
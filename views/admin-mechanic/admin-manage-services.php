<?php
  session_start();
  include('vendor/inc/config.php');
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_id = $_POST['service_id'];
    $availability = isset($_POST['availability']) ? 1 : 0;

    // Update the service status in the database
    $query = "UPDATE car_services SET Status = ? WHERE Service_ID = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ii', $availability, $service_id);
    $stmt->execute();

    header("Location: admin-manage-services.php");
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
            <a href="#">Services</a>
          </li>
          <li class="breadcrumb-item active">Manage </li>
        </ol>

        <!-- Services -->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Services
          </div>
          <div class="card-body">
            <div class="row">
              <?php
                $query = "SELECT * FROM car_services";
                $stmt = $mysqli->prepare($query);
                $stmt->execute();
                $result = $stmt->get_result();
                while ($row = $result->fetch_object()) {
                  $serviceID = $row->Service_ID;
                  $serviceDesc = htmlspecialchars($row->Service_Desc);
                  $serviceFee = htmlspecialchars($row->Service_Fee);
                  $isHomeServ = isset($row->isHomeService) ? $row->isHomeService : 0;
                  $image_mime_type = 'image/jpeg';
                  $base64_image = base64_encode($row->Service_Icon);
              ?>
              <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100 text-center service-card" onclick="openPopup('<?php echo $serviceID; ?>', <?php echo $isHomeServ; ?>)">
                  <img id="service_icon_<?php echo $serviceID; ?>"
                       src="data:<?php echo $image_mime_type; ?>;base64,<?php echo $base64_image; ?>"
                       alt="<?php echo $serviceDesc; ?>"
                       class="service-image card-img-top img-fluid" style="height: 150px; object-fit: cover;">
                  <div class="card-body">
                    <h3 class="service-title"><?php echo $serviceDesc; ?></h3>
                    <p class="service-price">₱<?php echo number_format($serviceFee, 2, '.', ','); ?></p>
                  </div>

                  <div class="card-footer">
                    <a href="admin-update-services.php?u_id=<?php echo $serviceID; ?>" class="btn btn-success btn-sm"><i class="fa fa-user-edit"></i> Update</a>
                    <a href="admin-manage-mechanics.php?del=<?php echo $serviceID; ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Delete</a>

                    <form method="POST" action="admin-manage-services.php" style="display:inline-block;">
                      <input type="hidden" name="service_id" value="<?php echo $serviceID; ?>">
                      <div class="custom-control custom-switch mt-2">
                        <input type="checkbox" class="custom-control-input" id="availability_<?php echo $serviceID; ?>" name="availability" value="1"
                               <?php echo $row->Status ? 'checked' : ''; ?> onchange="this.form.submit();">
                        <label class="custom-control-label" for="availability_<?php echo $serviceID; ?>">
                          <?php echo $row->Status ? 'Available' : 'Unavailable'; ?>
                        </label>
                      </div>
                    </form>
                  </div>

                </div>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>
        <div class="card-footer small text-muted"> </div>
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

</body>
</html>
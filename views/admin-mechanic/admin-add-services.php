<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid = $_SESSION['a_id'];

  // Add Service
  if (isset($_POST['add_service'])) {
      $service_desc = $_POST['service_desc'];
      $service_fee = $_POST['service_fee'];
      $service_status = 1;
      $error = false;

      // Remove leading/trailing spaces and extra spaces
      $service_desc = trim(preg_replace('/\s+/', ' ', $service_desc));

      // Validate service description (only letters, period, hyphen, and spaces allowed)
      if (!preg_match("/^[a-zA-Z.-]+(?: [a-zA-Z.-]+)*$/", $service_desc)) {
          $err = "Service Description contains invalid characters";
          $error = true;
      }

      // Check if Home Service checkbox is checked
      $home_service = isset($_POST['service_type']) && in_array('Home Service', $_POST['service_type']) ? 1 : 0;

      // Check if Service Description is unique
      if (!$error) {
          $query_check_desc = "SELECT * FROM car_services WHERE Service_Desc = ?";
          $stmt_check_desc = $mysqli->prepare($query_check_desc);
          $stmt_check_desc->bind_param('s', $service_desc);
          $stmt_check_desc->execute();
          $result = $stmt_check_desc->get_result();

          if ($result->num_rows > 0) {
              $err = "Service already exists";
              $error = true;
          }
      }

      // If no errors, proceed with the insertion
      if (!$error) {
          // Check if user uploaded an image
          if (isset($_FILES['u_photo']) && $_FILES['u_photo']['error'] == 0) {
              $imgFile = $_FILES['u_photo']['tmp_name'];
              $imgContent = file_get_contents($imgFile);
          } else {
              // Use default image if no photo is uploaded
              $imgContent = file_get_contents('database/bartsLogo.png');
          }

          // Insert service with icon and home service availability value into the database
          $query = "INSERT INTO car_services (Service_Desc, Service_Fee, Service_Icon, Home_Service, Status) VALUES(?, ?, ?, ?, ?)";
          $stmt = $mysqli->prepare($query);
          $stmt->bind_param('sssii', $service_desc, $service_fee, $imgContent, $home_service, $service_status);

          if ($stmt->execute()) {
              $succ = "Service Added";
              $service_desc = $service_fee = $imgContent = $home_service = '';
          } else {
              $err = "Please Try Again Later";
          }
      }
  }
?>
<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php');?>

<body id="page-top">
  <!-- Start Navigation Bar -->
  <?php include("vendor/inc/nav.php");?>
  <!-- Navigation Bar -->

  <div id="wrapper">
    <!-- Sidebar -->
    <?php include("vendor/inc/sidebar.php");?>
    <!-- End Sidebar -->

    <div id="content-wrapper">
      <div class="container-fluid">
        <?php if (isset($succ)) { ?>
          <!-- Success Alert -->
          <script>
            setTimeout(function () {
                swal("Success!", "<?php echo $succ; ?>!", "success");
            }, 100);
          </script>
        <?php } ?>

        <?php if (isset($err)) { ?>
          <!-- Error Alert -->
          <script>
            setTimeout(function () {
                swal("Failed!", "<?php echo $err; ?>!", "error");
            }, 100);
          </script>
        <?php } ?>

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Services</a>
          </li>
          <li class="breadcrumb-item active">Add Service</li>
        </ol>
        <hr>

        <div class="card">
          <div class="card-header">
            Add Service
          </div>
          <div class="card-body">
            <!-- Add Service Form -->
            <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()"> <!-- Enable file uploads -->

              <div class="form-group">
                  <label for="service_desc">Service Description</label>
                  <input type="text" class="form-control" id="service_desc" name="service_desc" required
                  value="<?php echo htmlspecialchars($service_desc ?? ''); ?>">
              </div>

              <div class="form-group">
                  <label for="service_fee">Service Fee</label>
                  <input type="text" class="form-control" id="service_fee" name="service_fee" required
                  value="<?php echo htmlspecialchars($service_fee ?? ''); ?>" pattern="^[0-9]+(\.[0-9]{1,2})?$" title="Numeric values only">
              </div>

              <div class="form-group">
                <label for="service_type">Check if Service is available for Home Service</label>
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="home_service" name="service_type[]" value="Home Service" style="transform: scale(1.5);">
                    <label class="form-check-label" for="home_service">Home Service</label>
                </div>
              </div>

              <div class="form-group">
                <label for="service_type">Check the type of Maintenance</label>
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="preventive_maintenance" name="maintenance_type[]" value="Preventive Maintenance" style="transform: scale(1.5);">
                    <label class="form-check-label" for="preventive_maintenance">Preventive Maintenance</label>
                    <input type="checkbox" class="form-check-input" id="corrective_maintenance" name="maintenance_type[]" value="Corrective Maintenance" style="transform: scale(1.5);">
                    <label class="form-check-label" for="corrective_maintenance">Corrective Maintenance</label>
                    <input type="checkbox" class="form-check-input" id="conBased_maintenance" name="maintenance_type[]" value="conBased Maintenance" style="transform: scale(1.5);">
                    <label class="form-check-label" for="conBased_maintenance">Condition-Based Maintenance</label>
                    <input type="checkbox" class="form-check-input" id="scheduled_maintenance" name="maintenance_type[]" value="Scheduled Maintenance" style="transform: scale(1.5);">
                    <label class="form-check-label" for="scheduled_maintenance">Scheduled Maintenance</label>
                    <input type="checkbox" class="form-check-input" id="emergency_maintenance" name="maintenance_type[]" value="Emergency Maintenance" style="transform: scale(1.5);">
                    <label class="form-check-label" for="emergency_maintenance">Emergency Maintenance</label>
                    <input type="checkbox" class="form-check-input" id="predictive_maintenance" name="maintenance_type[]" value="Preventive Maintenance" style="transform: scale(1.5);">
                    <label class="form-check-label" for="preventive_maintenance">Preventive Maintenance</label>
                </div>
              </div>

              <div class="form-group">
                  <label for="u_photo">Upload Icon</label>
                  <input type="file" class="form-control" name="u_photo" id="u_photo" accept="image/*">
              </div>

              <button type="submit" name="add_service" class="btn btn-success">Add Service</button>
            </form>
            <!-- End Form -->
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
  <script src="vendor/js/service-admin.js"></script>

</body>
</html>
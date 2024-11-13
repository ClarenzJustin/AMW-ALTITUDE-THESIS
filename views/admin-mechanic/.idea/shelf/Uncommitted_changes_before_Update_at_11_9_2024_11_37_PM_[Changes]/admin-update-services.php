<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid = $_SESSION['a_id'];

  // Add Service
// Add Service
if (isset($_POST['add_service'])) {
  $service_desc = $_POST['service_desc'];
  $service_fee = $_POST['service_fee'];

  // Handle file upload
  if (isset($_FILES['u_photo']) && $_FILES['u_photo']['error'] == 0) {
      $imgFile = $_FILES['u_photo']['tmp_name'];
      $imgContent = file_get_contents($imgFile); // Convert to binary

      // Insert service with image into the database
      $query = "INSERT INTO car_services (Service_Desc, Service_Fee, Service_Icon) VALUES(?, ?, ?)";
      $stmt = $mysqli->prepare($query);
      $stmt->bind_param('sss', $service_desc, $service_fee, $imgContent);

      if ($stmt->execute()) {
          $succ = "Service Added";
      } else {
          $err = "Please Try Again Later";
      }
  } else {
      $err = "Failed to upload image";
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
          <li class="breadcrumb-item active">Update Service</li>
        </ol>
        <hr>
        <div class="card">
    <div class="card-header">
        Update Service
    </div>
    <div class="card-body">
        <!-- Add Service Form -->
        <form method="POST" enctype="multipart/form-data"> <!-- Enable file uploads -->

            <div class="form-group">
                <label for="service_desc">Service Description</label>
                <input type="text" class="form-control" id="service_desc" name="service_desc" required>
            </div>

            <div class="form-group">
                <label for="service_fee">Service Fee</label>
                <input type="text" class="form-control" id="service_fee" name="service_fee" required>
            </div>

            <!-- Bigger Bootstrap Toggle Switches for Service Type -->
            <div class="form-group">
                <label for="service_type">Service Type</label>
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="shop_appointment" name="service_type[]" value="Shop Appointment" style="transform: scale(1.5);">
                    <label class="form-check-label" for="shop_appointment">Shop Appointment</label>
                </div>
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="home_service" name="service_type[]" value="Home Service" style="transform: scale(1.5);">
                    <label class="form-check-label" for="home_service">Home Service</label>
                </div>
            </div>

            <div class="form-group">
                <label for="u_photo">Upload Icon</label>
                <input type="file" class="form-control" name="u_photo" id="u_photo" accept="image/*" required>
            </div>

            <button type="submit" name="add_service" class="btn btn-success">Update Service</button>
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
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <a class="btn btn-danger" href="admin-logout.php">Logout</a>
        </div>
      </div>
    </div>
  </div>

  <!-- JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="vendor/js/sb-admin.min.js"></script>
  <script src="vendor/js/swal.js"></script>

</body>

</html>

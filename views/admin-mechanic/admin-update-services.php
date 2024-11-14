<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

if (isset($_POST['update_service'])) {
    $s_id = $_GET['u_id'];
    $service_desc = $_POST['service_desc'];
    $service_fee = $_POST['service_fee'];
    $home_service = isset($_POST['service_type']) && in_array('Home Service', $_POST['service_type']) ? 1 : 0;
    $maintenance_type = isset($_POST['maintenance_type']) ? $_POST['maintenance_type'] : null;
    $error = false;

    // Remove leading/trailing spaces and extra spaces
    $service_desc = trim(preg_replace('/\s+/', ' ', $service_desc));

    // Validate service desc
    if (!preg_match("/^[a-zA-Z.\s-]+$/", $service_desc)) {
        $err = "Service Description contains invalid characters.";
        $error = true;
    }
    $service_fee = number_format((float)$service_fee, 2, '.', '');

    // Only proceed with database update if no error is found
    if (!$error) {
        if (isset($_FILES['u_photo']) && $_FILES['u_photo']['error'] == 0) {
            $imgFile = $_FILES['u_photo']['tmp_name'];
            $imgContent = file_get_contents($imgFile);

            // Update query including the new image data
            $query = "UPDATE car_services SET Service_Desc = ?, Service_Fee = ?, Maintenance_Type = ?, Home_Service = ?, Service_Icon = ? WHERE Service_ID = ?";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param('sssisi', $service_desc, $service_fee, $maintenance_type, $home_service, $imgContent, $s_id);
        } else {
            // Retain existing Service_Icon if no new file is uploaded
            $query = "UPDATE car_services SET Service_Desc = ?, Service_Fee = ?, Maintenance_Type = ?, Home_Service = ? WHERE Service_ID = ?";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param('sssii', $service_desc, $service_fee, $maintenance_type, $home_service, $s_id);
        }

        if ($stmt->execute()) {
            $succ = "Service updated successfully";
        } else {
            $err = "Failed to update service. Please try again.";
        }
    } else {
        $err = "Service Description contains invalid characters.";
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
            <a href="#">Services</a>
          </li>
          <li class="breadcrumb-item active">Update Service</li>
        </ol>
        <hr>
        <div class="card">
          <div class="card-header">Update Service</div>
          <div class="card-body">
            <?php
            $aid = $_GET['u_id'];
            $ret = "SELECT * FROM car_services WHERE Service_ID = ?";
            $stmt = $mysqli->prepare($ret);
            $stmt->bind_param('i', $aid);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_object()) {
            ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="service_desc">Service Description</label>
                    <input type="text" class="form-control" value="<?php echo $row->Service_Desc; ?>" id="service_desc" name="service_desc" required>
                </div>

                <div class="form-group">
                    <label for="service_fee">Service Fee</label>
                    <input type="text" class="form-control" value="<?php echo $row->Service_Fee; ?>" id="service_fee" name="service_fee" required pattern="^\d+(\.\d{1,2})?$" title="Please enter a valid numeric value. (e.g., 100, 100.00, 200.60)">
                </div>

                <div class="form-group">
                    <label for="service_type">Check if Service is available for Home Service</label>
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="home_service" name="service_type[]" <?php echo ($row->Home_Service == 1) ? 'checked' : ''; ?> value="Home Service" style="transform: scale(1.5);">
                        <label class="form-check-label" for="home_service">Home Service</label>
                    </div>
                </div>

               <div class="form-group">
                   <label for="maintenance_type">Select Maintenance Type</label>
                   <select class="form-control" id="maintenance_type" name="maintenance_type" required>
                       <option value="" disabled>Select Maintenance Type</option>
                       <option value="Preventive Maintenance" <?php echo ($row->Maintenance_Type == "Preventive Maintenance") ? 'selected' : ''; ?>>Preventive Maintenance</option>
                       <option value="Corrective Maintenance" <?php echo ($row->Maintenance_Type == "Corrective Maintenance") ? 'selected' : ''; ?>>Corrective Maintenance</option>
                       <option value="Condition-Based Maintenance" <?php echo ($row->Maintenance_Type == "Condition-Based Maintenance") ? 'selected' : ''; ?>>Condition-Based Maintenance</option>
                       <option value="Scheduled Maintenance" <?php echo ($row->Maintenance_Type == "Scheduled Maintenance") ? 'selected' : ''; ?>>Scheduled Maintenance</option>
                       <option value="Emergency Maintenance" <?php echo ($row->Maintenance_Type == "Emergency Maintenance") ? 'selected' : ''; ?>>Emergency Maintenance</option>
                       <option value="Predictive Maintenance" <?php echo ($row->Maintenance_Type == "Predictive Maintenance") ? 'selected' : ''; ?>>Predictive Maintenance</option>
                   </select>
               </div>


                <div class="form-group">
                    <label for="u_photo">Upload Icon</label>
                    <input type="file" class="form-control" name="u_photo" id="u_photo" accept="image/*">
                </div>
                <button type="submit" name="update_service" class="btn btn-success">Update Service</button>
            </form>
            <?php } ?>
          </div>
        </div>
      <hr>
      <?php include("vendor/inc/footer.php");?>
    </div>
  </div>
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
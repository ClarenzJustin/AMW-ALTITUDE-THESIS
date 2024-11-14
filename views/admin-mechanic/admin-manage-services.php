<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

if (isset($_GET['del'])) {
    $service_id = $_GET['del'];

    $checkAppointmentsQuery = "SELECT Appointment_ID, Status FROM appointments WHERE Service_ID = ?";
    $stmt = $mysqli->prepare($checkAppointmentsQuery);
    $stmt->bind_param("i", $service_id);
    $stmt->execute();
    $appointmentsResult = $stmt->get_result();

    $hasIncompleteAppointments = false;
    while ($appointment = $appointmentsResult->fetch_object()) {
        if ($appointment->Status !== 'Complete') {
            $hasIncompleteAppointments = true;
            break;
        }
    }

    if ($hasIncompleteAppointments) {
        $_SESSION['error_message'] = "This service has pending appointments and cannot be deleted.";
    } else {
        $deleteAppointmentsQuery = "DELETE FROM appointments WHERE Service_ID = ? AND Status = 'Complete'";
        $stmt = $mysqli->prepare($deleteAppointmentsQuery);
        $stmt->bind_param("i", $service_id);
        $stmt->execute();

        $deleteServiceQuery = "DELETE FROM car_services WHERE Service_ID = ?";
        $stmt = $mysqli->prepare($deleteServiceQuery);
        $stmt->bind_param("i", $service_id);
        $stmt->execute();

        $_SESSION['success_message'] = "Service has been successfully deleted.";
    }
    header("Location: admin-manage-services.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_id = $_POST['service_id'];
    $availability = isset($_POST['availability']) ? 1 : 0;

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
                  $type = htmlspecialchars($row->Maintenance_Type);
                  $image_mime_type = 'image/jpeg';
                  $base64_image = base64_encode($row->Service_Icon);
              ?>
              <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100 text-center d-flex flex-column">
                  <img id="service_icon_<?php echo $serviceID; ?>"
                       src="data:<?php echo $image_mime_type; ?>;base64,<?php echo $base64_image; ?>"
                       alt="<?php echo $serviceDesc; ?>"
                       class="card-img-top img-fluid" style="height: 150px; object-fit: cover;">

                  <div class="card-body d-flex flex-column">
                    <h3 class="service-title mb-3"><?php echo $serviceDesc; ?></h3>
                    <p class="service-price mt-auto mb-2 text-center" style="font-size: 1.2em;"><?php echo $type; ?></p>
                    <p class="service-price mt-auto mb-2 text-center" style="font-size: 1.2em;">₱<?php echo number_format($serviceFee, 2, '.', ','); ?></p>
                  </div>

                  <div class="card-footer">
                    <a href="admin-update-services.php?u_id=<?php echo $serviceID; ?>" class="btn btn-success btn-sm"><i class="fa fa-user-edit"></i> Update</a>
                    <a href="javascript:void(0);" class="btn btn-danger btn-sm" onclick="confirmDelete('<?php echo $serviceID; ?>', '<?php echo $serviceDesc; ?>');"><i class="fa fa-trash"></i> Delete</a>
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
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
  function confirmDelete(serviceID, serviceDesc) {
      Swal.fire({
          title: 'Are you sure?',
          text: `Are you sure you want to delete ${serviceDesc} service? This cannot be undone.`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, delete it!',
          cancelButtonText: 'No, cancel'
      }).then((result) => {
          if (result.isConfirmed) {
              window.location.href = `admin-manage-services.php?del=${serviceID}`;
          }
      });
  }
  </script>
  <script>
  <?php if (isset($_SESSION['success_message'])) { ?>
      Swal.fire({
          title: 'Success!',
          text: '<?php echo addslashes($_SESSION['success_message']); ?>',
          icon: 'success',
          confirmButtonText: 'Okay'
      });
      <?php unset($_SESSION['success_message']); ?>
  <?php } ?>

  <?php if (isset($_SESSION['error_message'])) { ?>
      Swal.fire({
          title: 'Error!',
          text: '<?php echo addslashes($_SESSION['error_message']); ?>',
          icon: 'error',
          confirmButtonText: 'Okay'
      });
      <?php unset($_SESSION['error_message']); ?>
  <?php } ?>
  </script>
</body>
</html>
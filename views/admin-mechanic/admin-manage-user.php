<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

if (isset($_GET['del'])) {
    $car_owner_id = $_GET['del'];

    $getAccIdQuery = "SELECT Acc_ID FROM car_owner_credentials WHERE CarOwner_ID = ?";
    $stmt = $mysqli->prepare($getAccIdQuery);
    $stmt->bind_param("i", $car_owner_id);
    $stmt->execute();
    $stmt->bind_result($acc_id);
    $stmt->fetch();
    $stmt->close();

    if (!$acc_id) {
        $_SESSION['error_message'] = "User does not exist.";
        header("Location: admin-manage-user.php");
        exit();
    }

    $checkAppointmentsQuery = "SELECT a.Car_ID, a.Status
                               FROM appointments a
                               JOIN car_information c ON a.Car_ID = c.Car_ID
                               WHERE c.CarOwner_ID = ?";
    $stmt = $mysqli->prepare($checkAppointmentsQuery);
    $stmt->bind_param("i", $car_owner_id);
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
        $_SESSION['error_message'] = "This user has pending appointments and cannot be deleted.";
        header("Location: admin-manage-user.php");
        exit();
    } else {
        $deleteAppointmentsQuery = "DELETE a FROM appointments a
                                    JOIN car_information c ON a.Car_ID = c.Car_ID
                                    WHERE c.CarOwner_ID = ? AND a.Status = 'Complete'";
        $stmt = $mysqli->prepare($deleteAppointmentsQuery);
        $stmt->bind_param("i", $car_owner_id);
        $stmt->execute();

        $deleteCarInfoQuery = "DELETE FROM car_information WHERE CarOwner_ID = ?";
        $stmt = $mysqli->prepare($deleteCarInfoQuery);
        $stmt->bind_param("i", $car_owner_id);
        $stmt->execute();

        $deleteUserQuery = "DELETE FROM car_owner_credentials WHERE CarOwner_ID = ?";
        $stmt = $mysqli->prepare($deleteUserQuery);
        $stmt->bind_param("i", $car_owner_id);
        $stmt->execute();

        $deleteAccQuery = "DELETE FROM accounts WHERE Acc_ID = ?";
        $stmt = $mysqli->prepare($deleteAccQuery);
        $stmt->bind_param("i", $acc_id);
        $stmt->execute();

        $_SESSION['success_message'] = "User and their car information have been successfully deleted.";
        header("Location: admin-manage-user.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php');?>

<body id="page-top">
  <?php include("vendor/inc/nav.php");?>

  <div id="wrapper">
    <?php include("vendor/inc/sidebar.php");?>

    <div id="content-wrapper">
      <div class="container-fluid">

        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">User</a>
          </li>
          <li class="breadcrumb-item active">Manage Users</li>
        </ol>

        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-users"></i> Registered Users</div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <?php
                    // Fetch the user data
                    $ret = "SELECT * FROM car_owner_credentials ORDER BY RAND() LIMIT 1000";
                    $stmt = $mysqli->prepare($ret);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    while ($row = $res->fetch_object()) {
                ?>
                <tbody>
                  <tr>
                    <td><?php echo $row->F_Name; ?> <?php echo $row->L_Name; ?></td>
                    <td><?php echo '(+63) ' . substr($row->Phone_Number, 0, 3) . ' ' . substr($row->Phone_Number, 3, 3) . ' ' . substr($row->Phone_Number, 6, 4); ?></td>
                    <td><?php echo $row->Address; ?></td>
                    <td>
                      <a href="admin-update-user.php?u_id=<?php echo $row->CarOwner_ID; ?>" class="badge badge-success">
                        <i class="fa fa-user-edit"></i> Update
                      </a>
                      <a href="#" onclick="confirmDelete(<?php echo $row->CarOwner_ID; ?>, '<?php echo $row->F_Name . ' ' . $row->L_Name; ?>')" class="badge badge-danger">
                        <i class="fa fa-trash"></i> Delete
                      </a>
                    </td>

                  </tr>
                </tbody>
                <?php } ?>
              </table>
            </div>
          </div>
          <div class="card-footer small text-muted"> </div>
        </div>
      </div>
    </div>
  </div>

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
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    function confirmDelete(userId, userName) {
      Swal.fire({
        title: 'Are you sure?',
        text: `Are you sure you want to delete ${userName}'s account? This cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = `?del=${userId}`;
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
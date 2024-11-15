<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

$success_message = '';
$error_message = '';

if (isset($_GET['del'])) {
    $mech_id = $_GET['del'];

    $getAccIdQuery = "SELECT Acc_ID, F_Name, L_Name FROM mechanic_credentials WHERE Mech_ID = ?";
    $stmt = $mysqli->prepare($getAccIdQuery);
    $stmt->bind_param("i", $mech_id);
    $stmt->execute();
    $stmt->bind_result($acc_id, $f_name, $l_name);
    $stmt->fetch();
    $stmt->close();

    if (!$acc_id) {
        $_SESSION['error_message'] = "Mechanic does not exist.";
        header("Location: admin-manage-mechanics.php");
        exit();
    }

    $checkAppointmentsQuery = "SELECT Appointment_ID FROM appointment_mechanic WHERE Mech_ID = ?";
    $stmt = $mysqli->prepare($checkAppointmentsQuery);
    $stmt->bind_param("i", $mech_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $appointmentToDelete = false;
        while ($row = $result->fetch_assoc()) {
            if ($row['Status'] !== 'Complete') {
                $appointmentToDelete = true;
                break;
            }
        }

        if ($appointmentToDelete) {
            $_SESSION['error_message'] = "This mechanic has pending appointments and cannot be deleted.";
            header("Location: admin-manage-mechanics.php");
            exit();
        } else {
            $deleteMechanicQuery = "DELETE FROM mechanic_credentials WHERE Mech_ID = ?";
            $stmt = $mysqli->prepare($deleteMechanicQuery);
            $stmt->bind_param("i", $mech_id);
            $stmt->execute();

            $deleteAppointmentsQuery = "DELETE FROM appointment_mechanic WHERE Mech_ID = ?";
            $stmt = $mysqli->prepare($deleteAppointmentsQuery);
            $stmt->bind_param("i", $mech_id);
            $stmt->execute();

            $deleteAccountQuery = "DELETE FROM accounts WHERE Acc_ID = ?";
            $stmt = $mysqli->prepare($deleteAccountQuery);
            $stmt->bind_param("i", $acc_id);
            $stmt->execute();

            $_SESSION['success_message'] = "Mechanic successfully deleted.";
            header("Location: admin-manage-mechanics.php");
            exit();
        }
    } else {
        $deleteMechanicQuery = "DELETE FROM mechanic_credentials WHERE Mech_ID = ?";
        $stmt = $mysqli->prepare($deleteMechanicQuery);
        $stmt->bind_param("i", $mech_id);
        $stmt->execute();

        $deleteAccountQuery = "DELETE FROM accounts WHERE Acc_ID = ?";
        $stmt = $mysqli->prepare($deleteAccountQuery);
        $stmt->bind_param("i", $acc_id);
        $stmt->execute();

        $_SESSION['success_message'] = "Mechanic successfully deleted.";
        header("Location: admin-manage-mechanics.php");
        exit();
    }
}

if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
?>

<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php');?>

<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(mechId, mechName) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to delete " + mechName + "'s account. This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "admin-manage-mechanics.php?del=" + mechId;
                }
            });
        }
    </script>
</head>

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
                        <a href="#">Mechanics</a>
                    </li>
                    <li class="breadcrumb-item active">Manage Mechanics</li>
                </ol>

                <div class="card mb-3">
                    <div class="card-header">
                        <i class="fas fa-users"></i> Mechanics
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php
                            $ret = "SELECT *, CONCAT(F_Name, ' ', L_Name) AS mechName FROM mechanic_credentials";
                            $stmt = $mysqli->prepare($ret);
                            $stmt->execute();
                            $res = $stmt->get_result();
                            while ($row = $res->fetch_object()) {
                                $mechID = $row->Mech_ID;
                                $mechName = htmlspecialchars($row->mechName);
                                $specialty = htmlspecialchars($row->Specialty);
                                $phone = htmlspecialchars($row->Phone_Number);
                                $address = htmlspecialchars($row->Address);
                                $image_mime_type = 'image/jpeg';
                                $base64_image = base64_encode($row->Pfp);
                            ?>
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                <div class="card h-100 text-center service-card">
                                    <img id="Pfp_<?php echo $mechID; ?>"
                                    src="data:<?php echo $image_mime_type; ?>;base64,<?php echo $base64_image; ?>"
                                    alt="<?php echo $mechName; ?>"
                                    class="service-image card-img-top img-fluid" style="height: 150px; object-fit: cover;">
                                     <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($row->F_Name . " " . $row->L_Name); ?></h5>
                                        <p class="card-text"><?php echo htmlspecialchars($row->Specialty); ?></p>
                                        <p class="card-text">(+63) <?php echo htmlspecialchars(substr($row->Phone_Number, 0, 3)) . ' ' . htmlspecialchars(substr($row->Phone_Number, 3, 3)) . ' ' . htmlspecialchars(substr($row->Phone_Number, 6, 4)); ?></p>
                                        <p class="card-text"><?php echo htmlspecialchars($row->Address); ?></p>
                                    </div>

                                     <div class="card-footer">
                                        <a href="admin-update-mechanic.php?u_id=<?php echo $row->Mech_ID; ?>" class="btn btn-success"><i class="fa fa-user-edit"></i> Update</a>
                                        <a href="#" class="btn btn-danger" onclick="confirmDelete(<?php echo $row->Mech_ID; ?>, '<?php echo $row->F_Name . " " . $row->L_Name; ?>')"><i class="fa fa-trash"></i> Delete</a>
                                     </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>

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

    <script>
    <?php
    if ($success_message) {
        echo "Swal.fire({
                    title: 'Success!',
                    text: '$success_message',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });";
    }
    if ($error_message) {
        echo "Swal.fire({
                    title: 'Error!',
                    text: '$error_message',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });";
    }
    ?>
    </script>
</body>
</html>
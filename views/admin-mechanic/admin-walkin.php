<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

if (isset($_POST['status']) && isset($_POST['walk_id'])) {
    $walk_id = $_POST['walk_id'];
    $new_status = $_POST['status'];

    $query = "UPDATE `walk-in` SET Status = ? WHERE Walk_ID = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("si", $new_status, $walk_id);
    $stmt->execute();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php'); ?>

<body id="page-top">

    <?php include("vendor/inc/nav.php"); ?>

    <div id="wrapper">

        <?php include('vendor/inc/sidebar.php'); ?>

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

                <!-- DataTables Example -->
                <div class="card mb-3">
                    <div class="card-header">
                        <i class="fas fa-users"></i>
                        Appointments
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Job Order</th>
                                        <th>Vehicle Owner</th>
                                        <th>Contact</th>
                                        <th>Mechanic</th>
                                        <th>Plate Number</th>
                                        <th>Service</th>
                                        <th>Set Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $query = "SELECT w.Job_Order, w.Walk_ID, w.Vehicle_Owner, w.Date, w.Vehicle_Info, w.Plate_Num, w.Phone_Num,
                                        GROUP_CONCAT(CONCAT(m.F_Name, ' ', m.L_Name) SEPARATOR ', ') AS Mechanics, cs.Service_Desc, w.Status, 'Shop' AS Location
                                        FROM `walk-in` w JOIN mechanic_walk mw ON w.Walk_ID = mw.Walk_ID
                                        JOIN mechanic_credentials m ON mw.Mech_ID = m.Mech_ID
                                        JOIN car_services cs ON w.Service_ID = cs.Service_ID
                                        WHERE w.Status NOT IN ('Requested', 'Rejected', 'Complete', 'Cancelled')
                                        GROUP BY w.Walk_ID";
                                        $stmt = $mysqli->prepare($query);
                                        $stmt->execute();
                                        $res = $stmt->get_result();
                                        while ($row = $res->fetch_object()) {
                                    ?>
                                        <tr>
                                            <td><?php echo 'po ' . htmlspecialchars($row->Job_Order); ?></td>
                                            <td><?php echo htmlspecialchars($row->Vehicle_Owner); ?></td>
                                            <td>
                                                <?php
                                                    $phone = htmlspecialchars($row->Phone_Num);
                                                    echo '(+63) ' . htmlspecialchars(substr($phone, 0, 3)) . ' ' . htmlspecialchars(substr($phone, 3, 3)) . ' ' . htmlspecialchars(substr($phone, 6, 4));
                                                ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($row->Mechanics); ?></td>
                                            <td><?php
                                                    $plate = $row->Plate_Num;
                                                    if (strlen($plate) == 6) {
                                                        echo substr($plate, 0, 3) . ' ' . substr($plate, 3, 3);
                                                    } elseif (strlen($plate) == 7) {
                                                        echo substr($plate, 0, 3) . ' ' . substr($plate, 3, 4);
                                                    } else {
                                                        echo $plate;
                                                    }
                                                ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($row->Service_Desc); ?></td>
                                            <td>
                                                <form action="admin-walkin.php" method="POST" style="display: inline;">
                                                    <input type="hidden" name="walk_id" value="<?php echo $row->Walk_ID; ?>">
                                                    <?php if ($row->Status == 'Accepted'): ?>
                                                        <button type="submit" name="status" value="Pending" class="btn btn-warning">Pending</button>
                                                    <?php elseif ($row->Status == 'Pending'): ?>
                                                        <a href="admin-done-walkin.php?walk_id=<?php echo $row->Walk_ID; ?>" class="btn btn-success">Done</a>
                                                    <?php elseif ($row->Status == 'Done'): ?>
                                                        <button type="button" class="btn btn-secondary" disabled>Done</button>
                                                    <?php endif; ?>
                                                </form>
                                            </td>
                                            <td>
                                                <a href="admin-update-walkin.php?walk_id=<?php echo $row->Walk_ID;?>" class="badge badge-primary">
                                                    <i class="fa fa-edit"></i> Update
                                                </a>
                                                <a href="javascript:void(0);" onclick="openConfirmCancelModal(<?php echo $row->Walk_ID; ?>)" class="badge badge-danger">
                                                    <i class="fa fa-trash"></i> Cancel
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer small text-muted"></div>
                </div>
            </div>

            <!-- Sticky Footer -->
            <?php include("vendor/inc/footer.php"); ?>
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <?php include('vendor/inc/logoutModal.php'); ?>

    <!-- Confirmation Modal-->
    <div class="modal fade" id="confirmCancelModal" tabindex="-1" role="dialog" aria-labelledby="confirmCancelModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmCancelModalLabel">Cancel Appointment</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to cancel this appointment?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                    <form id="cancelForm" method="POST" action="admin-walkin.php">
                        <input type="hidden" name="walk_id" id="walk_id">
                        <input type="hidden" name="status" value="Cancelled">
                        <button type="submit" class="btn btn-danger">Yes, Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.js"></script>
    <script src="vendor/js/sb-admin.min.js"></script>
    <script src="vendor/js/demo/datatables-demo.js"></script>
    <script src="vendor/js/admin-app.js"></script>
    <script type="text/javascript">
        function openConfirmCancelModal(walkId) {
            document.getElementById('walk_id').value = walkId;
            $('#confirmCancelModal').modal('show');
        }
    </script>

</body>
</html>
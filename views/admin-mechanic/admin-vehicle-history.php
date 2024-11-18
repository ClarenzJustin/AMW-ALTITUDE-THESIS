<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];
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
                    <a href="#">Vehicle History</a>
                </li>
                <li class="breadcrumb-item active">Repair Records</li>
            </ol>

            <div class="card mb-3">
                <div class="card-body">
                    <?php
                    if (isset($_POST['plate_num'])) {
                        $plateNumber = $_POST['plate_num'];

                         $query = "SELECT Job_Order, Plate_Num, Car_Info, Vehicle_Owner
                                    FROM appointment_logs
                                    WHERE Plate_Num = ?";
                        $stmt = $mysqli->prepare($query);
                        $stmt->bind_param("s", $plateNumber);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            $logDetails = $result->fetch_object();

                            $plateNumberFormatted = strtoupper($logDetails->Plate_Num);
                            if (!preg_match('/\s/', $plateNumberFormatted)) {
                                $plateNumberFormatted = substr($plateNumberFormatted, 0, 3) . ' ' . substr($plateNumberFormatted, 3);
                            }
                            ?>

                            <div class="text-center mt-4">
                                <h3>Service History for: <?php echo $plateNumberFormatted; ?></h3>
                                <p style="font-size: 1.4em;"><?php echo htmlspecialchars($logDetails->Car_Info); ?></p>
                                <div style="display: inline;">
                                    <h5 style="display: inline;">Vehicle Owner:</h5>
                                    <p style="display: inline; font-size: 1.2em;"><?php echo htmlspecialchars($logDetails->Vehicle_Owner); ?></p>
                                </div>
                            </div>

                            <!-- Card Header for Repair History Table -->
                            <div class="card-header mt-4">
                                <i class="fas fa-table"></i> Vehicle Repair History
                            </div>

                            <!-- Repair History Table -->
                            <div class="table-responsive mt-2">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                    <tr>
                                        <th>Job Order</th>
                                        <th>Service Description</th>
                                        <th>Date</th>
                                        <th>Mechanic Name</th>
                                        <th>Location</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $historyQuery = "SELECT Job_Order, Service, Release_Date, Mechanic, Location FROM appointment_logs
                                                     WHERE Plate_Num = ?";
                                    $stmtHistory = $mysqli->prepare($historyQuery);
                                    $stmtHistory->bind_param("s", $plateNumber);
                                    $stmtHistory->execute();
                                    $historyResult = $stmtHistory->get_result();

                                    while ($row = $historyResult->fetch_object()) {
                                        ?>
                                        <tr>
                                            <td><?php echo $row->Job_Order; ?></td>
                                            <td><?php echo $row->Service; ?></td>
                                            <td><?php echo date("F d, Y", strtotime($row->Release_Date)); ?></td>
                                            <td><?php echo $row->Mechanic; ?></td>
                                            <td><?php echo $row->Location; ?></td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php
                        } else {
                            echo "<p class='text-center mt-4'>No records found for the specified Plate Number.</p>";
                        }
                        $stmt->close();
                    } else {
                        echo "<p class='text-center mt-4'>No Plate Number specified.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- /.content-wrapper -->
</div>

<?php include('vendor/inc/footer.php'); ?>

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<?php include('vendor/inc/logoutModal.php'); ?>

<!-- Bootstrap and jQuery -->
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
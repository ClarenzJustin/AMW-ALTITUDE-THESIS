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

                        $query = "SELECT ci.Plate_Num, CONCAT(co.F_Name, ' ', co.L_Name) AS Car_Owner, ci.Brand, ci.Model, ci.Year, ci.Fuel_Type
                                  FROM car_information ci
                                  JOIN car_owner_credentials co ON ci.CarOwner_ID = co.CarOwner_ID
                                  WHERE ci.Plate_Num = ?";
                        $stmt = $mysqli->prepare($query);
                        $stmt->bind_param("s", $plateNumber);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            $carInfo = $result->fetch_object();

                            // Format the plate number
                            $plateNumberFormatted = strtoupper($carInfo->Plate_Num);
                            if (!preg_match('/\s/', $plateNumberFormatted)) {
                                $plateNumberFormatted = substr($plateNumberFormatted, 0, 3) . ' ' . substr($plateNumberFormatted, 3);
                            }

                            // Format the car details
                            $vehicleDetails = "{$carInfo->Brand} {$carInfo->Model} {$carInfo->Year} {$carInfo->Fuel_Type}";
                            ?>

                            <!-- Display formatted details -->
                            <div class="text-center mt-4">
                                <h3>Service History for: <?php echo $plateNumberFormatted; ?></h3>
                                <p style="font-size: 1.4em;"><?php echo $vehicleDetails; ?></p>
                                <div style="display: inline;">
                                    <h5 style="display: inline;">Vehicle Owner:</h5>
                                    <p style="display: inline; font-size: 1.2em;"><?php echo $carInfo->Car_Owner; ?></p>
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
                                        <th>Job Order</th> <!-- Added Job Order Column -->
                                        <th>Service Description</th>
                                        <th>Date</th>
                                        <th>Mechanic Name</th>
                                        <th>Location</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $historyQuery = "SELECT al.Service AS Service_Desc, al.Date,
                                            GROUP_CONCAT(CONCAT(mc.F_Name, ' ', mc.L_Name) ORDER BY mc.Mech_ID SEPARATOR ', ') AS Mechanics,
                                            al.Location, a.Job_Order
                                        FROM appointment_logs al
                                        JOIN appointments a ON al.Job_Order = a.Job_Order
                                        JOIN appointment_mechanic am ON a.Appointment_ID = am.Appointment_ID
                                        JOIN mechanic_credentials mc ON am.Mech_ID = mc.Mech_ID
                                        WHERE al.Plate_Num = ? AND a.Status IN ('Done', 'Complete')
                                        GROUP BY a.Appointment_ID";

                                    $stmtHistory = $mysqli->prepare($historyQuery);
                                    $stmtHistory->bind_param("s", $plateNumber);
                                    $stmtHistory->execute();
                                    $historyResult = $stmtHistory->get_result();

                                    while ($row = $historyResult->fetch_object()) {
                                        ?>
                                        <tr>
                                            <td><?php echo $row->Job_Order; ?></td> <!-- Display Job Order -->
                                            <td><?php echo $row->Service_Desc; ?></td>
                                            <td><?php echo date("F d, Y", strtotime($row->Date)); ?></td>
                                            <td><?php echo $row->Mechanics; ?></td>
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
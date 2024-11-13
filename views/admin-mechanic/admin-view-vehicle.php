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
                    <a href="#">Vehicles</a>
                </li>
                <li class="breadcrumb-item active">View Vehicles</li>
            </ol>

            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-bus"></i> Vehicles
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Owner</th>
                                    <th>Plate Number</th>
                                    <th>Brand</th>
                                    <th>Model</th>
                                    <th>Year</th>
                                    <th>Fuel Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <?php
                                $query = "SELECT CONCAT(coc.F_Name, ' ', coc.L_Name) AS Owner, ci.Plate_Num, ci.Brand, ci.Model, ci.Year, ci.Fuel_Type
                                        FROM car_information ci
                                        JOIN car_owner_credentials coc ON ci.CarOwner_ID = coc.CarOwner_ID";
                                $stmt = $mysqli->prepare($query);
                                $stmt->execute();
                                $res = $stmt->get_result();
                                $cnt = 1;
                                while ($row = $res->fetch_object()) {
                            ?>
                            <tbody>
                                <?php while ($row = $res->fetch_object()) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row->Owner); ?></td>
                                    <td><?php echo htmlspecialchars($row->Plate_Num); ?></td>
                                    <td><?php echo htmlspecialchars($row->Brand); ?></td>
                                    <td><?php echo htmlspecialchars($row->Model); ?></td>
                                    <td><?php echo htmlspecialchars($row->Year); ?></td>
                                    <td><?php echo htmlspecialchars($row->Fuel_Type); ?></td>
                                    <td>
                                        <form action="admin-vehicle-history.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="plate_num" value="<?php echo htmlspecialchars($row->Plate_Num); ?>">
                                            <button type="submit" class="btn btn-info">History</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                            <?php $cnt = $cnt + 1; } ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->

        <!-- Sticky Footer -->
        <?php include("vendor/inc/footer.php"); ?>
    </div>
    <!-- /.content-wrapper -->

</div>
<!-- /#wrapper -->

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
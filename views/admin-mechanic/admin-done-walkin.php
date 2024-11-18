<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();

$walk_id = $_GET['walk_id'];
$query = "SELECT w.Job_Order, w.Date, w.Vehicle_Owner, w.Plate_Num, w.Vehicle_Info, w.Phone_Num,
                 GROUP_CONCAT(CONCAT(m.F_Name, ' ', m.L_Name) SEPARATOR ', ') AS Mechanics,
                 cs.Service_Desc, w.Status, w.Walk_ID
          FROM `walk-in` w
          JOIN mechanic_walk mw ON w.Walk_ID = mw.Walk_ID
          JOIN mechanic_credentials m ON mw.Mech_ID = m.Mech_ID
          JOIN car_services cs ON w.Service_ID = cs.Service_ID
          WHERE w.Walk_ID = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $walk_id);
$stmt->execute();
$res = $stmt->get_result();
$walkin = $res->fetch_object();

if (isset($_POST['update_service'])) {
    $service_desc = $_POST['service_desc'];
    $location = 'Shop';
    $service_desc = trim($service_desc);
    $service_desc = preg_replace('/\s+/', ' ', $service_desc);
    $service_desc = preg_replace('/[^a-zA-Z0-9\s\.,\-\(\)\/]/', '', $service_desc);

    if (empty($service_desc)) {
        echo "Service description is invalid.";
        exit;
    }

    $date_released = date("Y-m-d H:i:s");
    $feedback = null;
    $view = 0;
    $query_insert_log = "INSERT INTO appointment_logs (Job_Order, Plate_Num, Car_Info, Vehicle_Owner, Service, Mechanic,
                        Date, Location, Feedback, View, Release_Date)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt_insert_log = $mysqli->prepare($query_insert_log);

    if ($stmt_insert_log === false) {
        die('Error preparing the statement: ' . $mysqli->error);
    }

    $stmt_insert_log->bind_param("isssssssiis", $walkin->Job_Order, $walkin->Plate_Num, $walkin->Vehicle_Info,
        $walkin->Vehicle_Owner, $service_desc, $walkin->Mechanics, $walkin->Date, $location,
        $feedback, $view, $date_released);

    if ($stmt_insert_log->execute()) {
        $stmt_insert_log->close();
    } else {
        die('Error executing the insert statement: ' . $stmt_insert_log->error);
    }

    $query_update = "UPDATE `walk-in` SET Status = 'Done' WHERE Walk_ID = ?";
    $stmt_update = $mysqli->prepare($query_update);
    $stmt_update->bind_param("i", $walk_id);
    $stmt_update->execute();
    $stmt_update->close();

    header("Location: admin-walkin.php?walk_id=" . $walk_id);
    exit;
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
                <h1 style="text-align: center;">Walk-In Appointment Details</h1>
                <form method="POST" action="admin-done-walkin.php?walk_id=<?php echo $walk_id; ?>">
                    <div class="form-group text-center">
                        <label><strong>Job Order:</strong></label>
                        <p style="font-size: 24px; font-weight: bold;"><?php echo 'po ' . htmlspecialchars($walkin->Job_Order); ?></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Plate Number:</strong></label>
                        <p><?php
                                $plate = $walkin->Plate_Num;
                                if (strlen($plate) == 6) {
                                    echo substr($plate, 0, 3) . ' ' . substr($plate, 3, 3);
                                } elseif (strlen($plate) == 7) {
                                    echo substr($plate, 0, 3) . ' ' . substr($plate, 3, 4);
                                } else {
                                    echo $plate;
                                }
                        ?></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Vehicle Info:</strong></label>
                        <p><?php echo htmlspecialchars($walkin->Vehicle_Info); ?></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Vehicle Owner:</strong></label>
                        <p><?php echo htmlspecialchars($walkin->Vehicle_Owner); ?></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Mechanic:</strong></label>
                        <p><?php echo htmlspecialchars($walkin->Mechanics); ?></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Date Submitted:</strong></label>
                        <p><?php echo htmlspecialchars($walkin->Date); ?></p>
                    </div>

                    <div class="form-group">
                        <label><strong>Service:</strong></label>
                        <textarea class="form-control" name="service_desc"><?php echo htmlspecialchars($walkin->Service_Desc); ?></textarea>
                    </div>

                    <input type="hidden" name="walk_id" value="<?php echo $walkin->Walk_ID; ?>">
                    <button type="submit" name="update_service" class="btn btn-primary">Update Service</button>
                </form>
            </div>

            <?php include("vendor/inc/footer.php"); ?>
        </div>
    </div>

    <!-- Logout Modal-->
    <?php include('vendor/inc/logoutModal.php'); ?>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/js/sb-admin.min.js"></script>
</body>
</html>
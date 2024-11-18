<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();

$appointment_id = $_GET['appointment_id'];
$query = "SELECT a.Job_Order, a.Date, a.Time, ci.Plate_Num, ci.Brand, ci.Model, ci.Year, ci.Fuel_Type,
                 CONCAT(co.F_Name, ' ', co.L_Name) AS Vehicle_Owner, GROUP_CONCAT(CONCAT(mc.F_Name, ' ', mc.L_Name) SEPARATOR ', ') AS Mechanics,
                 a.Location, cs.Service_Desc, a.Status, a.Appointment_ID
          FROM appointments a
          JOIN car_information ci ON a.Car_ID = ci.Car_ID
          JOIN car_owner_credentials co ON ci.CarOwner_ID = co.CarOwner_ID
          LEFT JOIN appointment_mechanic am ON a.Appointment_ID = am.Appointment_ID
          LEFT JOIN mechanic_credentials mc ON am.Mech_ID = mc.Mech_ID
          JOIN car_services cs ON a.Service_ID = cs.Service_ID
          WHERE a.Appointment_ID = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$res = $stmt->get_result();
$appointment = $res->fetch_object();

if (isset($_POST['update_service'])) {
    $service_desc = $_POST['service_desc'];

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
    $car_info = $appointment->Brand . ' ' . $appointment->Model . ' ' . $appointment->Year . ' ' . $appointment->Fuel_Type;

    $query_insert_log = "INSERT INTO appointment_logs (Job_Order, Plate_Num, Car_Info, Vehicle_Owner, Service, Mechanic,
                        Date, Location, Feedback, View, Release_Date)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt_insert_log = $mysqli->prepare($query_insert_log);

    if ($stmt_insert_log === false) {
        die('Error preparing the statement: ' . $mysqli->error);
    }

    $stmt_insert_log->bind_param("isssssssiis", $appointment->Job_Order, $appointment->Plate_Num, $car_info,
        $appointment->Vehicle_Owner, $service_desc, $appointment->Mechanics, $appointment->Date, $appointment->Location,
        $feedback, $view, $date_released);

    if ($stmt_insert_log->execute()) {
        $stmt_insert_log->close();
    } else {
        die('Error executing the insert statement: ' . $stmt_insert_log->error);
    }

    $query_update = "UPDATE appointments SET Status = 'Done' WHERE Appointment_ID = ?";
    $stmt_update = $mysqli->prepare($query_update);
    $stmt_update->bind_param("i", $appointment_id);
    $stmt_update->execute();
    $stmt_update->close();

    header("Location: admin-online.php?appointment_id=" . $appointment_id);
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
                <h1 style="text-align: center;">Appointment Details</h1>
                <form method="POST" action="admin-done-appointments.php?appointment_id=<?php echo $appointment_id; ?>">
                    <div class="form-group text-center">
                        <label><strong>Job Order:</strong></label>
                        <p style="font-size: 24px; font-weight: bold;"><?php echo 'po ' . htmlspecialchars($appointment->Job_Order); ?></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Plate Number:</strong></label>
                        <p><?php
                                $plate = $appointment->Plate_Num;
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
                        <label><strong>Car Info:</strong></label>
                        <p><?php echo htmlspecialchars($appointment->Brand); ?> <?php echo htmlspecialchars($appointment->Model); ?> <?php echo htmlspecialchars($appointment->Year); ?> <?php echo htmlspecialchars($appointment->Fuel_Type); ?></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Vehicle Owner:</strong></label>
                        <p><?php echo htmlspecialchars($appointment->Vehicle_Owner); ?></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Mechanic:</strong></label>
                        <p><?php echo htmlspecialchars($appointment->Mechanics); ?></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Date Submitted:</strong></label>
                        <p><?php echo htmlspecialchars($appointment->Date); ?></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Location:</strong></label>
                        <p><?php echo htmlspecialchars($appointment->Location); ?></p>
                    </div>

                    <div class="form-group">
                        <label><strong>Service:</strong></label>
                        <textarea class="form-control" name="service_desc"><?php echo htmlspecialchars($appointment->Service_Desc); ?></textarea>
                    </div>

                    <input type="hidden" name="appointment_id" value="<?php echo $appointment->Appointment_ID; ?>">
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
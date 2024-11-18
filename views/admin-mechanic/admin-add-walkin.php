<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

$err = '';
$succ = '';

if (isset($_POST['add_walk-in'])) {
    $vehicle_owner = mysqli_real_escape_string($mysqli, $_POST['w_name']);
    $plate_num = mysqli_real_escape_string($mysqli, $_POST['plate']);
    $vehicle_info = mysqli_real_escape_string($mysqli, $_POST['vehicle']);
    $service_id = mysqli_real_escape_string($mysqli, $_POST['service']);
    $mech_id = mysqli_real_escape_string($mysqli, $_POST['mech']);
    $phone_num = mysqli_real_escape_string($mysqli, $_POST['w_phone']);
    $status = "Pending";
    $date_submitted = date("Y-m-d H:i:s");

    $query = "SELECT JO_Value FROM job_order_sequence WHERE JO_ID = 1";
    $result = mysqli_query($mysqli, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $job_order = $row['JO_Value'];

        $update_query = "UPDATE job_order_sequence SET JO_Value = JO_Value + 1 WHERE JO_ID = 1";
        if (mysqli_query($mysqli, $update_query)) {
            $stmt = $mysqli->prepare("INSERT INTO `walk-in` (Job_Order, Vehicle_Owner, Plate_Num, Vehicle_Info, Service_ID, Phone_Num, Date, Status)
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('ssssisss', $job_order, $vehicle_owner, $plate_num, $vehicle_info, $service_id, $phone_num, $date_submitted, $status);

            if ($stmt->execute()) {
                $walk_in_id = $stmt->insert_id;

                $mw_stmt = $mysqli->prepare("INSERT INTO mechanic_walk (Walk_ID, Mech_ID) VALUES (?, ?)");
                $mw_stmt->bind_param('ii', $walk_in_id, $mech_id);

                if ($mw_stmt->execute()) {
                    $succ = "Walk-In appointment added successfully and assigned to mechanic!";
                } else {
                    $err = "Failed to assign the mechanic. Please try again.";
                }
            } else {
                $err = "Failed to add Walk-In appointment. Please try again.";
            }
        } else {
            $err = "Failed to update Job_Order sequence.";
        }
    } else {
        $err = "Failed to retrieve Job_Order sequence.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php'); ?>

<body id="page-top">
    <?php include("vendor/inc/nav.php"); ?>
    <div id="wrapper">
        <?php include("vendor/inc/sidebar.php"); ?>
        <div id="content-wrapper">
            <div class="container-fluid">
                <?php if ($succ) { ?>
                    <script>
                        setTimeout(function () {
                            swal("Success!", "<?php echo $succ; ?>", "success");
                        }, 100);
                    </script>
                <?php } ?>

                <?php if ($err) { ?>
                    <script>
                        setTimeout(function () {
                            swal("Failed!", "<?php echo $err; ?>", "error");
                        }, 100);
                    </script>
                <?php } ?>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Walk-In</a></li>
                    <li class="breadcrumb-item active">Add Walk-In</li>
                </ol>
                <hr>
                <div class="card">
                    <div class="card-header">Add Walk-In</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label for="w_name">Vehicle Owner</label>
                                <input type="text" required class="form-control" id="w_name" name="w_name"
                                       value="<?php echo htmlspecialchars($w_name ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="plate">Plate Number</label>
                                <input type="text" class="form-control" id="plate" name="plate"
                                       value="<?php echo htmlspecialchars($plate ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="vehicle">Vehicle Information</label>
                                <input type="text" class="form-control" id="vehicle" name="vehicle"
                                       value="<?php echo htmlspecialchars($vehicle ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="service">Service</label>
                                <select class="form-control" id="service" name="service" required>
                                    <option value="" disabled selected>Select a Service</option>
                                    <?php
                                    $query = "SELECT Service_ID, Service_Desc FROM car_services WHERE Status = '1'";
                                    $result = mysqli_query($mysqli, $query);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<option value="' . htmlspecialchars($row['Service_ID']) . '">' . htmlspecialchars($row['Service_Desc']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="mech">Mechanic</label>
                                <select class="form-control" id="mech" name="mech" required>
                                    <option value="" disabled selected>Select a Mechanic</option>
                                    <?php
                                    $query = "SELECT Mech_ID, CONCAT(F_Name, ' ', L_Name) AS Mechanic FROM mechanic_credentials";
                                    $result = mysqli_query($mysqli, $query);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<option value="' . htmlspecialchars($row['Mech_ID']) . '">' . htmlspecialchars($row['Mechanic']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="w_phone">Contact</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">+63</span>
                                    </div>
                                    <input type="text" class="form-control" id="w_phone" name="w_phone"
                                           value="<?php echo htmlspecialchars($w_phone ?? ''); ?>"
                                           pattern="[0-9]{10}"
                                           maxlength="10"
                                           required>
                                </div>
                            </div>
                            <button type="submit" name="add_walk-in" class="btn btn-primary">Add Walk-In</button>
                        </form>
                    </div>
                </div>
            <hr>
            <!-- Footer -->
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
    <script src="vendor/js/swal.js"></script>
    <script>
        // Function to sanitize the vehicle owner, vehicle info, and plate number inputs
        function sanitizeInput(input, type) {
            let sanitizedValue = input.value;

            if (type === 'vehicle_owner' || type === 'vehicle_info') {
                // Allow letters, numbers, period, hyphen, and spaces between words
                sanitizedValue = sanitizedValue.replace(/[^a-zA-Z0-9.-\s]/g, ''); // Allow only valid characters
                // Replace multiple spaces with a single space
                sanitizedValue = sanitizedValue.replace(/\s+/g, ' ');
                // Capitalize the first letter of each word
                sanitizedValue = sanitizedValue.replace(/\b\w/g, function(char) {
                    return char.toUpperCase();
                });
            } else if (type === 'plate_number') {
                // Plate number: Allow only letters and numbers, no spaces or special characters
                sanitizedValue = sanitizedValue.replace(/[^a-zA-Z0-9]/g, ''); // Only allow letters and numbers
                sanitizedValue = sanitizedValue.toUpperCase(); // Convert to uppercase
            }

            input.value = sanitizedValue;
        }

        // Attach event listeners to sanitize the fields as the user types
        document.getElementById('w_name').addEventListener('input', function() {
            sanitizeInput(this, 'vehicle_owner');
        });

        document.getElementById('vehicle').addEventListener('input', function() {
            sanitizeInput(this, 'vehicle_info');
        });

        document.getElementById('plate').addEventListener('input', function() {
            sanitizeInput(this, 'plate_number');
        });
    </script>

</body>
</html>
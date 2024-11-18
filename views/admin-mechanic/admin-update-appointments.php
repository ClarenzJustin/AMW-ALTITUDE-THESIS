<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

if (isset($_GET['appointment_id'])) {
    $appointment_id = $_GET['appointment_id'];
    $query = "SELECT a.Job_Order, a.Appointment_ID, a.Service_ID, am.AM_ID, am.Mech_ID, CONCAT(m.F_Name, ' ', m.L_Name) AS mechanic_name
              FROM appointments a
              LEFT JOIN appointment_mechanic am ON a.Appointment_ID = am.Appointment_ID
              LEFT JOIN mechanic_credentials m ON am.Mech_ID = m.Mech_ID
              WHERE a.Appointment_ID = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $mechanics = [];
    $appointment = null;
    while ($row = $result->fetch_assoc()) {
        if (!$appointment) {
            $appointment = $row;
        }
        $mechanics[] = $row;
    }
    $stmt->close();
}

if (isset($_POST['update'])) {
    $mechanic_ids = $_POST['mechanic'];
    if (count($mechanic_ids) !== count(array_unique($mechanic_ids))) {
        echo "<script>alert('Duplicate mechanics are not allowed.');</script>";
        exit();
    }
    $service_id = $_POST['service'];

    $query = "UPDATE appointments SET Service_ID = ? WHERE Appointment_ID = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ii", $service_id, $appointment_id);
    $stmt->execute();

    foreach ($mechanic_ids as $index => $mechanic_id) {
        if ($mechanic_id) {
            if (isset($mechanics[$index])) {
                $am_id = $mechanics[$index]['AM_ID'];
                $query = "UPDATE appointment_mechanic SET Mech_ID = ? WHERE AM_ID = ?";
                $stmt = $mysqli->prepare($query);
                $stmt->bind_param("ii", $mechanic_id, $am_id);
                $stmt->execute();
            } else {
                $query = "INSERT INTO appointment_mechanic (Appointment_ID, Mech_ID) VALUES (?, ?)";
                $stmt = $mysqli->prepare($query);
                $stmt->bind_param("ii", $appointment_id, $mechanic_id);
                $stmt->execute();
            }
        }
    }
    $selected_mechanic_ids = array_map(function($item) { return (int)$item; }, $mechanic_ids);
    $selected_mechanic_ids = implode(',', $selected_mechanic_ids);

    $query = "DELETE FROM appointment_mechanic WHERE Appointment_ID = ? AND Mech_ID NOT IN ($selected_mechanic_ids)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();

    header("Location: admin-online.php");
    exit();
}

$query = "SELECT COUNT(*) AS mechanic_count FROM mechanic_credentials";
$stmt = $mysqli->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$total_mechanics = $row['mechanic_count'];
$stmt->close();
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

                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="admin-online.php">Appointments</a>
                    </li>
                    <li class="breadcrumb-item active">Update Appointment</li>
                </ol>

                <div class="card mb-3">
                    <div class="card-header">
                        <i class="fas fa-edit"></i> Update Appointment
                    </div>
                    <div class="card-body">
                        <form action="admin-update-appointments.php?appointment_id=<?php echo $appointment_id; ?>" method="POST">
                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['Appointment_ID']; ?>">

                            <div class="form-group">
                                <label for="job_order" style="display: block; text-align: center; font-size: 1.2em;"><?php echo 'Job Order'; ?></label>
                                <p id="job_order" style="text-align: center; font-size: 2em;"><?php echo 'po ' . $appointment['Job_Order']; ?></p>
                            </div>

                            <div class="form-group" id="mechanic-container">
                                <label for="mechanic">Mechanic/s</label>
                                <?php foreach ($mechanics as $index => $mechanic): ?>
                                    <div class="input-group mechanic-dropdown" id="mechanic-<?php echo $mechanic['AM_ID']; ?>" style="margin-bottom: 10px;">
                                        <select class="form-control" name="mechanic[]">
                                            <option value="">Select Mechanic</option>
                                            <?php
                                            $query = "SELECT Mech_ID, CONCAT(F_Name, ' ', L_Name) AS mechanic_name FROM mechanic_credentials";
                                            $stmt = $mysqli->prepare($query);
                                            $stmt->execute();
                                            $mechanicsList = $stmt->get_result();
                                            while ($row = $mechanicsList->fetch_object()) {
                                                $selected = ($row->Mech_ID == $mechanic['Mech_ID']) ? 'selected' : '';
                                                echo "<option value='{$row->Mech_ID}' {$selected}>{$row->mechanic_name}</option>";
                                            }
                                            ?>
                                        </select>
                                        <div class="input-group-append">
                                            <?php if ($index > 0): ?>
                                                <button type="button" class="btn btn-danger btn-sm delete-mechanic" data-am-id="<?php echo $mechanic['AM_ID']; ?>">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" id="add-mechanic" class="btn btn-secondary mb-3">Add Mechanic</button>

                            <div class="form-group">
                                <label for="service">Service</label>
                                <select class="form-control" id="service" name="service">
                                    <?php
                                    $query = "SELECT Service_ID, Service_Desc FROM car_services WHERE Status = '1'";
                                    $stmt = $mysqli->prepare($query);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    while ($service = $result->fetch_object()) {
                                        $selected = ($service->Service_ID == $appointment['Service_ID']) ? 'selected' : '';
                                        echo "<option value='{$service->Service_ID}' {$selected}>{$service->Service_Desc}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" name="update" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php include("vendor/inc/footer.php"); ?>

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
    <script>
        var maxMechanics = <?php echo $total_mechanics; ?>;
    </script>
    <script>
        document.getElementById('add-mechanic').addEventListener('click', function() {
            var container = document.getElementById('mechanic-container');
            var currentMechanicCount = container.querySelectorAll('.mechanic-dropdown').length;

            if (currentMechanicCount >= maxMechanics) {
                alert('All Mechanics are Assigned to this Appointment');
                return;
            }

            var newDiv = document.createElement('div');
            newDiv.classList.add('input-group', 'mechanic-dropdown');
            newDiv.style.marginBottom = '10px';
            newDiv.innerHTML = `
                <select class="form-control" name="mechanic[]">
                    <option value="">Select Mechanic</option>
                    <?php
                    $query = "SELECT Mech_ID, CONCAT(F_Name, ' ', L_Name) AS mechanic_name FROM mechanic_credentials";
                    $stmt = $mysqli->prepare($query);
                    $stmt->execute();
                    $mechanicsList = $stmt->get_result();
                    while ($row = $mechanicsList->fetch_object()) {
                        echo "<option value='{$row->Mech_ID}'>{$row->mechanic_name}</option>";
                    }
                    ?>
                </select>
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger btn-sm delete-mechanic">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            container.appendChild(newDiv);

            newDiv.querySelector('select').addEventListener('change', function() {
                var selectedMechanics = [];
                var mechanicSelects = container.querySelectorAll('select[name="mechanic[]"]');

                mechanicSelects.forEach(function(select) {
                    if (select.value) {
                        selectedMechanics.push(select.value);
                    }
                });

                var currentSelectValue = this.value;
                if (selectedMechanics.filter(mechanic => mechanic === currentSelectValue).length > 1) {
                    alert('This mechanic is already selected.');
                    this.value = "";
                }
            });
        });
        document.getElementById('mechanic-container').addEventListener('click', function(e) {
            if (e.target && e.target.matches('.delete-mechanic')) {
                var mechanicDiv = e.target.closest('.mechanic-dropdown');
                mechanicDiv.remove();
            }
        });
    </script>
</body>
</html>
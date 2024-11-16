<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();

if (!isset($_GET['a_id'])) {
    $_SESSION['msg'] = "No appointment selected for update.";
    header("Location: admin-manage-appointments.php");
    exit();
}

$a_id = $_GET['a_id'];
$source = $_GET['source'];

$isAppointment = ($source === 'appointments');

if ($isAppointment) {
    $query = "SELECT CONCAT(co.F_Name, ' ', co.L_Name) AS Vehicle_Owner,
                     a.Service_ID, a.Car_ID, am.Mech_ID
              FROM appointments a
              JOIN car_information ci ON a.Car_ID = ci.Car_ID
              JOIN car_owner_credentials co ON ci.CarOwner_ID = co.CarOwner_ID
              LEFT JOIN appointment_mechanic am ON a.Appointment_ID = am.Appointment_ID
              WHERE a.Appointment_ID = ?";
} else {
    $query = "SELECT Vehicle_Owner, Service_ID, mw.Mech_ID
              FROM `walk-in` w
              LEFT JOIN mechanic_walk mw ON w.Walk_ID = mw.Walk_ID
              WHERE w.Walk_ID = ?";
}

$stmt = $mysqli->prepare($query);
$stmt->bind_param('i', $a_id);
$stmt->execute();
$result = $stmt->get_result();
$appointment = $result->fetch_assoc();

if (!$appointment) {
    $_SESSION['msg'] = "Appointment or Walk-in not found.";
    header("Location: admin-manage-appointments.php");
    exit();
}

$mechanics_query = "SELECT Mech_ID, CONCAT(F_Name, ' ', L_Name) AS Full_Name FROM mechanic_credentials";
$mechanics = $mysqli->query($mechanics_query);

$services_query = "SELECT Service_ID, Service_Desc FROM car_services WHERE Status = '1'";
$services = $mysqli->query($services_query);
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
                        <a href="admin-manage-appointments.php">Manage Appointments</a>
                    </li>
                    <li class="breadcrumb-item active">Update Appointment</li>
                </ol>

                <div class="card mb-3">
                    <div class="card-header">
                        <i class="fas fa-edit"></i> Update Appointment
                    </div>
                    <div class="card-body">
                        <form action="admin-process-update-appointment.php" method="POST">
                            <div class="form-group">
                                <label for="vehicle_owner">Vehicle Owner</label>
                                <input type="text" class="form-control" id="vehicle_owner" value="<?php echo htmlspecialchars($appointment['Vehicle_Owner']); ?>" readonly>
                            </div>

                            <div id="mechanics-container">
                                <div class="form-group">
                                    <label for="mechanic">Mechanic</label>
                                    <select name="mechanic[]" id="mechanic" class="form-control" required>
                                        <option value="">Select Mechanic</option>
                                        <?php while ($row = $mechanics->fetch_assoc()): ?>
                                            <option value="<?php echo $row['Mech_ID']; ?>" <?php echo ($appointment['Mech_ID'] == $row['Mech_ID']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($row['Full_Name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <button type="button" id="add-mechanic-btn" class="btn btn-secondary">Add Mechanic</button>

                            <div class="form-group mt-3">
                                <label for="service">Service</label>
                                <select name="service" id="service" class="form-control" required>
                                    <option value="">Select Service</option>
                                    <?php while ($row = $services->fetch_assoc()): ?>
                                        <option value="<?php echo $row['Service_ID']; ?>" <?php echo $appointment['Service_ID'] == $row['Service_ID'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($row['Service_Desc']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <input type="hidden" name="a_id" value="<?php echo $a_id; ?>">
                            <input type="hidden" name="source" value="<?php echo $isAppointment ? 'appointments' : 'walk-in'; ?>">
                            <button type="submit" class="btn btn-primary">Update Appointment</button>
                        </form>
                    </div>
                </div>
            </div>

            <?php include("vendor/inc/footer.php"); ?>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <script>
        // Add mechanic dropdown dynamically
        document.getElementById('add-mechanic-btn').addEventListener('click', function() {
            const mechanicsContainer = document.getElementById('mechanics-container');

            // Create a new mechanic dropdown
            const newMechanicDiv = document.createElement('div');
            newMechanicDiv.className = 'form-group';
            newMechanicDiv.innerHTML = `
                <label for="mechanic">Mechanic</label>
                <select name="mechanic[]" class="form-control" required>
                    <option value="">Select Mechanic</option>
                    <?php
                    $mechanics->data_seek(0); // Reset pointer to fetch mechanics again
                    while ($row = $mechanics->fetch_assoc()): ?>
                        <option value="<?php echo $row['Mech_ID']; ?>">
                            <?php echo htmlspecialchars($row['Full_Name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            `;

            mechanicsContainer.appendChild(newMechanicDiv);
        });
    </script>
</body>
</html>
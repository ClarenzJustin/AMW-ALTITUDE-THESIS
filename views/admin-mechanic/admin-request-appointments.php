<?php
session_start();
include('vendor/inc/config.php');

if (isset($_POST['approve_booking'])) {
    $appointment_id = $_POST['appointment_id'];
    $mechanic_name = $_POST['mechanic'];
    $estimated_date = $_POST['estimated_date'];
    $estimated_time = $_POST['estimated_time'];

    $mysqli->begin_transaction();
    try {
        $jo_query = "SELECT JO_Value FROM job_order_sequence LIMIT 1";
        $jo_result = $mysqli->query($jo_query);
        $jo_value = $jo_result->fetch_object()->JO_Value;

        $new_jo_value = $jo_value + 1;
        $update_jo_query = "UPDATE job_order_sequence SET JO_Value = ?";
        $stmt = $mysqli->prepare($update_jo_query);
        $stmt->bind_param('i', $new_jo_value);
        $stmt->execute();

        $update_appointment_query = " UPDATE appointments
                                      SET Job_Order = ?, Time = ?, Status = 'Accepted', Estimated_Date = ?
                                      WHERE Appointment_ID = ?";
        $stmt = $mysqli->prepare($update_appointment_query);
        $stmt->bind_param('issi', $jo_value, $estimated_time, $estimated_date, $appointment_id);
        $stmt->execute();

        $mechanic_query = "SELECT Mech_ID FROM mechanic_credentials WHERE CONCAT(F_Name, ' ', L_Name) = ?";
        $stmt = $mysqli->prepare($mechanic_query);
        $stmt->bind_param('s', $mechanic_name);
        $stmt->execute();
        $mechanic_result = $stmt->get_result();
        $mechanic_id = $mechanic_result->fetch_object()->Mech_ID;

        $insert_mechanic_query = "INSERT INTO appointment_mechanic (Appointment_ID, Mech_ID) VALUES (?, ?)";
        $stmt = $mysqli->prepare($insert_mechanic_query);
        $stmt->bind_param('ii', $appointment_id, $mechanic_id);
        $stmt->execute();

        $mysqli->commit();
        echo "Appointment approved successfully with Job Order #$jo_value";
    } catch (Exception $e) {
        $mysqli->rollback();
        echo "Failed to approve appointment: " . $e->getMessage();
    }
    exit;
}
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
                    <a href="#">Bookings</a>
                </li>
                <li class="breadcrumb-item active">Requests</li>
            </ol>

            <!--Bookings-->
            <div class="card mb-3">
                <div class="card-header">
                    <i class="fas fa-table"></i> Bookings
                </div>
                <div class="card-body">
                    <!-- Sorting Dropdown -->
                    <div class="form-group">
                        <label for="sortOption">Sort Bookings:</label>
                        <select class="form-control" id="sortOption">
                            <option value="asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'asc') ? 'selected' : ''; ?>>First to Request</option>
                            <option value="desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'desc') ? 'selected' : ''; ?>>Last to Request</option>
                        </select>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                            <tr>
                                <th>Car Owner</th>
                                <th>Vehicle</th>
                                <th>Date</th>
                                <th>Service</th>
                                <th>Location</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody id="bookingTableBody">
                            <?php
                            $sortOrder = 'ASC';
                            if (isset($_GET['sort']) && $_GET['sort'] == 'desc') {
                                $sortOrder = 'DESC';
                            }

                            $ret = "SELECT CONCAT(co.F_Name, ' ', co.L_Name) AS Car_Owner,
                                           CONCAT(ci.Brand, ' ', ci.Model, ' ', ci.Year, ' ', ci.Fuel_Type) AS Vehicle,
                                           a.Date, cs.Service_Desc AS Service, a.Appointment_ID, a.Location
                                        FROM appointments a
                                        JOIN car_information ci ON a.Car_ID = ci.Car_ID
                                        JOIN car_owner_credentials co ON ci.CarOwner_ID = co.CarOwner_ID
                                        JOIN car_services cs ON a.Service_ID = cs.Service_ID
                                        WHERE a.Status = 'Requested' ORDER BY a.Appointment_ID $sortOrder";
                            $stmt = $mysqli->prepare($ret);
                            $stmt->execute();
                            $res = $stmt->get_result();
                            $cnt = 1;
                            while ($row = $res->fetch_object()) {
                                ?>
                                <tr id="booking-<?php echo $row->Appointment_ID; ?>">
                                    <td><?php echo $row->Car_Owner; ?></td>
                                    <td><?php echo $row->Vehicle; ?></td>
                                    <td><?php echo $row->Date; ?></td>
                                    <td><?php echo $row->Service; ?></td>
                                    <td><?php echo $row->Location; ?></td>
                                    <td>
                                        <button class="btn btn-success approve-btn" data-toggle="modal" data-target="#mechanicModal" data-appointment-id="<?php echo $row->Appointment_ID; ?>">
                                            <i class="fa fa-check"></i> Approve
                                        </button>
                                        <button class="btn btn-danger reject-btn" data-toggle="modal" data-target="#rejectModal" data-appointment-id="<?php echo $row->Appointment_ID; ?>">
                                            <i class="fa fa-trash"></i> Reject
                                        </button>
                                    </td>
                                </tr>
                                <?php $cnt = $cnt + 1;
                            } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer small text-muted">
                    <?php
                    date_default_timezone_set("Africa/Nairobi");
                    echo "The time is " . date("h:i:sa");
                    ?>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->

        <div class="modal fade" id="mechanicModal" tabindex="-1" role="dialog" aria-labelledby="mechanicModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="mechanicModalLabel">Select Mechanic & Estimate Completion Date</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <form id="approve-form">
                            <input type="hidden" id="appointment_id" name="appointment_id">
                            <div class="form-group">
                                <label for="mechanic">Select Mechanic</label>
                                <select class="form-control" id="mechanic" name="mechanic">
                                    <option value="" disabled selected>Select Mechanic</option>
                                    <?php
                                    $query = "SELECT F_Name, L_Name, Specialty FROM mechanic_credentials";
                                    $stmt = $mysqli->prepare($query);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    while ($mechanic = $result->fetch_object()) {
                                        $fullName = "{$mechanic->F_Name} {$mechanic->L_Name}";
                                        echo "<option value='{$fullName}'>{$fullName} - {$mechanic->Specialty}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="estimated_time">Select Time</label>
                                <select class="form-control" id="estimated_time" name="estimated_time" required>
                                    <option value="" disabled selected>Set Time</option>
                                    <option value="08:00 AM">08:00</option>
                                    <option value="09:00 AM">09:00</option>
                                    <option value="10:00 AM">10:00</option>
                                    <option value="11:00 AM">11:00</option>
                                    <option value="01:00 PM">13:00</option>
                                    <option value="02:00 PM">14:00</option>
                                    <option value="03:00 PM">15:00</option>
                                    <option value="04:00 PM">16:00</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="estimated_date">Estimated Time to Be Finished</label>
                                <input type="date" class="form-control" id="estimated_date" name="estimated_date" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Approve Booking</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Reject Confirmation Modal -->
        <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rejectModalLabel">Are you sure you want to reject this booking?</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Once you reject the booking, it cannot be undone.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" id="confirmReject" class="btn btn-danger">Reject Booking</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- /.content-wrapper -->
</div>

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<?php include('vendor/inc/footer.php'); ?>

<!-- Logout Modal-->
<?php include('vendor/inc/logoutModal.php');?>

<!-- Bootstrap and jQuery -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="vendor/js/chart.js/Chart.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="vendor/js/sb-admin.min.js"></script>
<script src="vendor/js/demo/chart-area-demo.js"></script>
<script src=vendor/js/book-admin.js></script>

<script>
    $('#approve-form').on('submit', function (e) {
        e.preventDefault();
        var appointment_id = $('#appointment_id').val();
        var mechanic = $('#mechanic').val();
        var estimated_date = $('#estimated_date').val();

        $.ajax({
            url: 'admin-manage-appointments.php',
            method: 'POST',
            data: {
                approve_booking: true,
                appointment_id: appointment_id,
                mechanic: mechanic,
                estimated_date: estimated_date
            },
            success: function(response) {
                alert(response);
                location.reload();
            }
        });
    });
    $('.reject-btn').on('click', function () {
        var appointment_id = $(this).data('appointment-id');
        $('#rejectModal').data('appointment-id', appointment_id);
    });
    $('#confirmReject').on('click', function () {
        var appointment_id = $('#rejectModal').data('appointment-id');

        $.ajax({
            url: 'admin-manage-appointments.php',
            method: 'POST',
            data: {
                reject_booking: true,
                appointment_id: appointment_id
            },
            success: function(response) {
                alert(response);
                location.reload();
            }
        });
    });
    $('#sortOption').on('change', function () {
        var sort = $(this).val();
        window.location.href = 'admin-manage-appointments.php?sort=' + sort;
    });
</script>
</body>
</html>
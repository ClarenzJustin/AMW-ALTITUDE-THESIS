<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['a_id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
<link rel="icon" href="favicon.ico" type="image/x-icon">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Vehicle Booking System Transport Saccos, Matatu Industry">
  <meta name="author" content="MartDevelopers">

  <title>Altitude-Admin</title>

  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="vendor/datatables/dataTables.bootstrap4.css" rel="stylesheet">
  <link href="vendor/css/sb-admin.css" rel="stylesheet">

</head>

<body id="page-top">
 <!--Start Navigation Bar-->
  <?php include("vendor/inc/nav.php");?>
  <!--Navigation Bar-->

  <div id="wrapper">

    <!-- Sidebar -->
    <?php include("vendor/inc/sidebar.php");?>
    <!--End Sidebar-->
    <div id="content-wrapper">

      <div class="container-fluid">

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Dashboard</a>
          </li>
          <li class="breadcrumb-item active">Overview</li>
        </ol>

       <!-- Icon Cards-->
       <div class="row justify-content-between">
  <!-- Customers (Left) -->
  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="card text-white bg-danger o-hidden h-100">
      <div class="card-body">
        <div class="card-body-icon">
          <i class="fas fa-fw fa-users"></i>
        </div>
        <?php
          $result = "SELECT count(*) FROM accounts where acc_type = 'CarOwner'";
          $stmt = $mysqli->prepare($result);
          $stmt->execute();
          $stmt->bind_result($user);
          $stmt->fetch();
          $stmt->close();
        ?>
        <div class="mr-5"><span class="badge badge-danger"><?php echo $user;?></span> Users</div>
      </div>
      <a class="card-footer text-white clearfix small z-1" href="admin-view-user.php">
        <span class="float-left">View Details</span>
        <span class="float-right">
          <i class="fas fa-angle-right"></i>
        </span>
      </a>
    </div>
  </div>

  <!-- Mechanics (Center) -->
  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="card text-white bg-danger o-hidden h-100">
      <div class="card-body">
        <div class="card-body-icon">
          <i class="fas fa-fw fa-wrench"></i>
        </div>
        <?php
          $result = "SELECT count(*) FROM accounts where acc_type = 'Mechanic'";
          $stmt = $mysqli->prepare($result);
          $stmt->execute();
          $stmt->bind_result($driver);
          $stmt->fetch();
          $stmt->close();
        ?>
        <div class="mr-5"><span class="badge badge-danger"><?php echo $driver;?></span> Mechanics</div>
      </div>
      <a class="card-footer text-white clearfix small z-1" href="admin-view-mechanics.php">
        <span class="float-left">View Details</span>
        <span class="float-right">
          <i class="fas fa-angle-right"></i>
        </span>
      </a>
    </div>
  </div>

  <!-- Services (Right) -->
  <div class="col-xl-3 col-sm-6 mb-3">
    <div class="card text-white bg-danger o-hidden h-100">
      <div class="card-body">
        <div class="card-body-icon">
          <i class="fas fa-fw fa-car"></i>
        </div>
        <?php
          $result = "SELECT count(*) FROM car_information";
          $stmt = $mysqli->prepare($result);
          $stmt->execute();
          $stmt->bind_result($vehicle);
          $stmt->fetch();
          $stmt->close();
        ?>
        <div class="mr-5"><span class="badge badge-danger"><?php echo $vehicle;?></span> Vehicles</div>
      </div>
      <a class="card-footer text-white clearfix small z-1" href="admin-view-vehicle.php">
        <span class="float-left">View Details</span>
        <span class="float-right">
          <i class="fas fa-angle-right"></i>
        </span>
      </a>
    </div>
  </div>
</div>

        <!--Bookings-->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Bookings</div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>#</th>
                      <th>Car Owner</th>
                      <th>Date</th>
                      <th>Time</th>
                      <th>Mechanic</th>
                      <th>Service</th>
                      <th>Location</th>
                      <th>Status</th>
                  </tr>
                </thead>

               <!-- <tbody>
                <?php
                  $ret = "SELECT CONCAT(co.F_Name, ' ', co.L_Name) AS Car_Owner,
                      a.Date, a.Time, CONCAT(m.F_Name, ' ', m.L_Name) AS Mechanic,
                      cs.Service_Desc AS Service, a.Status, a.Location
                      FROM appointments a
                      JOIN car_information ci ON a.Car_ID = ci.Car_ID
                      JOIN car_owner_credentials co ON ci.CarOwner_ID = co.CarOwner_ID
                      JOIN mechanic_credentials m ON a.Mech_ID = m.Mech_ID
                      JOIN car_services cs ON a.Service_ID = cs.Service_ID
                      WHERE a.Status = 'Pending'";
                  $stmt = $mysqli->prepare($ret);
                  $stmt->execute();
                  $res = $stmt->get_result();
                  $cnt = 1;
                  while ($row = $res->fetch_object()) {
                ?>
                  <tr>
                    <td><?php echo $cnt; ?></td>
                    <td><?php echo $row->Car_Owner; ?></td>
                    <td><?php echo $row->Date; ?></td>
                    <td><?php echo $row->Time; ?></td>
                    <td><?php echo $row->Mechanic; ?></td>
                    <td><?php echo $row->Service; ?></td>
                    <td><?php echo $row->Location; ?></td>
                    <td>
                      <?php
                        if ($row->Status == "Pending") {
                          echo '<span class="badge badge-warning">'.$row->Status.'</span>';
                        } else {
                          echo '<span class="badge badge-success">'.$row->Status.'</span>';
                        }
                      ?>
                    </td>
                  </tr>
                <?php
                    $cnt++;
                  }
                ?>

                </tbody>
                -->
              </table>
            </div>
          </div>
          <div class="card-footer small text-muted"></div>
        </div>
        
      </div>
      <!-- /.container-fluid -->

      <!-- Sticky Footer -->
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

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="vendor/chart.js/Chart.min.js"></script>
  <script src="vendor/datatables/jquery.dataTables.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.js"></script>
  <script src="vendor/js/sb-admin.min.js"></script>
  <script src="vendor/js/demo/datatables-demo.js"></script>
  <script src="vendor/js/demo/chart-area-demo.js"></script>

</body>
</html>
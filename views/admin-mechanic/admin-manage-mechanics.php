<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid=$_SESSION['a_id'];
?>
<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php');?>

<body id="page-top">

 <?php include("vendor/inc/nav.php");?>

  <div id="wrapper">

    <!-- Sidebar -->
    <?php include('vendor/inc/sidebar.php');?>

    <div id="content-wrapper">

      <div class="container-fluid">

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Mechanics</a>
          </li>
          <li class="breadcrumb-item active">Manage Mechanics</li>
        </ol>

        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-users"></i>
            Mechanics</div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Specialty</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <?php
                    $ret="SELECT * FROM mechanic_credentials ORDER BY RAND() LIMIT 1000";
                    $stmt= $mysqli->prepare($ret);
                    $stmt->execute();
                    $res=$stmt->get_result();
                    $cnt=1;
                    while($row=$res->fetch_object())
                {
                ?>
                <tbody>
                  <tr>
                    <td><?php echo htmlspecialchars ($row->F_Name);?> <?php echo htmlspecialchars ($row->L_Name);?></td>
                    <td><?php
                            $phone = htmlspecialchars($row->Phone_Number);
                            echo '(+63) ' . htmlspecialchars(substr($phone, 0, 3)) . ' ' . htmlspecialchars(substr($phone, 3, 3)) . ' ' . htmlspecialchars(substr($phone, 6, 4));
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars ($row->Address);?></td>
                    <td><?php echo htmlspecialchars ($row->Specialty);?></td>
                    <td>
                      <a href="admin-update-mechanic.php?u_id=<?php echo $row->Mech_ID;?>" class="badge badge-success"><i class="fa fa-user-edit"></i> Update</a>
                      <a href="admin-manage-mechanics.php?del=<?php echo $row->Mech_ID;?>" class="badge badge-danger"><i class="fa fa-trash"></i> Delete</a>
                    </td>
                  </tr>
                </tbody>
                <?php $cnt = $cnt+1; }?>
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

</body>
</html>
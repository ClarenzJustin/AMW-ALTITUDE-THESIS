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
            <a href="#">Analytics</a>
          </li>
          <li class="breadcrumb-item active">View</li>
        </ol>

        <!--Analytics Overview-->
        <div class="row mb-4">
            <div class="col-xl-6 col-md-6 mb-4"><div class="card border-left-primary shadow h-100 py-5 text-center"><div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Registered Users</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php
                                        // Query to get total number of users
                                        $result = mysqli_query($mysqli, "SELECT COUNT(CarOwner_ID) as total_users FROM car_owner_credentials");
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['total_users'];
                                    ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-4x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-md-6 mb-4"><div class="card border-left-success shadow h-100 py-5 text-center"><div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Appointments</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php
                                        // Query to get total number of appointments
                                        $result = mysqli_query($mysqli, "SELECT COUNT(Appointment_ID) as total_appointments FROM appointments");
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['total_appointments'];
                                    ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar-check fa-4x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-xl-4 col-md-12 mb-4"><div class="card border-left-info shadow h-100 py-5 text-center">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Total Estimates</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php
                                        // Query to get total estimates
                                        $result = mysqli_query($mysqli, "SELECT COUNT(Estimate_ID) as total_estimates FROM estimates");
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['total_estimates'];
                                    ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calculator fa-4x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-12 mb-4"><div class="card border-left-warning shadow h-100 py-5 text-center">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Total Mechanics</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php
                                        // Query to get total mechanics
                                        $result = mysqli_query($mysqli, "SELECT COUNT(Mech_ID) as total_mechanics FROM mechanic_credentials");
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['total_mechanics'];
                                    ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-wrench fa-4x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-12 mb-4"><div class="card border-left-dark shadow h-100 py-5 text-center">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                    Total Feedbacks</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php
                                        // Query to get total feedbacks
                                        $result = mysqli_query($mysqli, "SELECT COUNT(Feedback) as total_feedbacks FROM appointments");
                                        $row = mysqli_fetch_assoc($result);
                                        echo $row['total_feedbacks'];
                                    ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-comments fa-4x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mb-4">
            <button class="btn btn-primary" onclick="downloadAnalyticsData()">Download Auto Generated Report</button>
        </div>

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

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
      window.onload = function() {
          document.querySelector('.btn-primary').addEventListener('click', downloadAnalyticsData);
      };

      function downloadAnalyticsData() {
          const { jsPDF } = window.jspdf;
          const doc = new jsPDF();

          // Ensure the autoTable plugin is loaded
          if (typeof doc.autoTable !== "function") {
              alert("autoTable plugin not loaded. Please check the script import.");
              return;
          }

          doc.setFontSize(16);
          doc.text("Analytics Data", 10, 10);
          let yOffset = 20;
          doc.setFontSize(12);

          // Appointments Table
          doc.text("Appointments:", 10, yOffset);
          yOffset += 10;
          const appointments = <?php
              $result = mysqli_query($mysqli, "SELECT a.Date, a.Time, a.Type, cs.Service_Desc, ci.Brand, ci.Model, ci.Year, ci.Plate_Num, ci.Fuel_Type, a.Estimated_Date FROM appointments a JOIN car_services cs ON a.Service_ID = cs.Service_ID JOIN car_information ci ON a.Car_ID = ci.Car_ID");
              $rows = [];
              while ($row = mysqli_fetch_assoc($result)) {
                  $rows[] = $row;
              }
              echo json_encode($rows);
          ?>;
          if (appointments.length > 0) {
              doc.autoTable({
                  head: [['Date', 'Time', 'Type', 'Service Description', 'Car Brand', 'Car Model', 'Year', 'Plate Number', 'Fuel Type', 'Estimated Date']],
                  body: appointments.map(appointment => [
                      appointment.Date,
                      appointment.Time,
                      appointment.Type,
                      appointment.Service_Desc,
                      appointment.Brand,
                      appointment.Model,
                      appointment.Year,
                      appointment.Plate_Num,
                      appointment.Fuel_Type,
                      appointment.Estimated_Date
                  ]),
                  startY: yOffset
              });
              yOffset = doc.lastAutoTable.finalY + 10;
          } else {
              doc.text("No Appointments Data Available", 10, yOffset);
              yOffset += 10;
          }

          // Mechanics Table
          doc.text("Mechanics:", 10, yOffset);
          yOffset += 10;
          const mechanics = <?php
              $result = mysqli_query($mysqli, "SELECT F_Name, L_Name, Specialty FROM mechanic_credentials");
              $rows = [];
              while ($row = mysqli_fetch_assoc($result)) {
                  $rows[] = $row;
              }
              echo json_encode($rows);
          ?>;
          if (mechanics.length > 0) {
              doc.autoTable({
                  head: [['First Name', 'Last Name', 'Specialty']],
                  body: mechanics.map(mechanic => [
                      mechanic.F_Name,
                      mechanic.L_Name,
                      mechanic.Specialty
                  ]),
                  startY: yOffset
              });
              yOffset = doc.lastAutoTable.finalY + 10;
          } else {
              doc.text("No Mechanics Data Available", 10, yOffset);
              yOffset += 10;
          }

          // Feedbacks Table
          doc.text("Feedbacks:", 10, yOffset);
          yOffset += 10;
          const feedbacks = <?php
              $result = mysqli_query($mysqli, "SELECT a.Feedback, cs.Service_Desc FROM appointments a JOIN car_services cs ON a.Service_ID = cs.Service_ID WHERE a.Feedback IS NOT NULL");
              $rows = [];
              while ($row = mysqli_fetch_assoc($result)) {
                  $rows[] = $row;
              }
              echo json_encode($rows);
          ?>;
          if (feedbacks.length > 0) {
              doc.autoTable({
                  head: [['Feedback', 'Service Description']],
                  body: feedbacks.map(feedback => [
                      feedback.Feedback,
                      feedback.Service_Desc
                  ]),
                  startY: yOffset
              });
              yOffset = doc.lastAutoTable.finalY + 10;
          } else {
              doc.text("No Feedbacks Data Available", 10, yOffset);
              yOffset += 10;
          }

          // Car Brand Bar Chart
          doc.text("Car Brand Distribution:", 10, yOffset);
          yOffset += 10;
          const carBrands = <?php
              $result = mysqli_query($mysqli, "SELECT ci.Brand, COUNT(ci.Brand) as brand_count FROM car_information ci JOIN appointments a ON ci.Car_ID = a.Car_ID GROUP BY ci.Brand");
              $rows = [];
              while ($row = mysqli_fetch_assoc($result)) {
                  $rows[] = $row;
              }
              echo json_encode($rows);
          ?>;
          if (carBrands.length > 0) {
              const brandLabels = carBrands.map(brand => brand.Brand);
              const brandCounts = carBrands.map(brand => brand.brand_count);

              const canvas = document.createElement('canvas');
              canvas.id = 'carBrandChart';
              document.body.appendChild(canvas);
              const ctx = canvas.getContext('2d');
              new Chart(ctx, {
                  type: 'bar',
                  data: {
                      labels: brandLabels,
                      datasets: [{
                          label: 'Number of Cars',
                          data: brandCounts,
                          backgroundColor: 'rgba(75, 192, 192, 0.2)',
                          borderColor: 'rgba(75, 192, 192, 1)',
                          borderWidth: 1
                      }]
                  },
                  options: {
                      responsive: false,
                      scales: {
                          y: {
                              beginAtZero: true
                          }
                      }
                  }
              });

              const imageData = canvas.toDataURL('image/png');
              doc.addImage(imageData, 'PNG', 10, yOffset, 180, 80);
              yOffset += 90;
              document.body.removeChild(canvas);
          } else {
              doc.text("No Car Brand Data Available", 10, yOffset);
              yOffset += 10;
          }

          // Year of Cars Bar Chart
          doc.text("Year of Cars Distribution:", 10, yOffset);
          yOffset += 10;
          const carYears = <?php
              $result = mysqli_query($mysqli, "SELECT ci.Year, COUNT(ci.Year) as year_count FROM car_information ci JOIN appointments a ON ci.Car_ID = a.Car_ID GROUP BY ci.Year");
              $rows = [];
              while ($row = mysqli_fetch_assoc($result)) {
                  $rows[] = $row;
              }
              echo json_encode($rows);
          ?>;
          if (carYears.length > 0) {
              const yearLabels = carYears.map(year => year.Year);
              const yearCounts = carYears.map(year => year.year_count);

              const yearCanvas = document.createElement('canvas');
              yearCanvas.id = 'carYearChart';
              document.body.appendChild(yearCanvas);
              const yearCtx = yearCanvas.getContext('2d');
              new Chart(yearCtx, {
                  type: 'bar',
                  data: {
                      labels: yearLabels,
                      datasets: [{
                          label: 'Number of Cars',
                          data: yearCounts,
                          backgroundColor: 'rgba(153, 102, 255, 0.2)',
                          borderColor: 'rgba(153, 102, 255, 1)',
                          borderWidth: 1
                      }]
                  },
                  options: {
                      responsive: false,
                      scales: {
                          y: {
                              beginAtZero: true
                          }
                      }
                  }
              });

              const yearImageData = yearCanvas.toDataURL('image/png');
              doc.addImage(yearImageData, 'PNG', 10, yOffset, 180, 80);
              yOffset += 90;
              document.body.removeChild(yearCanvas);
          } else {
              doc.text("No Year of Cars Data Available", 10, yOffset);
              yOffset += 10;
          }

          doc.save('analytics_data.pdf');
      }
  </script>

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
<?php
session_start();

require('core/db.php');

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    $updateStatusSQL = "UPDATE accounts  SET Status = 'Offline' WHERE Username = ?";
    $updateStatusStmt = $conn->prepare($updateStatusSQL);

    if ($updateStatusStmt) {
        $updateStatusStmt->bind_param("s", $username);
        $updateStatusStmt->execute();
        $updateStatusStmt->close();
    } else {
        die("Error preparing statement: " . $conn->error);
    }

    session_unset();
    session_destroy();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Altitude - Car Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/landing.css">
</head>
<body>

<section class="bg-primary py-3 py-md-5 py-xl-8" style="background-color: #1360B6; width: 100%; max-width: 1500px;">
    <div class="container">
      <div class="row gy-4 align-items-center">
        <div class="col-12 col-md-6 col-xl-7">
          <div class="d-flex justify-content-center text-bg-white" style="color: white;">
            <div class="col-12 col-xl-9 text-center">
              <img class="img-fluid rounded mb-4 fade-in logo" loading="lazy" src="./assets/images/Logo.png" width="245" height="80" alt="Altitude Car Services Logo">
              <hr class="border-primary-subtle mb-4">
              <h2 class="h1 mb-4 fade-in trusted">Your Trusted Car Services</h2>
              <p class="lead mb-5 fade-in trusted">We specialize in providing top-notch car services, ensuring your vehicle is always in peak condition for the road ahead.</p>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-xl-5">
          <div class="card border-0 rounded-4">
            <div class="card-body p-3 p-md-4 p-xl-5">
              <div class="row">
                <div class="col-12">
                  <div class="mb-4">
                    <h3>Sign in</h3>
                    <p>Don't have an account? <a href="views/register.php" class="button">Sign up</a></p>
                  </div>
                </div>
              </div>

              <?php if (isset($_SESSION['login_error'])): ?>
                <div class="alert alert-danger show" role="alert">
                  <?php echo $_SESSION['login_error']; ?>
                </div>
                <?php unset($_SESSION['login_error']); ?>
              <?php endif; ?>

              <form action="core/log.php" method="POST" class="fade-in form-section">
                <div class="row gy-3 overflow-hidden">
                  <div class="col-12">
                    <div class="form-floating mb-3">
                      <input type="text" class="form-control" name="userName" id="userName" placeholder="Username" required>
                      <label for="userName" class="form-label">Username</label>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-floating mb-3">
                      <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
                      <label for="password" class="form-label">Password</label>
                    </div>
                  </div>
                  <div class="col-12">
                  </div>
                  <div class="col-12">
                    <div class="d-grid">
                      <button class="btn btn-primary btn-lg" type="submit">Log in now</button>
                    </div>
                  </div>
                </div>
              </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      document.body.classList.add('loaded');

      setTimeout(function() {
        var card = document.querySelector('.card');
        if (card) {
          card.style.transform = 'translateX(0)';
          card.style.opacity = '1';
        }

        var alert = document.querySelector('.alert');
        if (alert) {
          alert.classList.add('show');
        }
      }, 100);
    });
  </script>
</body>
</html>
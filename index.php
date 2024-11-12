<?php
session_start();

require('core/db.php');

if (isset($_SESSION['username'])) {
  $username = $_SESSION['username'];

  $updateStatusSQL = "UPDATE accounts SET Status = 'Offline' Where Username = ?";
  $updateStatusStmt = $conn->prepare($updateStatusSQL);
  $updateStatusStmt->bind_param("s", $username);
  $updateStatusStmt->execute();
  $updateStatusStmt->close();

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
    <link rel="stylesheet" href="path-to-your-custom-stylesheet.css">
    <style>
      /* Apply background color to body */
      body {
          background-color: #1360B6 !important; /* Ensures the body background stays consistent */
          opacity: 0;
          transition: opacity 1s ease-in-out;
      }

      /* Fade-in effect when page loads */
      body.loaded {
          opacity: 1;
      }

      /* Ensure consistent background for the entire section */
      .bg-primary {
          background-color: #1360B6 !important; /* Same background color for the section */
      }

      /* Fade-in animation for elements with different delays */
      .fade-in {
          opacity: 0;
          animation: fadeInAnimation 1s forwards;
      }

      .logo {
          animation-delay: 0s; /* Logo appears first */
      }

      .trusted {
          animation-delay: 0.5s; /* "Your Trusted Car Services" appears second */
      }

      .form-section {
          animation-delay: 1s; /* Form appears third */
      }

      /* Keyframes for fade-in animation */
      @keyframes fadeInAnimation {
          0% {
              opacity: 0;
          }
          100% {
              opacity: 1;
          }
      }

      /* Card Animation - Slide in from the right */
      .card {
          transform: translateX(100%);
          opacity: 0;
          transition: transform 0.5s ease, opacity 0.5s ease;
      }

      body.loaded .card {
          transform: translateX(0);
          opacity: 1;
      }

      /* Form Input transition - Smooth focus effect */
      .form-control {
          transition: border-color 0.3s ease, box-shadow 0.3s ease;
      }

      .form-control:focus {
          border-color: #0056b3;
          box-shadow: 0 0 5px rgba(0, 86, 179, 0.5);
      }

      /* Button Hover transition */
      .btn-primary {
          transition: background-color 0.3s ease, transform 0.2s ease;
      }

      .btn-primary:hover {
          background-color: #0056b3;
          transform: translateY(-2px);
      }

      /* Fade-in error message */
      .alert {
          opacity: 0;
          transition: opacity 1s ease-in-out;
      }

      .alert.show {
          opacity: 1;
      }
      

      /* Hide trusted text and paragraph on mobile screens */
      @media (max-width: 767px) {
          .form-section {
              margin-bottom: 0;
              padding-bottom: 0;
          }

          .d-flex.gap-2.gap-md-4.flex-column.flex-md-row.justify-content-md-end.mt-4 {
              margin-top: 0;
          }

          .card-body {
              padding-bottom: 0;
          }

          .trusted {
              display: none; /* Hide 'Your Trusted Car Services' */
          }
      }
    </style>
</head>
<body>  <!-- Removed the 'loaded' class for now, it'll be added via JS -->

<section class="bg-primary py-3 py-md-5 py-xl-8" style="background-color: #1360B6;">

    <div class="container">
      <div class="row gy-4 align-items-center">
        <div class="col-12 col-md-6 col-xl-7">
        <div class="d-flex justify-content-center text-bg-white" style="color: white;">
            <div class="col-12 col-xl-9 text-center">
              <!-- Logo fades in first -->
              <img class="img-fluid rounded mb-4 fade-in logo" loading="lazy" src="./assets/images/Logo.png" width="245" height="80" alt="Altitude Car Services Logo">
              <hr class="border-primary-subtle mb-4">
              <!-- 'Your Trusted' fades in second and hides on mobile -->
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
              
              <!-- Show error message if login fails -->
              <?php if (isset($_SESSION['login_error'])): ?>
                <div class="alert alert-danger show" role="alert">
                  <?php echo $_SESSION['login_error']; ?>
                </div>
                <?php unset($_SESSION['login_error']); ?>
              <?php endif; ?>

              <!-- Login Form -->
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
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="remember_me" id="remember_me">
                      <label class="form-check-label text-secondary" for="remember_me">
                        Keep me logged in
                      </label>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="d-grid">
                      <button class="btn btn-primary btn-lg" type="submit">Log in now</button>
                    </div>
                  </div>
                </div>
              </form>
              <div class="row">
                <div class="col-12">
                  <div class="d-flex gap-2 gap-md-4 flex-column flex-md-row justify-content-md-end mt-4">
                    <a href="#!">Forgot password</a>
                  </div>
                </div>
              </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    // Ensure the page elements fade in after the page is fully loaded
    document.addEventListener('DOMContentLoaded', function () {
      // Add 'loaded' class to the body after the content is fully loaded
      document.body.classList.add('loaded');
      
      // Add a small delay before showing the card and error message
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
      }, 100);  // Delay by 100ms
    });
  </script>
</body>
</html>

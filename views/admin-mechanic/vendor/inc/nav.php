<nav class="navbar navbar-expand navbar-dark bg-primary static-top">

    <?php
    // Set timezone to the Philippines
    date_default_timezone_set('Asia/Manila');
    
    // Get the current hour
    $hour = date('H');

    // Determine the greeting based on the time of day
    if ($hour >= 5 && $hour < 12) {
        $greeting = "Good Morning, Admin!";
    } elseif ($hour >= 12 && $hour < 18) {
        $greeting = "Good Afternoon, Admin!";
    } else {
        $greeting = "Good Evening, Admin!";
    }
    ?>

    <a class="navbar-brand mr-1" href="admin-dashboard.php"><?php echo $greeting; ?></a>

    <button class="btn btn-link btn-sm text-white order-1 order-sm-0" id="sidebarToggle" href="#">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Navbar Search -->
    <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0">
        <!-- Search bar can go here if needed -->
    </form>

    <!-- Navbar -->
    <ul class="navbar-nav ml-auto ml-md-0">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-user-circle fa-fw"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="admin-update-profile.php">Profile</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">Logout</a>
            </div>
        </li>
    </ul>

</nav>

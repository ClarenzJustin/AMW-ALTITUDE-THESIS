<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>

<body class="admin-body">
    <div class="container">
        <form class="admin-form" id="adminForm" action="../core/adminlog.php" method="POST">
            <img src="../assets/images/Logo2.png" alt="Login Logo" class="login-logo">
            <input type="text" name="username" placeholder="First Name" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">LOG IN</button>
        </form>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>

<?php
session_start();

if (isset($_GET['redirect'])) {
    $_SESSION['redirect_to'] = $_GET['redirect'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <div class="container">
        <form class="login-form" id="loginForm" action="../core/log.php" method="POST">
            <img src="../assets/images/Logo2.png" alt="Login Logo" class="login-logo">
            <input type="text" id="userName" name="userName" placeholder="Username (Mobile number)" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <button type="submit">LOG IN</button>
        </form>
    </div>

    <script src="/assets/js/login.js"></script>
</body>
</html>

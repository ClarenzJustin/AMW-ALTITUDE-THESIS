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
<body class="login_body">
<div class="logo-container">
            <img src="../assets/images/Logo.png" alt="App Logo" class="logo">
            <h1> Welcome to Altitude</h1>
</div>
    <div class="container">
        <form class="login-form" id="loginForm" action="../core/log.php" method="POST">
        <h1>Log In</h1>
        <h6> Username </h6>
            <input type="text" id="userName" name="userName" placeholder="Username" required>
        <h6> Password </h6>    
            <input type="password" id="password" name="password" placeholder="Password" required>
            <button type="submit">LOG IN</button>
        </form>
    </div>

    <script src="/assets/js/login.js"></script>
</body>
</html>

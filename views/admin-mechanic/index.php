<?php
session_start();
include('vendor/inc/config.php');

if (isset($_POST['login'])) {
    $uname = $_POST['uname'];
    $pwd = $_POST['pwd'];

    $status_stmt = $mysqli->prepare("SELECT Status FROM accounts WHERE Username=?");
    if ($status_stmt) {
        $status_stmt->bind_param('s', $uname);
        $status_stmt->execute();
        $status_stmt->bind_result($status);
        $status_stmt->fetch();
        $status_stmt->close();

        if ($status === 'Online') {
            $error = "User already logged in";
        } else {
            $stmt = $mysqli->prepare("SELECT Acc_ID, Username, Password, Acc_Type FROM accounts WHERE Username=?");
            if ($stmt) {
                $stmt->bind_param('s', $uname);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows > 0) {
                    $stmt->bind_result($Acc_ID, $Username, $hashed_pwd, $Acc_Type);
                    $stmt->fetch();

                    if ($Acc_Type === 'CarOwner') {
                        // If the account is a CarOwner, show "Account Not Found" regardless of the password
                        $error = "Access Denied: Account Not Found";
                    } elseif (password_verify($pwd, $hashed_pwd)) {
                        $_SESSION['a_id'] = $Acc_ID;

                        $update_stmt = $mysqli->prepare("UPDATE accounts SET Status='Online' WHERE Acc_ID=?");
                        if ($update_stmt) {
                            $update_stmt->bind_param('i', $Acc_ID);
                            $update_stmt->execute();
                            $update_stmt->close();
                        }

                        if ($Acc_Type === 'Admin') {
                            header("location:admin-dashboard.php");
                        } elseif ($Acc_Type === 'Mechanic') {
                            header("location:mechanic/index.php");
                        }
                        exit();
                    } else {
                        $error = "Access Denied: Incorrect Password";
                    }
                } else {
                    $error = "Access Denied: Account Not Found";
                }
                $stmt->close();
            } else {
                $error = "Error in preparing SQL statement.";
            }
        }
    } else {
        $error = "Error in preparing SQL statement.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Altitude PWA">
    <meta name="author" content="AMW">

    <title>Altitude</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="vendor/css/sb-admin.css" rel="stylesheet">
    <style>
        body {
            background-color: white; /* Set background to white */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* Full screen height */
            margin: 0; /* Remove default margins */
        }
        .card-login {
            background-color: #f8f9fa; /* Light gray background for the form */
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); /* Add shadow for depth */
            border-radius: 10px; /* Rounded corners */
            width: 100%;
            max-width: 400px; /* Restrict maximum width */
        }
        .card-header {
            background-color: #dc3545; /* Red background for the header */
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 1.5em;
            border-top-left-radius: 10px; /* Rounded corners for the top */
            border-top-right-radius: 10px;
        }
        .card-body {
            padding: 20px; /* Add padding inside the form */
        }
        .btn-login {
            background-color: #dc3545; /* Red background for the button */
            color: white; /* White text for contrast */
            border: none; /* Remove default border */
            padding: 10px;
            font-size: 1em;
            border-radius: 5px; /* Rounded corners */
            transition: background-color 0.3s ease; /* Smooth hover effect */
        }
        .btn-login:hover {
            background-color: darkred; /* Darker red on hover */
        }
    </style>
</head>
<body>
    <div class="card card-login">
        <div class="card-header">AutoBarts Login</div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <div class="form-label-group">
                        <input type="text" id="uname" name="uname" class="form-control" placeholder="Username" required="required" autofocus="autofocus">
                        <label for="uname">Username</label>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-label-group">
                        <input type="password" id="inputPassword" name="pwd" class="form-control" placeholder="Password" required="required">
                        <label for="inputPassword">Password</label>
                    </div>
                </div>
                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="showPassword">
                    <label class="form-check-label" for="showPassword">Show Password</label>
                </div>
                <input type="submit" class="btn btn-login btn-block" name="login" value="Login">
            </form>
        </div>
    </div>

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="vendor/js/swal.js"></script>
    <script>
        // Function to toggle password visibility
        document.getElementById('showPassword').addEventListener('change', function () {
            var passwordField = document.getElementById('inputPassword');
            if (this.checked) {
                passwordField.type = 'text';
            } else {
                passwordField.type = 'password';
            }
        });
    </script>
</body>
</html>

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

</head>
<body class="bg-dark">
    <?php if (isset($error)) { ?>
        <script>
            setTimeout(function () {
                swal("Failed!", "<?php echo $error; ?>", "error");
            }, 100);
        </script>
    <?php } ?>

    <div class="container">
        <div class="card card-login mx-auto mt-5">
            <div class="card-header">Login</div>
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
                    <input type="submit" class="btn btn-success btn-block" name="login" value="Login">
                </form>

                <div class="text-center">
                    <a class="d-block small mt-3" href="../index.php">Home</a>
                    <a class="d-block small" href="admin-reset-pwd.php">Forgot Password?</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="vendor/js/swal.js"></script>
    <script>
        // Function to toggle password visibility
        document.getElementById('showPassword').addEventListener('change', function() {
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
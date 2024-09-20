<?php
    include 'db.php';

    // Admin Credentials
    $username = 'amw_admin';
    $password = 'anitamaxwynn2024';
    $f_name = 'Anita';
    $l_name = 'MaxWynn';

    // Default Values
    $forgot_pass = 0;
    $status = 'Offline';
    $acc_type = 'Admin';

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $admin ="INSERT INTO accounts (Username, Password, Forgot_Pass, Status, Acc_Type) VALUES(?, ?, ?, ?, ?)";
    $admin_stmt = $conn->prepare($admin);
    $admin_stmt->bind_param("sssss", $username, $hashedPassword, $forgot_pass, $status, $acc_type);

    $admin_stmt->execute();
    $acc_id = $admin_stmt->insert_id;

    $admin_cred = "INSERT INTO admin_credentials (Acc_ID, F_Name, L_Name) VALUES (?, ?, ?)";
    $cred_stmt = $conn->prepare($admin_cred);
    $cred_stmt->bind_param("iss", $acc_id, $f_name, $l_name);
    $cred_stmt->execute();

    $conn->close();
?>
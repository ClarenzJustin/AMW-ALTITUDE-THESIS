<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Username and password are required.']);
    exit;
}

$sql = "SELECT * FROM accounts WHERE Username = ? AND Acc_Type = 'Admin'";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database query preparation failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['Password'])) {
        $update_sql = "UPDATE accounts SET Status = 'Online' WHERE Acc_ID = ?";
        $update_stmt = $conn->prepare($update_sql);
        
        if (!$update_stmt) {
            echo json_encode(['success' => false, 'message' => 'Failed to prepare status update query: ' . $conn->error]);
            exit;
        }

        $update_stmt->bind_param('i', $user['Acc_ID']);
        $update_stmt->execute();

        $_SESSION['admin_id'] = $user['Acc_ID'];
        $_SESSION['username'] = $username;

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid password.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid username or not an admin.']);
}
?>

<?php
require 'db.php';

function getMechanicName($Mech_ID): string
{
    global $conn;
    $mechanicSql = "SELECT F_Name, L_Name FROM mechanic_credentials WHERE Mech_ID = ?";
    $stmt = $conn->prepare($mechanicSql);
    $stmt->bind_param("i", $Mech_ID);
    $stmt->execute();
    $result = $stmt->get_result();
    $mechanicName = $result->fetch_assoc();
    $stmt->close();
    return $mechanicName['F_Name'] . " " . $mechanicName['L_Name'];
}

function getMechanicList($Appointment_ID): string
{
    global $conn;
    $sql = "SELECT Mech_ID FROM appointment_mechanic WHERE Appointment_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $Appointment_ID);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    $mechanicNames = [];

    while ($row = $result->fetch_assoc()) {
        $Mech_ID = $row['Mech_ID'];
        $mechanicNames[] = getMechanicName($Mech_ID);
    }
    return implode(", ", $mechanicNames);
}

if (isset($_POST['appointment_id']) && isset($_POST['feedback'])) {
    $appointment_id = $_POST['appointment_id'];
    $feedback = empty($_POST['feedback']) ? 'None' : $_POST['feedback'];

    $updateFeedbackQuery = "UPDATE appointment_logs
                            SET Feedback = ?
                            WHERE Job_Order = (SELECT Job_Order FROM appointments WHERE Appointment_ID = ?)";
    $stmtUpdateFeedback = $conn->prepare($updateFeedbackQuery);
    $stmtUpdateFeedback->bind_param("si", $feedback, $appointment_id);

    if ($stmtUpdateFeedback->execute()) {
        $updateStatusQuery = "UPDATE appointments
                              SET Status = 'Complete'
                              WHERE Appointment_ID = ?";
        $stmtUpdateStatus = $conn->prepare($updateStatusQuery);
        $stmtUpdateStatus->bind_param("i", $appointment_id);
        $stmtUpdateStatus->execute();

        echo "<script>alert('Thank you for submitting feedback! The status has been updated to Complete.');
              window.location.href = '../views/myAppointments.php';</script>";
    } else {
        echo "<script>alert('Error updating feedback.');</script>";
    }

    $stmtUpdateFeedback->close();
    $stmtUpdateStatus->close();
}
?>
<?php
require 'db.php';

if (isset($_POST['appointment_id']) && isset($_POST['feedback'])) {
    $appointment_id = $_POST['appointment_id'];
    $feedback = $_POST['feedback'];

    $updateQuery = "UPDATE appointments SET Feedback = ? WHERE Appointment_ID = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("si", $feedback, $appointment_id);

    if ($stmt->execute()) {
        // Redirect or show a success message
        echo "<script>alert('Thank You for Submitting a Feedback!');
                   window.location.href = '../views/myAppointments.php';</script>";
    } else {
        // Handle the error (optional)
        echo "Error updating feedback.";
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}
?>
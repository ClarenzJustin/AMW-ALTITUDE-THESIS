<?php
require 'db.php';

if (isset($_POST['appointment_id']) && isset($_POST['feedback'])) {
    $appointment_id = $_POST['appointment_id'];
    $feedback = empty($_POST['feedback']) ? 'None' : $_POST['feedback'];
    $status = 'Complete';
    $view = 0;

    $updateQuery = "UPDATE appointments SET Feedback = ?, Status = ? WHERE Appointment_ID = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("ssi", $feedback, $status, $appointment_id);

    if ($stmt->execute()) {
        $logQuery = "SELECT a.Date, a.Location, cs.Service_Desc,
                CONCAT(co.F_Name, ' ', co.L_Name) AS Vehicle_Owner,
                CONCAT(m.F_Name, ' ', m.L_Name) AS Mechanic, ci.Plate_Num,
                CONCAT(ci.Brand, ' ', ci.Model, ' ', ci.Year, ' ', ci.Fuel_Type) AS Car_Info
            FROM appointments AS a
            JOIN car_information AS ci ON ci.Car_ID = a.Car_ID
            JOIN car_owner_credentials AS co ON co.CarOwner_ID = ci.CarOwner_ID
            JOIN mechanic_credentials AS m ON m.Mech_ID = a.Mech_ID
            JOIN car_services AS cs ON cs.Service_ID = a.Service_ID
            WHERE a.Appointment_ID = ?";

        $stmtLog = $conn->prepare($logQuery);
        $stmtLog->bind_param("i", $appointment_id);
        $stmtLog->execute();
        $stmtLog->bind_result($date, $location, $service_desc, $vehicle_owner, $mechanic, $plate_num, $car_info);

        if ($stmtLog->fetch()) {
            $logData = [
                'date' => $date,
                'service_desc' => $service_desc,
                'vehicle_owner' => $vehicle_owner,
                'mechanic' => $mechanic,
                'plate_num' => $plate_num,
                'car_info' => $car_info,
                'location' => $location,
                'feedback' => $feedback
            ];
        } else {
            echo "Error fetching appointment details.";
        }
        $stmtLog->close();

        if (isset($logData)) {
            $insertLogQuery = "INSERT INTO appointment_logs (Plate_Num, Car_Info, Vehicle_Owner, Service, Mechanic, Date, Location, Feedback, View)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtInsertLog = $conn->prepare($insertLogQuery);

            if ($stmtInsertLog === false) {
                die("Error preparing insert statement: " . $conn->error);
            }

            $stmtInsertLog->bind_param(
                "ssssssssi",
                $logData['plate_num'],
                $logData['car_info'],
                $logData['vehicle_owner'],
                $logData['service_desc'],
                $logData['mechanic'],
                $logData['date'],
                $logData['location'],
                $logData['feedback'],
                $view
            );

            if ($stmtInsertLog->execute()) {
                echo "<script>alert('Thank you for submitting feedback! Log created successfully.');
                      window.location.href = '../views/myAppointments.php';</script>";
            } else {
                echo "Error inserting into appointment logs.";
            }

            $stmtInsertLog->close();
        }
    } else {
        echo "Error updating feedback.";
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}
?>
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
    $status = 'Complete';
    $view = 0;
    $mechanic = getMechanicList($appointment_id);

    $logQuery = "SELECT a. Job_Order, a.Date, a.Location, cs.Service_Desc,
            CONCAT(co.F_Name, ' ', co.L_Name) AS Vehicle_Owner,
            ci.Plate_Num,
            CONCAT(ci.Brand, ' ', ci.Model, ' ', ci.Year, ' ', ci.Fuel_Type) AS Car_Info
        FROM appointments AS a
        JOIN car_information AS ci ON ci.Car_ID = a.Car_ID
        JOIN car_owner_credentials AS co ON co.CarOwner_ID = ci.CarOwner_ID
        JOIN car_services AS cs ON cs.Service_ID = a.Service_ID
        WHERE a.Appointment_ID = ?";

    $stmtLog = $conn->prepare($logQuery);
    $stmtLog->bind_param("i", $appointment_id);
    $stmtLog->execute();
    $stmtLog->bind_result($job_order, $date, $location, $service_desc, $vehicle_owner, $plate_num, $car_info);

    if ($stmtLog->fetch()) {
        $logData = [
            'job_order' => $job_order,
            'date' => $date,
            'service_desc' => $service_desc,
            'vehicle_owner' => $vehicle_owner,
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

        $insertLogQuery = "INSERT INTO appointment_logs (Job_Order, Plate_Num, Car_Info, Vehicle_Owner, Service, Mechanic, Date, Location, Feedback, View)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmtInsertLog = $conn->prepare($insertLogQuery);

        if ($stmtInsertLog === false) {
            die("Error preparing insert statement: " . $conn->error);
        }

        $stmtInsertLog->bind_param(
            "issssssssi",
            $logData['job_order'],
            $logData['plate_num'],
            $logData['car_info'],
            $logData['vehicle_owner'],
            $logData['service_desc'],
            $mechanic,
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
    echo "Invalid request.";
}
?>
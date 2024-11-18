<?php
include('../vendor/inc/config.php');

if (isset($_GET['date'])) {
    $date = $_GET['date'];

    // SQL query to fetch the appointment details for the clicked date
    $sql = "
        SELECT
            co.F_Name AS carOwnerFirstName,
            co.L_Name AS carOwnerLastName,
            ci.Plate_Num AS plateNumber,
            ap.Estimated_Date AS estimatedDate,
            ap.Type AS serviceType,
            cs.Service_Desc AS serviceDescription,
            cs.Service_Fee AS serviceFee,
            ap.Location AS location
        FROM appointments ap
        JOIN car_information ci ON ap.Car_ID = ci.Car_ID
        JOIN car_services cs ON ap.Service_ID = cs.Service_ID
        JOIN car_owner_credentials co ON ci.CarOwner_ID = co.CarOwner_ID
        WHERE ap.Estimated_Date = ? AND ap.Status != 'Rejected' AND ap.status != 'Done' AND ap.Status != 'Cancelled'
    ";

    $stmt = $mysqli->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if the query returns any results
        if ($result->num_rows > 0) {
            $appointment = $result->fetch_assoc();
            echo json_encode([
                'carOwner' => $appointment['carOwnerFirstName'] . ' ' . $appointment['carOwnerLastName'],
                'plateNumber' => $appointment['plateNumber'],
                'estimatedDate' => $appointment['estimatedDate'],
                'serviceType' => $appointment['serviceType'],
                'serviceDescription' => $appointment['serviceDescription'],
                'serviceFee' => $appointment['serviceFee'],
                'location' => $appointment['location']
            ]);
        } else {
            echo json_encode(null);  // No appointment found for the selected date
        }

        $stmt->close();
    } else {
        echo json_encode(['error' => 'Failed to prepare the statement.']);
    }
}
?>

<?php
$student_id = $_SESSION['schoolid'];
$student_firstname = $_SESSION['firstname'];
$student_lastname = $_SESSION['lastname'];

$viewing_record = false;
$record_data = null;
$record_type = null;

if (isset($_GET['view_record']) && !empty($_GET['appointment_id'])) {
    $appointment_id = $_GET['appointment_id'];

    $stmt = $conn->prepare("
        SELECT gc.*, a.date, a.time, a.type, a.reason, a.status as appointment_status,
               d.firstname AS doctor_firstname, 
               d.lastname AS doctor_lastname
        FROM general_checkup gc
        JOIN appointment a ON gc.appointmentid = a.appointmentid
        JOIN doctor_info d ON gc.doctorfk = d.doctorid
        WHERE gc.appointmentid = :appointmentid AND gc.studentfk = :studentid
    ");
    $stmt->bindParam(':appointmentid', $appointment_id);
    $stmt->bindParam(':studentid', $student_id);
    $stmt->execute();
    $record_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($record_data) {
        $viewing_record = true;
        $record_type = "general";
    } else {
        $stmt = $conn->prepare("
            SELECT d.*, a.date, a.time, a.type, a.reason, a.status as appointment_status,
                   dr.firstname AS doctor_firstname, 
                   dr.lastname AS doctor_lastname
            FROM dentist d
            JOIN appointment a ON d.appointmentid = a.appointmentid
            JOIN doctor_info dr ON d.doctorfk = dr.doctorid
            WHERE d.appointmentid = :appointmentid AND d.studentfk = :studentid
        ");
        $stmt->bindParam(':appointmentid', $appointment_id);
        $stmt->bindParam(':studentid', $student_id);
        $stmt->execute();
        $record_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($record_data) {
            $viewing_record = true;
            $record_type = "dentist";
        } else {
            $viewing_record = true;
            $record_type = "not_found";
        }
    }
}

if (!$viewing_record) {
    $stmt = $conn->prepare("
        SELECT a.appointmentid, a.date, a.time, a.type, a.reason, a.status,
               d.firstname AS doctor_firstname, 
               d.lastname AS doctor_lastname
        FROM appointment a
        JOIN doctor_info d ON a.doctorfk = d.doctorid
        WHERE a.studentfk = :studentid AND a.status = 'Done'
        ORDER BY a.date DESC, a.time DESC
    ");
    $stmt->bindParam(':studentid', $student_id);
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

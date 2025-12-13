<?php
$doctor_id = $_SESSION['doctorid'];
$doctor_firstname = $_SESSION['firstname'];
$doctor_lastname = $_SESSION['lastname'];

$viewing_record = false;
$record_data = null;
$record_type = null;

if (isset($_GET['view_record']) && !empty($_GET['appointment_id'])) {
    $appointment_id = $_GET['appointment_id'];

    $stmt = $conn->prepare("
        SELECT gc.*, a.date, a.time, a.type, a.reason,
               s.firstname AS student_firstname, 
               s.lastname AS student_lastname,
               s.schoolid AS student_id
        FROM general_checkup gc
        JOIN appointment a ON gc.appointmentid = a.appointmentid
        JOIN student_register s ON gc.studentfk = s.schoolid
        WHERE gc.appointmentid = :appointmentid AND gc.doctorfk = :doctorid
    ");
    $stmt->bindParam(':appointmentid', $appointment_id);
    $stmt->bindParam(':doctorid', $doctor_id);
    $stmt->execute();
    $record_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($record_data) {
        $viewing_record = true;
        $record_type = "general";
    } else {
        $stmt = $conn->prepare("
            SELECT d.*, a.date, a.time, a.type, a.reason,
                   s.firstname AS student_firstname, 
                   s.lastname AS student_lastname,
                   s.schoolid AS student_id
            FROM dentist d
            JOIN appointment a ON d.appointmentid = a.appointmentid
            JOIN student_register s ON d.studentfk = s.schoolid
            WHERE d.appointmentid = :appointmentid AND d.doctorfk = :doctorid
        ");
        $stmt->bindParam(':appointmentid', $appointment_id);
        $stmt->bindParam(':doctorid', $doctor_id);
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
        SELECT DISTINCT a.appointmentid, a.date, a.time, a.type, a.reason, a.status,
               s.firstname AS student_firstname, 
               s.lastname AS student_lastname
        FROM appointment a
        JOIN student_register s ON a.studentfk = s.schoolid
        WHERE a.doctorfk = :doctorid AND a.status = 'Done'
        ORDER BY a.date DESC, a.time DESC
    ");
    $stmt->bindParam(':doctorid', $doctor_id);
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

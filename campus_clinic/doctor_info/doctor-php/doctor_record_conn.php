<?php

$doctor_id = $_SESSION['doctorid'];

$stmt = $conn->prepare("SELECT * FROM doctor_info WHERE doctorid = :doctorid");
$stmt->bindParam(':doctorid', $doctor_id);
$stmt->execute();
$doctor_info = $stmt->fetch(PDO::FETCH_ASSOC);

$specialization = $doctor_info['specialization'];

$appointment_stmt = $conn->prepare("SELECT * FROM appointment WHERE doctorfk = :doctorid AND status = 'Completed' ORDER BY date DESC, time DESC");
$appointment_stmt->bindParam(':doctorid', $doctor_id);
$appointment_stmt->execute();
$appointments = $appointment_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['appointment_id'])) {
        $selected_appointment_id = $_POST['appointment_id'];

        foreach ($appointments as $app) {
            if ($app['appointmentid'] == $selected_appointment_id) {
                $_SESSION['selected_appointment_id'] = $selected_appointment_id;
                $_SESSION['selected_student_id'] = $app['studentfk'];
                break;
            }
        }
    }

    if (isset($_POST['clear_selection'])) {
        unset($_SESSION['selected_appointment_id']);
        unset($_SESSION['selected_student_id']);
    }
}

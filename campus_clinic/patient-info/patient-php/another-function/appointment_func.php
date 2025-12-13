<?php
if (isset($_POST['action']) && isset($_POST['appointment_id'])) {
    $appointment_id = $_POST['appointment_id'];
    $action = $_POST['action'];

    if ($action === 'cancel' && isset($_POST['reason'])) {
        $status = 'Cancelled';
        $cancel_reason = $_POST['reason'];
        $who = $_POST['who'];

        $update = $conn->prepare("UPDATE appointment SET status = :status, reason = :reason, who = :who WHERE appointmentid = :appointmentid");
        $update->bindParam(':status', $status);
        $update->bindParam(':reason', $cancel_reason);
        $update->bindParam(':who', $who);
        $update->bindParam(':appointmentid', $appointment_id);
        $update->execute();
    } elseif ($action === 'reschedule' && isset($_POST['new_date'], $_POST['new_time'])) {
        $new_date = $_POST['new_date'];
        $new_time = $_POST['new_time'];
        $new_reason = $_POST['reason'];
        $status = 'Pending';
        $update = $conn->prepare("UPDATE appointment SET date = :date, time = :time, reason = :reason, status = :status WHERE appointmentid = :appointmentid");
        $update->bindParam(':date', $new_date);
        $update->bindParam(':reason', $new_reason);
        $update->bindParam(':time', $new_time);
        $update->bindParam(':status', $status);
        $update->bindParam(':appointmentid', $appointment_id);
        $update->execute();
    } elseif ($action === 'delete') {
        $delete = $conn->prepare("DELETE FROM appointment WHERE appointmentid = :appointmentid AND status = 'Cancelled'");
        $delete->bindParam(':appointmentid', $appointment_id);
        $delete->execute();
    }

    header("Location: appointment.php");
    exit();
}

$student_id = $_SESSION['schoolid'];

$sql = "SELECT 
            a.*, 
            d.firstname AS doctor_firstname, 
            d.lastname AS doctor_lastname,
            d.specialization AS doctor_specialization
        FROM appointment a
        INNER JOIN doctor_info d ON a.doctorfk = d.doctorid 
        WHERE a.studentfk = :student_id AND a.status != 'Done'
        ORDER BY 
            CASE 
                WHEN a.status = 'Pending' THEN 1
                WHEN a.status = 'Approved' THEN 2
                WHEN a.status = 'Completed' THEN 3
                ELSE 4
            END,
            a.date DESC,
            a.time ASC";

$stmt = $conn->prepare($sql);
$stmt->bindValue(':student_id', $student_id, PDO::PARAM_INT);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

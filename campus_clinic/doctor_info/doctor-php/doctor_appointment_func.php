<?php
$doctor_id = $_SESSION['doctorid'];
$doctor_firstname = $_SESSION['firstname'];
$doctor_lastname = $_SESSION['lastname'];

if (isset($_POST['action'])) {
    if (isset($_POST['appointment_id'])) {
        $appointment_id = $_POST['appointment_id'];
        $action = $_POST['action'];

        if ($action === 'approve') {
            $status = 'Approved';

            $update = $conn->prepare("UPDATE appointment SET status = :status WHERE appointmentid = :appointmentid");
            $update->bindParam(':status', $status);
            $update->bindParam(':appointmentid', $appointment_id);
            $update->execute();
        } elseif ($action === 'cancel') {
            $status = 'Cancelled';
            $cancel_reason = $_POST['reason'];
            $who = $_POST['who'];

            $update = $conn->prepare("UPDATE appointment SET status = :status, reason = :reason, who = :who WHERE appointmentid = :appointmentid");
            $update->bindParam(':status', $status);
            $update->bindParam(':reason', $cancel_reason);
            $update->bindParam(':who', $who);
            $update->bindParam(':appointmentid', $appointment_id);
            $update->execute();
        } elseif ($action === 'complete') {
            $status = 'Completed';
            date_default_timezone_set('Asia/Manila');
            $current_time = date('H:i:s');

            $update = $conn->prepare("UPDATE appointment SET status = :status, time = :time WHERE appointmentid = :appointmentid");
            $update->bindParam(':status', $status);
            $update->bindParam(':time', $current_time);
            $update->bindParam(':appointmentid', $appointment_id);
            $update->execute();
        } elseif ($action === 'reschedule' && isset($_POST['new_date'], $_POST['new_time'])) {
            $new_date = $_POST['new_date'];
            $new_time = $_POST['new_time'];
            $status = 'Approved';
            $update = $conn->prepare("UPDATE appointment SET date = :date, time = :time, status = :status WHERE appointmentid = :appointmentid");
            $update->bindParam(':date', $new_date);
            $update->bindParam(':time', $new_time);
            $update->bindParam(':status', $status);
            $update->bindParam(':appointmentid', $appointment_id);
            $update->execute();
        }

        header("Location: doctor_appointment.php");
        exit();
    }

    if ($_POST['action'] === 'delete' && isset($_POST['appointmentid'])) {
        $appointment_id = $_POST['appointmentid'];

        $verify = $conn->prepare("SELECT * FROM appointment WHERE appointmentid = :appointmentid AND doctorfk = :doctorid");
        $verify->bindParam(':appointmentid', $appointment_id);
        $verify->bindParam(':doctorid', $doctor_id);
        $verify->execute();
        $appointment = $verify->fetch(PDO::FETCH_ASSOC);

        if ($appointment) {
            $delete = $conn->prepare("DELETE FROM appointment WHERE appointmentid = :appointmentid");
            $delete->bindParam(':appointmentid', $appointment_id);
            $delete->execute();
        }

        header("Location: doctor_appointment.php");
        exit();
    }
}

$stmt = $conn->prepare("
    SELECT DISTINCT a.appointmentid, a.date, a.time, a.type, a.reason, a.status,
           s.firstname AS student_firstname, 
           s.lastname AS student_lastname
    FROM appointment a
    JOIN student_register s ON a.studentfk = s.schoolid
    WHERE a.doctorfk = :doctorid AND a.status != 'Completed' AND a.status != 'Done' AND a.status != 'Cancelled'
    ORDER BY 
        CASE 
            WHEN a.status = 'Approved' THEN 1
            WHEN a.status = 'Pending' THEN 2
            ELSE 3
        END,
        a.date DESC,
        a.time ASC
");
$stmt->bindParam(':doctorid', $doctor_id);
$stmt->execute();
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

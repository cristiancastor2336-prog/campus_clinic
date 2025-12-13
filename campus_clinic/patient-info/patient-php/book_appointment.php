<?php
session_start();
include('student-conn/appointment_conn.php');

if (!isset($_SESSION['schoolid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
    header("Location: ../patient-login.php");
    exit();
}

if (isset($_POST['addappointment'])) {
    $studentfk = $_SESSION['schoolid'];
    $student_name = $_SESSION['firstname'] . ' ' . $_SESSION['lastname'];
    $doctorfk = $_POST['doctorfk'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $specialization = $_POST['specialization'];
    $type = $_POST['type'];
    $reason = $_POST['reason'];

    try {
        include('../../doctor_info/doctor-php/doctor-conn/doctor_conn.php');
        $doc_stmt = $conn->prepare("SELECT firstname, lastname FROM doctor_info WHERE doctorid = :doctorid");
        $doc_stmt->bindParam(':doctorid', $doctorfk);
        $doc_stmt->execute();
        $doctor = $doc_stmt->fetch(PDO::FETCH_ASSOC);
        $doctor_name = $doctor ? 'Dr. ' . $doctor['firstname'] . ' ' . $doctor['lastname'] : 'Unknown';

        $stmt = $conn->prepare("
            INSERT INTO appointment 
            (studentfk, student_name, doctorfk, doctor, date, time, specialization, type, reason, status)
            VALUES 
            (:studentfk, :student_name, :doctorfk, :doctor, :date, :time, :specialization, :type, :reason, 'Pending')
        ");
        $stmt->bindParam(':studentfk', $studentfk);
        $stmt->bindParam(':student_name', $student_name);
        $stmt->bindParam(':doctorfk', $doctorfk);
        $stmt->bindParam(':doctor', $doctor_name);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':time', $time);
        $stmt->bindParam(':specialization', $specialization);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':reason', $reason);
        $stmt->execute();

        echo "<script>alert('Appointment booked successfully!'); window.location='../appointment.php';</script>";
        exit();
    } catch (Exception $e) {
        echo "<script>alert('Error booking appointment: " . addslashes($e->getMessage()) . "'); window.location='../appointment.php';</script>";
        exit();
    }
}

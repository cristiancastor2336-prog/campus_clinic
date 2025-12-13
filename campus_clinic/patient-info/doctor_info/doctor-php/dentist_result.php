<?php
session_start();

include('../../patient-info/patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['doctorid'])) {
    header("Location: ../doctor_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = $_POST['appointment_id'];
    $gum_color = $_POST['gum_color'];
    $gum_bleeding = $_POST['gum_bleeding'];
    $tartar_level = $_POST['tartar_level'];
    $cavities = $_POST['cavities'];
    $tooth_condition = $_POST['tooth_condition'];
    $missing_teeth = $_POST['missing_teeth'];
    $remarks = $_POST['remarks'];
    $overall = $_POST['status'];

    $student_id = $_SESSION['selected_student_id'];
    $doctor_id = $_SESSION['doctorid'];

    if (empty($appointment_id) || empty($student_id) || empty($doctor_id)) {
        echo "<script>alert('Missing required data. Please try again.'); window.history.back();</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO dentist 
        (appointmentid, studentfk, doctorfk, gum_color, gum_bleeding, tartar_level, cavities, tooth_condition, missing_teeth, remarks, status) 
        VALUES 
        (:appointmentid, :studentfk, :doctorfk, :gum_color, :gum_bleeding, :tartar_level, :cavities, :tooth_condition, :missing_teeth, :remarks, :status)");

    $stmt->bindParam(':appointmentid', $appointment_id);
    $stmt->bindParam(':studentfk', $student_id);
    $stmt->bindParam(':doctorfk', $doctor_id);
    $stmt->bindParam(':gum_color', $gum_color);
    $stmt->bindParam(':gum_bleeding', $gum_bleeding);
    $stmt->bindParam(':tartar_level', $tartar_level);
    $stmt->bindParam(':cavities', $cavities);
    $stmt->bindParam(':tooth_condition', $tooth_condition);
    $stmt->bindParam(':missing_teeth', $missing_teeth);
    $stmt->bindParam(':remarks', $remarks);
    $stmt->bindParam(':status', $overall);

    try {
        if ($stmt->execute()) {
            $updateStmt = $conn->prepare("UPDATE appointment SET status = 'Done' WHERE appointmentid = :appointmentid");
            $updateStmt->bindParam(':appointmentid', $appointment_id);
            $updateStmt->execute();

            unset($_SESSION['selected_appointment_id']);
            unset($_SESSION['selected_student_id']);

            echo "<script>alert('Check-up result saved successfully'); window.location.href='../doctor_record.php';</script>";
        } else {
            $errorInfo = $stmt->errorInfo();
            echo "<script>alert('Failed to save the result. Error: " . $errorInfo[2] . "'); window.history.back();</script>";
        }
    } catch (PDOException $e) {
        echo "<script>alert('Database error: " . $e->getMessage() . "'); window.history.back();</script>";
    }
} else {
    header("Location: ../doctor_record.php");
    exit();
}

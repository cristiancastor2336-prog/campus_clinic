<?php
session_start();

include('../../patient-info/patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['doctorid'])) {
    header("Location: ../doctor_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = $_POST['appointment_id'];
    $bp = $_POST['blood'];
    $temp = $_POST['temperature'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $heart_condition = $_POST['heart'];
    $lung_condition = $_POST['lung'];
    $skin_condition = $_POST['skin'];
    $appearance = $_POST['appearance'];
    $findings = $_POST['finding'];
    $overall = $_POST['status'];
    
    $student_id = $_SESSION['selected_student_id'];
    $doctor_id = $_SESSION['doctorid'];

    if (empty($appointment_id) || empty($student_id) || empty($doctor_id)) {
        echo "<script>alert('Missing required data. Please try again.'); window.history.back();</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO general_checkup 
        (appointmentid, studentfk, doctorfk, blood, temperature, height, weight, heart, lung, skin, appearance, finding, status) 
        VALUES 
        (:appointmentid, :studentfk, :doctorfk, :blood, :temperature, :height, :weight, :heart, :lung, :skin, :appearance, :finding, :status)");

    $stmt->bindParam(':appointmentid', $appointment_id);
    $stmt->bindParam(':studentfk', $student_id);
    $stmt->bindParam(':doctorfk', $doctor_id);
    $stmt->bindParam(':blood', $bp);
    $stmt->bindParam(':temperature', $temp);
    $stmt->bindParam(':height', $height);
    $stmt->bindParam(':weight', $weight);
    $stmt->bindParam(':heart', $heart_condition);
    $stmt->bindParam(':lung', $lung_condition);
    $stmt->bindParam(':skin', $skin_condition);
    $stmt->bindParam(':appearance', $appearance);
    $stmt->bindParam(':finding', $findings);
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
?>

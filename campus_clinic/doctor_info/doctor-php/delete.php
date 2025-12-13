<?php
session_start();
include('../../patient-info/patient-php/student-conn/appointment_conn.php');



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = $_POST['appointmentid'] ?? '';
    $doctor_id = $_SESSION['doctorid'] ?? '';
    
    if (empty($appointment_id) || empty($doctor_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
        exit;
    }
    
    try {
        $stmt = $conn->prepare("SELECT * FROM appointment WHERE appointmentid = ? AND doctorfk = ?");
        $stmt->execute([$appointment_id, $doctor_id]);
        $request = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$request) {
            echo json_encode(['status' => 'error', 'message' => 'Request not found or access denied']);
            exit;
        }
        
        $deleteStmt = $conn->prepare("DELETE FROM appointment WHERE appointmentid = ?");
        $deleteStmt->execute([$appointment_id]);
        
        echo json_encode(['status' => 'success', 'message' => 'Request deleted successfully']);
        
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
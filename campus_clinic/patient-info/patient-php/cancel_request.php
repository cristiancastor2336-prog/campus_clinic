<?php
session_start();
include('student-conn/appointment_conn.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'] ?? '';
    $patient_id = $_SESSION['schoolid'] ?? '';

    if (empty($request_id) || empty($patient_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
        exit;
    }

    try {
        $stmt = $conn->prepare("SELECT * FROM request_med WHERE request_id = ? AND student_id = ?");
        $stmt->execute([$request_id, $patient_id]);
        $request = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$request) {
            echo json_encode(['status' => 'error', 'message' => 'Request not found or access denied']);
            exit;
        }

        $deleteStmt = $conn->prepare("DELETE FROM request_med WHERE request_id = ?");
        $deleteStmt->execute([$request_id]);

        echo json_encode(['status' => 'success', 'message' => 'Request deleted successfully']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

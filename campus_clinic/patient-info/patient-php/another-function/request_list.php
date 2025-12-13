<?php
$medicines = [];
try {
    $stmt = $conn->query("SELECT * FROM medicine ORDER BY medicine_name ASC");
    $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $medicines = [];
}

$request_med = [];
try {
    $patient_id = $_SESSION['schoolid'];
    $stmt = $conn->prepare("SELECT * FROM request_med 
    WHERE student_id = ? 
    AND status NOT IN ('Completed', 'Cancelled', 'Rejected')
    ORDER BY date DESC, time DESC");
    $stmt->execute([$patient_id]);
    $request_med = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $request_med = [];
}

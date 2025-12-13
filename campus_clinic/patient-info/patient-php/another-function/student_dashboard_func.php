<?php
$student_id = $_SESSION['schoolid'];

$stmt = $conn->prepare("SELECT appointmentid, date, time, status 
    FROM appointment 
    WHERE studentfk = :studentfk AND status = 'Approved' 
    ORDER BY date ASC, time ASC 
    LIMIT 1");
$stmt->bindParam(':studentfk', $student_id);
$stmt->execute();
$latest_appointment = $stmt->fetch(PDO::FETCH_ASSOC);

$request_med = [];
try {
    $stmt = $conn->prepare("SELECT * FROM request_med WHERE student_id = ? ORDER BY date DESC, time DESC");
    $stmt->execute([$student_id]);
    $request_med = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $request_med = [];
}

$health_status = "No Record";

$stmt_general = $conn->prepare("
    SELECT gc.status, gc.generalid
    FROM general_checkup gc
    WHERE gc.studentfk = :studentid 
    ORDER BY gc.generalid DESC 
    LIMIT 1
");
$stmt_general->bindParam(':studentid', $student_id);
$stmt_general->execute();
$general_record = $stmt_general->fetch(PDO::FETCH_ASSOC);

$stmt_dentist = $conn->prepare("
    SELECT d.status, d.dentistid 
    FROM dentist d
    WHERE d.studentfk = :studentid 
    ORDER BY d.dentistid DESC 
    LIMIT 1
");
$stmt_dentist->bindParam(':studentid', $student_id);
$stmt_dentist->execute();
$dentist_record = $stmt_dentist->fetch(PDO::FETCH_ASSOC);

$latest_record = null;
$latest_date = null;

if ($general_record && $general_record['generalid']) {
    $latest_record = $general_record;
    $latest_date = strtotime($general_record['genralid']);
}

if ($dentist_record && $dentist_record['dentistid']) {
    $dentist_date = strtotime($dentist_record['dentistid']);
    if (!$latest_date || $dentist_date > $latest_date) {
        $latest_record = $dentist_record;
        $latest_date = $dentist_date;
    }
}

if ($latest_record) {
    $health_status = $latest_record['status'];

    $status_mapping = [
        'Normal' => 'Normal',
        'Good' => 'Good',
        'Fair' => 'Fair',
        'Poor' => 'Poor',
        'Critical' => 'Critical',
        'Needs Attention' => 'Needs Attention'
    ];

    if (isset($status_mapping[$health_status])) {
        $health_status = $status_mapping[$health_status];
    }
} else {
    $health_status = "No Record";
}

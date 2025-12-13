<?php
$doctor_id = $_SESSION['doctorid'];
$doctor_firstname = $_SESSION['firstname'];
$doctor_lastname = $_SESSION['lastname'];

// Get appointment statistics
$today = date('Y-m-d');
$week_start = date('Y-m-d', strtotime('monday this week'));
$week_end = date('Y-m-d', strtotime('sunday this week'));
$month_start = date('Y-m-01');
$month_end = date('Y-m-t');

// Today's appointments
$stmt_today = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM appointment 
    WHERE doctorfk = :doctorid AND date = :today
");
$stmt_today->bindParam(':doctorid', $doctor_id);
$stmt_today->bindParam(':today', $today);
$stmt_today->execute();
$today_count = $stmt_today->fetch(PDO::FETCH_ASSOC)['count'];

// This week's appointments
$stmt_week = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM appointment 
    WHERE doctorfk = :doctorid AND date BETWEEN :week_start AND :week_end
");
$stmt_week->bindParam(':doctorid', $doctor_id);
$stmt_week->bindParam(':week_start', $week_start);
$stmt_week->bindParam(':week_end', $week_end);
$stmt_week->execute();
$week_count = $stmt_week->fetch(PDO::FETCH_ASSOC)['count'];

// This month's appointments
$stmt_month = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM appointment 
    WHERE doctorfk = :doctorid AND date BETWEEN :month_start AND :month_end
");
$stmt_month->bindParam(':doctorid', $doctor_id);
$stmt_month->bindParam(':month_start', $month_start);
$stmt_month->bindParam(':month_end', $month_end);
$stmt_month->execute();
$month_count = $stmt_month->fetch(PDO::FETCH_ASSOC)['count'];

// Appointments by status for chart - with fixed color assignment
$stmt_status = $conn->prepare("
    SELECT status, COUNT(*) as count 
    FROM appointment 
    WHERE doctorfk = :doctorid 
    GROUP BY status
");
$stmt_status->bindParam(':doctorid', $doctor_id);
$stmt_status->execute();
$status_data = $stmt_status->fetchAll(PDO::FETCH_ASSOC);

// Define colors for each status
$statusColors = [
    'Completed' => '#4CAF50', // Green
    'Approved' => '#2196F3',  // Blue
    'Pending' => '#FF9800',   // Orange
    'Cancelled' => '#F44336',  // Red
    'Done' => '#9C27B0'      // Purple
];

// Initialize with zero counts
$appointmentsByStatus = [
    'Completed' => 0,
    'Approved' => 0,
    'Pending' => 0,
    'Cancelled' => 0,
    'Done' => 0
];

// Update with actual counts
foreach ($status_data as $row) {
    $appointmentsByStatus[$row['status']] = $row['count'];
}

// Prepare data for chart with consistent order
$statusLabels = [];
$statusCounts = [];
$statusBackgroundColors = [];

foreach ($appointmentsByStatus as $status => $count) {
    $statusLabels[] = $status;
    $statusCounts[] = $count;
    $statusBackgroundColors[] = $statusColors[$status];
}

// Appointments by day of week for chart
$stmt_days = $conn->prepare("
    SELECT DAYNAME(date) as day_name, COUNT(*) as count 
    FROM appointment 
    WHERE doctorfk = :doctorid 
    GROUP BY DAYNAME(date), DAYOFWEEK(date)
    ORDER BY DAYOFWEEK(date)
");
$stmt_days->bindParam(':doctorid', $doctor_id);
$stmt_days->execute();
$days_data = $stmt_days->fetchAll(PDO::FETCH_ASSOC);

$appointmentsByDay = [
    'Monday' => 0,
    'Tuesday' => 0,
    'Wednesday' => 0,
    'Thursday' => 0,
    'Friday' => 0
];

foreach ($days_data as $row) {
    $appointmentsByDay[$row['day_name']] = $row['count'];
}

if (isset($_POST['action']) && isset($_POST['appointment_id'])) {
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
        $update = $conn->prepare("UPDATE appointment SET status = :status WHERE appointmentid = :appointmentid");
        $update->bindParam(':status', $status);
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

$stmt = $conn->prepare("
    SELECT DISTINCT a.appointmentid, a.date, a.time, a.type, a.reason, a.status,
           s.firstname AS student_firstname, 
           s.lastname AS student_lastname
    FROM appointment a
    JOIN student_register s ON a.studentfk = s.schoolid
    WHERE a.doctorfk = :doctorid AND a.status = 'Completed'
    ORDER BY 
        CASE 
            WHEN a.status = 'Approved' THEN 1
            WHEN a.status = 'Pending' THEN 2
            WHEN a.status = 'Cancelled' THEN 3
            ELSE 4
        END,
        a.date DESC,
        a.time ASC
");
$stmt->bindParam(':doctorid', $doctor_id);
$stmt->execute();
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$appointmentStats = [
    'today' => $today_count,
    'week' => $week_count,
    'month' => $month_count
];

<?php
if (isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];

    try {
        $update_stmt = $conn->prepare("UPDATE request_med SET status = :status WHERE request_id = :request_id");
        $update_stmt->bindParam(':status', $status);
        $update_stmt->bindParam(':request_id', $request_id);
        $update_stmt->execute();

        header("Location: student_request.php");
        exit();
    } catch (Exception $e) {
        $_SESSION['message'] = "Error updating request: " . $e->getMessage();
    }
}

if (isset($_POST['delete_request'])) {
    $request_id = $_POST['request_id'];

    try {
        $delete_stmt = $conn->prepare("DELETE FROM request_med WHERE request_id = :request_id");
        $delete_stmt->bindParam(':request_id', $request_id);
        $delete_stmt->execute();

        header("Location: student_request.php");
        exit();
    } catch (Exception $e) {
        $_SESSION['message'] = "Error deleting request: " . $e->getMessage();
    }
}

try {
    $stmt = $conn->prepare("SELECT * FROM request_med ORDER BY date DESC, time DESC");
    $stmt->execute();
    $request = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $request = [];
    $_SESSION['message'] = "Error fetching appointments: " . $e->getMessage();
}

if (!isset($_SESSION['adminid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
    header("Location: ../secretary_login.php");
    exit();
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) AS total_patients FROM student_register");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_patients = $result['total_patients'];
} catch (PDOException $e) {
    $total_patients = "Error";
}

try {
    $stmt2 = $conn->query("SELECT COUNT(*) AS total_doctors FROM doctor_info");
    $result2 = $stmt2->fetch(PDO::FETCH_ASSOC);
    $total_doctors = $result2['total_doctors'];
} catch (PDOException $e) {
    $total_doctors = "Error";
}

try {
    $stmt3 = $conn->query("SELECT COUNT(*) AS total_appointment FROM appointment");
    $result3 = $stmt3->fetch(PDO::FETCH_ASSOC);
    $total_appointments = $result3['total_appointment'];
} catch (PDOException $e) {
    $total_appointments = "Error";
}

try {
    $today_stmt = $conn->prepare("SELECT COUNT(*) as today FROM appointment WHERE DATE(date) = CURDATE()");
    $today_stmt->execute();
    $today_count = $today_stmt->fetch(PDO::FETCH_ASSOC)['today'];

    $week_stmt = $conn->prepare("SELECT COUNT(*) as week FROM appointment WHERE YEARWEEK(date, 1) = YEARWEEK(CURDATE(), 1)");
    $week_stmt->execute();
    $week_count = $week_stmt->fetch(PDO::FETCH_ASSOC)['week'];

    $month_stmt = $conn->prepare("SELECT COUNT(*) as month FROM appointment WHERE MONTH(date) = MONTH(CURDATE()) AND YEAR(date) = YEAR(CURDATE())");
    $month_stmt->execute();
    $month_count = $month_stmt->fetch(PDO::FETCH_ASSOC)['month'];

    $appointmentStats = [
        'today' => $today_count,
        'week' => $week_count,
        'month' => $month_count
    ];

    $status_stmt = $conn->prepare("SELECT status, COUNT(*) as count FROM appointment WHERE status IN ('Cancelled', 'Done') GROUP BY status");
    $status_stmt->execute();
    $status_data = $status_stmt->fetchAll(PDO::FETCH_ASSOC);

    $appointmentsByStatus = [];
    foreach ($status_data as $row) {
        $appointmentsByStatus[$row['status']] = $row['count'];
    }

    $medicine_stmt = $conn->prepare("SELECT medicine_name, SUM(quantity) as total_quantity FROM request_med GROUP BY medicine_name ORDER BY total_quantity DESC LIMIT 10");
    $medicine_stmt->execute();
    $medicine_data = $medicine_stmt->fetchAll(PDO::FETCH_ASSOC);

    $medicineRequests = [];
    foreach ($medicine_data as $row) {
        $medicineRequests[$row['medicine_name']] = $row['total_quantity'];
    }
} catch (PDOException $e) {
    $appointmentStats = ['today' => 0, 'week' => 0, 'month' => 0];
    $appointmentsByStatus = [];
    $medicineRequests = [];
}

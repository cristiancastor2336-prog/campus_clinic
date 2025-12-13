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

$show_completed = isset($_GET['show_completed']) && $_GET['show_completed'] == '1';

try {
    if ($show_completed) {
        $stmt = $conn->prepare("SELECT * FROM request_med ORDER BY date DESC, time DESC");
    } else {
        $stmt = $conn->prepare("SELECT * FROM request_med WHERE status != 'Completed' ORDER BY date DESC, time DESC");
    }
    $stmt->execute();
    $request = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $request = [];
    $_SESSION['message'] = "Error fetching appointments: " . $e->getMessage();
}

<?php
try {
    $stmt = $conn->prepare("SELECT * FROM student_register ORDER BY firstname, lastname");
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $students = [];
    echo "<script>alert('Error fetching students: " . addslashes($e->getMessage()) . "');</script>";
}

try {
    $stmt = $conn->prepare("SELECT * FROM doctor_info ORDER BY firstname, lastname");
    $stmt->execute();
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $doctors = [];
    echo "<script>alert('Error fetching doctors: " . addslashes($e->getMessage()) . "');</script>";
}

if (isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $table = $_POST['table'];
    $current_status = $_POST['current_status'];
    $new_status = ($current_status == 'Active') ? 'Deactive' : 'Active';

    try {
        if ($table == 'student_register') {
            $stmt = $conn->prepare("UPDATE student_register SET status = ? WHERE student_id = ?");
        } else if ($table == 'doctor_info') {
            $stmt = $conn->prepare("UPDATE doctor_info SET status = ? WHERE doctorid = ?");
        }

        $stmt->execute([$new_status, $id]);

        if ($table == 'student_register') {
            $stmt = $conn->prepare("SELECT * FROM student_register ORDER BY firstname, lastname");
            $stmt->execute();
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else if ($table == 'doctor_info') {
            $stmt = $conn->prepare("SELECT * FROM doctor_info ORDER BY firstname, lastname");
            $stmt->execute();
            $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        echo "<script>
                alert('Status updated successfully!');
                window.location.href = window.location.href; // Refresh the page
              </script>";
    } catch (Exception $e) {
        echo "<script>alert('Error updating status: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>
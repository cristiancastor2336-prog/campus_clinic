<?php
session_start();
include('student-conn/appointment_conn.php');

if (!isset($_SESSION['schoolid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
    header("Location: ../patient-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $medicine_id   = $_POST['medicineid'];
    $medicine_name = $_POST['medicine_name'];
    $firstname     = $_SESSION['firstname'];
    $lastname      = $_SESSION['lastname'];
    $time          = $_POST['time'];
    $date          = $_POST['date'];
    $generic_name  = $_POST['generic_name'];
    $student_id    = $_SESSION['schoolid'];
    $quantity      = intval($_POST['quantity']);
    $reason        = $_POST['reason'];
    $prescription  = $_POST['prescription'];

    if ($prescription === 'Yes' && empty($_FILES['img']['name'])) {
        echo "<script>
                alert('Prescription is required. Please upload an image before submitting.');
                window.history.back();
              </script>";
        exit();
    }

    try {
        $stmtTotal = $conn->prepare("
            SELECT SUM(quantity) as total_requested
            FROM request_med
            WHERE student_id = :student_id 
            AND status IN ('Pending', 'Approved')
        ");
        $stmtTotal->execute([':student_id' => $student_id]);
        $totalRequested = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total_requested'] ?? 0;

        $overallTotal = $totalRequested + $quantity;

        if ($overallTotal > 10) {
            echo "<script>
                    alert('Di pwedi mag subra sa 10 kung gusto mo ma request ka bulong ngaja kadto ka dalang sa clinic');
                    window.history.back();
                  </script>";
            exit();
        }

        $stmtMedicine = $conn->prepare("
            SELECT SUM(quantity) as medicine_requested
            FROM request_med
            WHERE student_id = :student_id 
            AND medicine_name = :medicine_name
            AND status IN ('Pending', 'Approved')
        ");
        $stmtMedicine->execute([
            ':student_id' => $student_id,
            ':medicine_name' => $medicine_name
        ]);
        $medicineRequested = $stmtMedicine->fetch(PDO::FETCH_ASSOC)['medicine_requested'] ?? 0;

        if (($medicineRequested + $quantity) > 2) {
            echo "<script>
                    alert('Asta lang sa 2 ang bulong ma request mo sa ja kung gusto mo dugangan kadto ka dalang sa clinic');
                    window.history.back();
                  </script>";
            exit();
        }

        $stmtCheckStock = $conn->prepare("
            SELECT stock_quantity 
            FROM medicine 
            WHERE medicineid = :medicineid
        ");
        $stmtCheckStock->execute([':medicineid' => $medicine_id]);
        $currentStock = $stmtCheckStock->fetch(PDO::FETCH_ASSOC)['stock_quantity'] ?? 0;

        if ($currentStock < $quantity) {
            echo "<script>
                    alert('Insufficient stock. Only $currentStock available.');
                    window.history.back();
                  </script>";
            exit();
        }

        $imageName = "";
        if (!empty($_FILES['img']['name'])) {
            $imageName = time() . '_' . basename($_FILES['img']['name']);
            $uploadPath = "../secretary-info/uploads/requests/" . $imageName;

            if (!is_dir("../secretary-info/uploads/requests/")) {
                mkdir("../secretary-info/uploads/requests/", 0777, true);
            }

            move_uploaded_file($_FILES['img']['tmp_name'], $uploadPath);
        }

        // 4️⃣ Insert request into request_med
        $stmt = $conn->prepare("
            INSERT INTO request_med
            (medicineid, medicine_name, generic_name, firstname, lastname, time, date, student_id, quantity, reason, prescription, img, total, status)
            VALUES 
            (:medicineid, :medicine_name, :generic_name, :firstname, :lastname, :time, :date, :student_id, :quantity, :reason, :prescription, :img, :total, 'Pending')
        ");

        $stmt->execute([
            ':medicineid' => $medicine_id,
            ':medicine_name' => $medicine_name,
            ':generic_name' => $generic_name,
            ':firstname' => $firstname,
            ':lastname' => $lastname,
            ':time' => $time,
            ':date' => $date,
            ':student_id' => $student_id,
            ':quantity' => $quantity,
            ':reason' => $reason,
            ':prescription' => $prescription,
            ':img' => $imageName,
            ':total' => $overallTotal,
        ]);

        // 5️⃣ Reduce stock
        $updateStock = $conn->prepare("
            UPDATE medicine
            SET stock_quantity = stock_quantity - :quantity
            WHERE medicineid = :medicineid
        ");
        $updateStock->execute([
            ':quantity'   => $quantity,
            ':medicineid' => $medicine_id
        ]);

        // 6️⃣ Success message
        echo "<script>
                alert('Medicine request successfully submitted and stock updated!');
                window.location.href = '../medicine_request.php';
              </script>";
        exit();
    } catch (PDOException $e) {
        echo "Database Error: " . $e->getMessage();
    }
}

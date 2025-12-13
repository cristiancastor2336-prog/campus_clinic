<?php
session_start();
include('med_db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['medicine_id'])) {
    $medicine_id = $_POST['medicine_id'];

    try {
        // Get the medicine details first (to get the image filename)
        $check = $conn->prepare("SELECT img FROM medicine WHERE medicineid = :medicine_id");
        $check->execute([':medicine_id' => $medicine_id]);
        $medicine = $check->fetch(PDO::FETCH_ASSOC);

        if ($medicine) {
            $delete = $conn->prepare("DELETE FROM medicine WHERE medicineid = :medicine_id");
            $delete->execute([':medicine_id' => $medicine_id]);

            if ($delete->rowCount() > 0) {
                if (!empty($medicine['img'])) {
                    $imagePath = '../uploads/' . $medicine['img'];
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }

                echo "<script>
                    alert('Medicine deleted successfully!');
                    window.location.href = '../med.php';
                </script>";
            } else {
                echo "<script>
                    alert('Failed to delete medicine from database.');
                    window.location.href = '../med.php';
                </script>";
            }
        } else {
            echo "<script>
                alert('Medicine not found.');
                window.location.href = '../med.php';
            </script>";
        }

    } catch (PDOException $e) {
        echo "<script>
            alert('Error deleting medicine: " . addslashes($e->getMessage()) . "');
            window.location.href = '../med.php';
        </script>";
    }
} else {
    header('Location: ../med.php');
    exit();
}
?>

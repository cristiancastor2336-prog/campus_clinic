<?php
session_start();
include('med_db.php');

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {

    $medicine_name = trim($_POST['medicine_name']);
    $generic_name = trim($_POST['generic_name']);
    $category = trim($_POST['category']);
    $dosage = trim($_POST['dosage']);
    $stock_quantity = trim($_POST['stock_quantity']);
    $form = trim($_POST['form']);
    $expiry = trim($_POST['expiry']);
    $prescription = trim($_POST['prescription']);
    $description = trim($_POST['description']);
    $effect = trim($_POST['effect']);
    // $total = trim($_POST['total']);

    try {
        $check_sql = "SELECT COUNT(*) as count FROM medicine 
                     WHERE medicine_name = :medicine_name AND expiry = :expiry";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->execute([
            ':medicine_name' => $medicine_name,
            ':expiry' => $expiry
        ]);
        $result = $check_stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            echo "<script>
                    alert('This medicine with the same expiration date already exists!');
                    window.location.href = '../med.php';
                  </script>";
            exit();
        }
    } catch (PDOException $e) {
        echo "<script>
                alert('Error checking medicine: " . addslashes($e->getMessage()) . "');
                window.location.href = '../med.php';
              </script>";
        exit();
    }

    $upload_dir = "../uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $img = '';
    if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
        $img_tmp = $_FILES['img']['tmp_name'];
        $img_name = basename($_FILES['img']['name']);
        $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];

        if (in_array($img_ext, $allowed)) {
            $check_img_sql = "SELECT COUNT(*) as count FROM medicine 
                            WHERE medicine_name = :medicine_name 
                            AND expiry = :expiry 
                            AND img = :img";
            $check_img_stmt = $conn->prepare($check_img_sql);
            $check_img_stmt->execute([
                ':medicine_name' => $medicine_name,
                ':expiry' => $expiry,
                ':img' => $img_name
            ]);
            $img_result = $check_img_stmt->fetch(PDO::FETCH_ASSOC);
            
            // If same medicine name, same expiry AND same image name exists, show error
            if ($img_result['count'] > 0) {
                echo "<script>
                        alert('This image is already used for this medicine with the same expiry date. Please use a different image.');
                        window.location.href = '../med.php';
                      </script>";
                exit();
            }
            
            $img_dest = $upload_dir . $img_name;
            
            // Check if file already exists in uploads folder
            if (file_exists($img_dest)) {
                // If file exists, we can still use it - different medicines can share same image
                $img = $img_name;
            } else {
                // If file doesn't exist, upload it
                if (move_uploaded_file($img_tmp, $img_dest)) {
                    $img = $img_name;
                } else {
                    $img = '';
                }
            }
        } else {
            echo "<script>
                    alert('Invalid image format. Allowed: jpg, jpeg, png, gif, webp.');
                    window.location.href = '../med.php';
                  </script>";
            exit();
        }
    }

    // --- Determine status based on stock quantity ---
    $status = ($stock_quantity > 0) ? 'Available' : 'Not Available';

    try {
        $sql = "INSERT INTO medicine 
                (medicine_name, generic_name, category, dosage, stock_quantity, form, expiry, prescription, description, effect, img, status)
                VALUES 
                (:medicine_name, :generic_name, :category, :dosage, :stock_quantity, :form, :expiry, :prescription, :description, :effect, :img, :status)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':medicine_name' => $medicine_name,
            ':generic_name' => $generic_name,
            ':category' => $category,
            ':dosage' => $dosage,
            ':stock_quantity' => $stock_quantity,
            ':form' => $form,
            ':expiry' => $expiry,
            ':prescription' => $prescription,
            ':description' => $description,
            ':effect' => $effect,
            ':img' => $img,
            ':status' => $status,
            // ':total' => $total
        ]);

        echo "<script>
                alert('Medicine added successfully!');
                window.location.href = '../med.php';
              </script>";

    } catch (PDOException $e) {
        echo "<script>
                alert('Error adding medicine: " . addslashes($e->getMessage()) . "');
                window.location.href = '../med.php';
              </script>";
    }
} else {
    header("Location: ../med.php");
    exit();
}
?>
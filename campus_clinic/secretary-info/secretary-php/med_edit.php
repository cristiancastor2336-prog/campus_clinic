<?php
session_start();
include('med_db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    try {
        $medicine_id = $_POST['medicine_id'];
        $medicine_name = $_POST['medicine_name'];
        $generic_name = $_POST['generic_name'];
        $category = $_POST['category'];
        $dosage = $_POST['dosage'];
        $stock_quantity = $_POST['stock_quantity'];
        $form = $_POST['form'];
        $expiry = $_POST['expiry'];
        $prescription = $_POST['prescription'];
        $description = $_POST['description'];
        $effect = $_POST['effect'];

        if (empty($medicine_name) || empty($category) || empty($dosage) || empty($stock_quantity) || empty($form) || empty($expiry) || empty($prescription) || empty($description)) {
            $_SESSION['error'] = "Please fill in all required fields.";
            throw new Exception($_SESSION['error']);
        }

        if ($stock_quantity < 0) {
            $_SESSION['error'] = "Stock quantity cannot be negative.";
            throw new Exception($_SESSION['error']);
        }

        $check_stmt = $conn->prepare("SELECT medicineid FROM medicine WHERE expiry = ? AND medicineid != ?");
        $check_stmt->execute([$expiry, $medicine_id]);
        if ($check_stmt->rowCount() > 0) {
            $_SESSION['error'] = "di pwedi mag edit nga pareho ang expiry";
            throw new Exception($_SESSION['error']);
        }

        $img_name = null;

        if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['img'];

            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $file_type = mime_content_type($file['tmp_name']);

            if (!in_array($file_type, $allowed_types)) {
                $_SESSION['error'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                throw new Exception($_SESSION['error']);
            }

            if ($file['size'] > 2097152) {
                $_SESSION['error'] = "File size must be less than 2MB.";
                throw new Exception($_SESSION['error']);
            }

            if (!is_dir('../uploads')) {
                mkdir('../uploads', 0755, true);
            }

            $file_name = basename($file['name']);
            $upload_path = '../uploads/' . $file_name;

            if (file_exists($upload_path)) {
                $_SESSION['error'] = "Daw nabuatang mo duman da";
                throw new Exception($_SESSION['error']);
            }

            if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
                $_SESSION['error'] = "Failed to upload image.";
                throw new Exception($_SESSION['error']);
            }

            $img_name = $file_name;

            $current_img_stmt = $conn->prepare("SELECT img FROM medicine WHERE medicineid = ?");
            $current_img_stmt->execute([$medicine_id]);
            $current_img = $current_img_stmt->fetchColumn();
        }

        if ($img_name) {
            $sql = "UPDATE medicine SET medicine_name = ?, generic_name = ?, category = ?, dosage = ?, stock_quantity = ?, form = ?, expiry = ?, prescription = ?, description = ?, effect = ?, img = ? WHERE medicineid = ?";

            $stmt = $conn->prepare($sql);
            $result = $stmt->execute([
                $medicine_name,
                $generic_name,
                $category,
                $dosage,
                $stock_quantity,
                $form,
                $expiry,
                $prescription,
                $description,
                $effect,
                $img_name,
                $medicine_id
            ]);

            if ($result && !empty($current_img) && file_exists('../uploads/' . $current_img)) {
                unlink('../uploads/' . $current_img);
            }
        } else {
            $sql = "UPDATE medicine SET medicine_name = ?, generic_name = ?, category = ?,  dosage = ?, stock_quantity = ?, form = ?, expiry = ?, prescription = ?, description = ?, effect = ?, status = 'Available' WHERE medicineid = ?";

            $stmt = $conn->prepare($sql);
            $result = $stmt->execute([
                $medicine_name,
                $generic_name,
                $category,
                $dosage,
                $stock_quantity,
                $form,
                $expiry,
                $prescription,
                $description,
                $effect,
                $medicine_id
            ]);
        }

        if ($result) {
            $_SESSION['success'] = "Medicine updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update medicine. Please try again.";

            if ($img_name && file_exists('../uploads/' . $img_name)) {
                unlink('../uploads/' . $img_name);
            }
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        if (isset($img_name) && $img_name && file_exists('../uploads/' . $img_name)) {
            unlink('../uploads/' . $img_name);
        }
    } catch (Exception $e) {
        if (!isset($_SESSION['error'])) {
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
        if (isset($img_name) && $img_name && file_exists('../uploads/' . $img_name)) {
            unlink('../uploads/' . $img_name);
        }
    }

    $message = addslashes($_SESSION['success'] ?? $_SESSION['error']);
    echo "<script>
        alert('$message');
        window.location.href = '../med.php';
    </script>";

    unset($_SESSION['success'], $_SESSION['error']);
    exit();
} else {
    echo "<script>
        alert('Invalid request method.');
        window.location.href = '../med.php';
    </script>";
    exit();
}

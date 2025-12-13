<?php
session_start();
require_once 'student-conn/login_conn.php';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email != "" && $password != "") {
        $sql = "SELECT * FROM student_register WHERE email = ? LIMIT 1";
        $query = $conn->prepare($sql);
        $query->execute([$email]);
        $user = $query->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($user['status'] === 'Deactive') {
                echo "<script>alert('Your account has been deactivated. Please contact the administrator.'); window.location='../patient_login.php';</script>";
                exit();
            }

            if (password_verify($password, $user['password'])) {
                $_SESSION['student_id'] = $user['student_id'];
                $_SESSION['firstname'] = $user['firstname'];
                $_SESSION['lastname'] = $user['lastname'];
                $_SESSION['schoolid'] = $user['schoolid'];

                header("Location: ../student_dashboard.php");
                exit();
            } else {
                echo "<script>alert('Invalid email or password!'); window.location='../patient_login.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Invalid email or password!'); window.location='../patient_login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Please complete the required fields!'); window.location='../patient_login.php';</script>";
        exit();
    }
}

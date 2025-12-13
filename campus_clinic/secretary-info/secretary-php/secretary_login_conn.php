<?php
session_start();
require_once 'secretary_conn.php';

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username != "" && $password != "") {
        $sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
        $query = $conn->prepare($sql);
        $query->execute([$username, $password]);
        $user = $query->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['adminid'] = $user['adminid'];
            $_SESSION['firstname'] = $user['firstname'];
            $_SESSION['lastname'] = $user['lastname'];

            header("Location: ../secretary_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid email or password!'); window.location='../secretary_login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Please complete the required fields!'); window.location='../secretary_login.php';</script>";
        exit();
    }
}

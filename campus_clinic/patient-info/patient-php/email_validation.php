<?php
include('student-conn/signup_conn.php'); // your database connection

if (isset($_POST['email'])) {
    $email = trim($_POST['email']);

    $query = "SELECT COUNT(*) FROM student_register WHERE email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['email' => $email]);
    $count = $stmt->fetchColumn();

    echo $count > 0 ? 'exists' : 'available';
}
?>

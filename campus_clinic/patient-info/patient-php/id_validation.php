<?php
include('student-conn/signup_conn.php');

if (isset($_POST['schoolid'])) {
    $schoolid = trim($_POST['schoolid']);

    $query = "SELECT COUNT(*) FROM student_register WHERE schoolid = :schoolid";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['schoolid' => $schoolid]);
    $count = $stmt->fetchColumn();

    echo $count > 0 ? 'exists' : 'available';
}

<?php
session_start();
include('student-conn/signup_conn.php');

if (isset($_POST['signup'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $schoolid = $_POST['schoolid'];
    $yearlevel = $_POST['yearlevel'];
    $number = $_POST['number'];
    $address = $_POST['address'];

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO student_register (firstname, lastname, email, password, age, gender, course, schoolid, yearlevel, number, address, status)
              VALUES (:firstname, :lastname, :email, :password, :age, :gender, :course, :schoolid, :yearlevel, :number, :address, 'Active')";
    $query_run = $pdo->prepare($query);

    $data = [
        ':firstname' => $firstname,
        ':lastname' => $lastname,
        ':email' => $email,
        ':password' => $hashedPassword,
        ':age' => $age,
        ':gender' => $gender,
        ':course' => $course,
        ':schoolid' => $schoolid,
        ':yearlevel' => $yearlevel,
        ':number' => $number,
        ':address' => $address,
    ];

    $query_execute = $query_run->execute($data);

    if ($query_execute) {
        $_SESSION['message'] = "Registered Successfully";
        header('Location: ../patient_login.php');
        exit(0);
    } else {
        $_SESSION['message'] = "Registration Failed";
        header('Location: ../patient-signup.php');
        exit(0);
    }
}

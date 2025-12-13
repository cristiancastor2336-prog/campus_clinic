<?php
session_start();
include('../../patient-info/patient-php/student-conn/signup_conn.php');

if (isset($_POST['signup'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $specialization = $_POST['specialization'];
    $number = $_POST['number'];
    $address = $_POST['address'];


    $query = "INSERT INTO doctor_info (firstname, lastname, email, password, age, gender, specialization, number, address, status)
              VALUES (:firstname, :lastname, :email, :password, :age, :gender, :specialization, :number, :address, 'Active')";
    $query_run = $pdo->prepare($query);

    $data = [
        ':firstname' => $firstname,
        ':lastname' => $lastname,
        ':email' => $email,
        ':password' => $password,
        ':age' => $age,
        ':gender' => $gender,
        ':specialization' => $specialization,
        ':number' => $number,
        ':address' => $address,
    ];

    $query_execute = $query_run->execute($data);

    if ($query_execute) {
        $_SESSION['message'] = "Registered Successfully";
        header('Location: ../doctor_login.php');
        exit(0);
    } else {
        $_SESSION['message'] = "Registration Failed";
        header('Location: ../doctor_signup.php');
        exit(0);
    }
}

<?php
session_start();
include('doctor-conn/doctor_conn.php');

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $sql = "SELECT * FROM doctor_info WHERE email = ? AND password = ?";
        $query = $conn->prepare($sql);
        $query->execute([$email, $password]);
        $user = $query->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($user['status'] === 'Deactive') {
                echo "<script>
                        alert('Your account has been deactivated. Please contact the administrator.');
                        window.location='../doctor_login.php';
                      </script>";
                exit();
            }

            $_SESSION['doctorid'] = $user['doctorid'];
            $_SESSION['firstname'] = $user['firstname'];
            $_SESSION['lastname'] = $user['lastname'];

            header("Location: ../doctor_dashboard.php");
            exit();
        } else {
            echo "<script>
                    alert('Invalid email or password!');
                    window.location='../doctor_login.php';
                  </script>";
            exit();
        }
    } else {
        echo "<script>
                alert('Please complete the required fields!');
                window.location='../doctor_login.php';
              </script>";
        exit();
    }
}

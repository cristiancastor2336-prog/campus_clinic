<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student | Login</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            padding: 30px;
        }

        .login-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-text-title {
            color: #333;
            font-size: 24px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            border-color: #4a90e2;
            outline: none;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: #4a90e2;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }

        .login-btn:hover {
            background-color: #3a7bc8;
        }

        .line {
            text-align: center;
            margin: 25px 0;
            position: relative;
            color: #777;
            font-size: 14px;
        }

        .line::before,
        .line::after {
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background-color: #ddd;
        }

        .line::before {
            left: 0;
        }

        .line::after {
            right: 0;
        }

        .logo-doctor-admin {
            margin-top: 20px;
        }

        .container-image {
            text-align: center;
            margin-bottom: 15px;
        }

        .doctor-logo,
        .admin-logo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 8px;
            border: 2px solid #eee;
            transition: border-color 0.3s;
        }

        .doctor-logo:hover,
        .admin-logo:hover {
            border-color: #4a90e2;
        }

        .doctor-title,
        .admin-title {
            font-size: 14px;
            color: #555;
            margin: 0;
        }

        .signup-text {
            text-align: center;
            margin-top: 25px;
            color: #7f8c8d;
            font-size: 15px;
        }

        .signup-text a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .signup-text a:hover {
            color: #2980b9;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
    </style>
</head>

<body>
    <div class="login-container fade-in">
        <div class="login-title">
            <h1 class="login-text-title">Student</h1>
        </div>

        <form class="login-form" id="loginForm" action="patient-php/student_login.php" method="POST">
            <div class="form-group">
                <label for="user-name">Email Address</label>
                <input type="email" id="user-name" name="email" placeholder="Enter Email Address" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="user-password" name="password" placeholder="Enter your Password" required>
            </div>
            <button type="submit" class="login-btn" name="login" id="loginBtn">Login</button>
        </form>
        <div class="line">Or you are the Doctor or Admin?</div>
        <div class="logo-doctor-and-admin">
            <div class="row">
                <div class="col-md-6 container-image">
                    <a class="doctor-link" href="../doctor_info/doctor_login.php">
                        <img class="doctor-logo" src="img/doctor-logo-login.png" alt="Doctor Login">
                    </a>
                    <p class="doctor-title">Doctor</p>
                </div>
                <div class="col-md-6 container-image">
                    <a class="admin-link" href="../secretary-info/secretary_login.php">
                        <img class="admin-logo" src="img/admin-logo-login.png" alt="Admin Login">
                    </a>
                    <p class="admin-title">Admin</p>
                </div>
            </div>
        </div>
        <p class="signup-text">Don't have an account? <a href="patient_signup.php">Sign up here</a></p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('.login-container');
            rows.forEach((row, index) => {
                row.style.animationDelay = (index * 0.1) + 's';
            });
        });
    </script>
</body>

</html>
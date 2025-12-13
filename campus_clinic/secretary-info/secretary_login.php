<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Login</title>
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
            background-color: black;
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
            background-color: black;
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

        .logo-doctor-student {
            margin-top: 20px;
        }

        .container-image {
            text-align: center;
            margin-bottom: 15px;
        }

        .doctor-logo,
        .student-logo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 8px;
            border: 2px solid #eee;
            transition: border-color 0.3s;
        }

        .doctor-logo:hover,
        .student-logo:hover {
            border-color: #4a90e2;
        }

        .doctor-title,
        .student-title {
            font-size: 14px;
            color: #555;
            margin: 0;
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
            <h1 class="login-text-title">Admin</h1>
        </div>

        <form action="secretary-php/secretary_login_conn.php" method="POST" id="loginForm" class="login-form">
            <div class="form-group">
                <label for="secretaryUsername">Username</label>
                <input type="text" name="username" id="secretaryUsername" placeholder="Enter Username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Enter your Password" id="password" required>
            </div>
            <button type="submit" name="login" class="login-btn" id="loginBtn">Login</button>
        </form>
        <div class="line">Or you are the Student or Doctor</div>
        <div class="logo-student-doctor">
            <div class="row">
                <div class="col-md-6 container-image">
                    <a class="student-link" href="../patient-info/patient_login.php">
                        <img class="student-logo" src="img/student-logo.png" alt="Student Login">
                    </a>
                    <p class="student-title">Student</p>
                </div>
                <div class="col-md-6 container-image">
                    <a href="../doctor_info/doctor_login.php" class="doctor-link">
                        <img class="doctor-logo" src="img/doctor-logo-login.png" alt="Doctor Login">
                    </a>
                    <p class="doctor-title">Doctor</p>
                </div>
            </div>
        </div>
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
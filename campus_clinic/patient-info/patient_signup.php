<?php
session_start();
include('patient-php/student-conn/signup_conn.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Sign Up</title>
    <link rel="stylesheet" href="patient-style/patient-login-and-sign-up.css?v=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="sign-up-container">
        <h1 class="sign-up-title">Sign Up</h1>

        <form class="sign-up-form" id="signUpForm" action="patient-php/student_signup.php" method="POST">

            <div class="form-step active" id="step1">
                <div class="form-group">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6" style="margin-left: -12px; margin-right: 12px;">
                                <label for="patient-firstname">First Name</label>
                                <input name="firstname" type="text" id="patient-firstname" placeholder="Enter First Name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="patient-lastname">Last Name</label>
                                <input type="text" name="lastname" id="patient-lastname" placeholder="Enter Last Name" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="patient-email">Email Address</label>
                    <input type="email" name="email" id="patient-email" placeholder="Enter Email Address" required>
                    <small id="emailMessage" style="font-size: 14px; display: block; margin-top: 5px;"></small>
                </div>

                <div class="form-group">
                    <label for="patient-password">Create Password</label>
                    <input type="password" name="password" id="patient-password" placeholder="Enter Password" required>
                </div>

                <div class="form-group">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6" style="margin-left: -12px; margin-right: 12px;">
                                <label for="patient-age">Age</label>
                                <select id="patient-age" name="age" class="age-select" required>
                                    <option value="">Select Age</option>
                                    <?php for ($i = 10; $i <= 100; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="patient-gender">Gender</label>
                                <select name="gender" id="patient-gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="btn-container">
                    <div></div>
                    <button type="button" class="next-button" id="nextBtn">Next</button>
                </div>
            </div>

            <div class="form-step" id="step2">
                <div class="form-group">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6" id="student-course">
                                <label for="patient-course">Course</label>
                                <select name="course" id="patient-course" required>
                                    <option value="">Select Course</option>
                                    <option value="Information Tech.">Information Tech.</option>
                                    <option value="Criminology">Criminology</option>
                                    <option value="Industrial Tech.">Industrial Tech.</option>
                                    <option value="Education">Education</option>
                                    <option value="Hospitality Manage.">Hospitality Manage.</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="studentId">School ID</label>
                                <input type="text" name="schoolid" id="studentId" placeholder="e.g., 23-1322" required maxlength="7" pattern="\d{2}-\d{4}">
                                <small id="schoolIdMessage" style="font-size: 14px; display: block; margin-top: 5px;"></small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="patient-year-level">Year Level</label>
                    <select name="yearlevel" id="patient-year-level" required>
                        <option value="">Select Year Level</option>
                        <option value="4">4th Year</option>
                        <option value="3">3rd Year</option>
                        <option value="2">2nd Year</option>
                        <option value="1">1st Year</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="patient-contact-number">Phone No.</label>
                    <input type="text" name="number" id="patient-contact-number" placeholder="Enter Your Phone No." required>
                </div>

                <div class="form-group">
                    <label for="patient-address">Address</label>
                    <input type="text" name="address" id="patient-address" placeholder="Enter Your Address" required>
                </div>

                <div class="btn-container">
                    <div class="row">
                        <div class="col-md-6">
                            <button type="button" class="prev-button" id="prevBtn">Previous</button>
                        </div>
                        <div class="col-md-6">
                            <button class="sign-up-button" type="submit" name="signup" id="signupBtn">Sign Up</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <p class="signup-text">Already have an account? <a href="patient_login.php">Login here</a></p>
    </div>



    <script src="patient-js/patient-login-and-sign-up.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
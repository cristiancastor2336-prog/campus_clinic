<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Sign Up</title>
    <link rel="stylesheet" href="doctor-style/signup.css?v=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="sign-up-container">
        <h1 class="sign-up-title">Sign Up</h1>

        <form class="sign-up-form" id="signUpForm" action="doctor-php/signup.php" method="POST">

            <!-- STEP 1 -->
            <div class="form-step active" id="step1">
                <div class="form-group">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6" style="margin-left: -12px; margin-right: 12px;">
                                <label for="firstname">First Name</label>
                                <input name="firstname" type="text" id="firstname" placeholder="Enter First Name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lastname">Last Name</label>
                                <input type="text" name="lastname" id="lastname" placeholder="Enter Last Name" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="doctor-email">Email Address</label>
                    <input type="email" name="email" id="doctor-email" placeholder="Enter Email Address" required>
                    <small id="emailMessage" style="font-size: 14px; display: block; margin-top: 5px;"></small>
                </div>

                <div class="form-group">
                    <label for="doctor-password">Create Password</label>
                    <input type="password" name="password" id="doctor-password" placeholder="Enter Password" required>
                </div>

                <div class="form-group">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6" style="margin-left: -12px; margin-right: 12px;">
                                <label for="doctor-age">Age</label>
                                <select id="doctor-age" name="age" class="age-select" required>
                                    <option value="">Select Age</option>
                                    <?php for ($i = 10; $i <= 100; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="doctor-gender">Gender</label>
                                <select name="gender" id="doctor-gender" required>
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

            <!-- STEP 2 -->
            <div class="form-step" id="step2">
                <div class="form-group">
                    <label for="specialization">Specialization</label>
                    <select name="specialization" id="specialization" required>
                        <option value="">Select Specialization</option>
                        <option value="Dentist">Dentist</option>
                        <option value="General Check-up">General Check-up</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="doctor-contact-number">Phone No.</label>
                    <input type="text" name="number" id="doctor-contact-number" placeholder="Enter Your Phone No." required>
                </div>

                <div class="form-group">
                    <label for="doctor-address">Address</label>
                    <input type="text" name="address" id="doctor-address" placeholder="Enter Your Address" required>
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

        <p class="signup-text">Already have an account? <a href="doctor_login.php">Login here</a></p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const step1 = document.getElementById('step1');
            const step2 = document.getElementById('step2');
            const nextBtn = document.getElementById('nextBtn');
            const prevBtn = document.getElementById('prevBtn');
            const emailInput = document.getElementById('doctor-email');
            const emailMessage = document.getElementById('emailMessage');

            emailInput.addEventListener('input', function() {
                const email = this.value.trim();

                if (email === '') {
                    emailMessage.textContent = '';
                    nextBtn.disabled = false;
                    return;
                }

                if (email.length > 5 && email.includes('@')) {
                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', 'doctor-php/email_validation.php', true);
                    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                    xhr.onload = function() {
                        if (xhr.responseText.trim() === 'exists') {
                            emailMessage.textContent = 'Email already exists.';
                            emailMessage.style.color = 'red';
                            nextBtn.disabled = true;
                        } else {
                            emailMessage.textContent = '';
                            nextBtn.disabled = false;
                        }
                    };
                    xhr.send('email=' + encodeURIComponent(email));
                } else {
                    emailMessage.textContent = 'Enter a valid email address.';
                    emailMessage.style.color = 'red';
                    nextBtn.disabled = true;
                }
            });

            nextBtn.addEventListener('click', function() {
                const firstName = document.getElementById('firstname').value.trim();
                const lastName = document.getElementById('lastname').value.trim();
                const email = document.getElementById('doctor-email').value.trim();
                const password = document.getElementById('doctor-password').value.trim();
                const age = document.getElementById('doctor-age').value;
                const gender = document.getElementById('doctor-gender').value;

                if (!firstName || !lastName || !email || !password || !age || !gender) {
                    alert('Please fill up the form to proceed.');
                    return;
                }

                step1.classList.remove('active');
                step2.classList.add('active');
            });

            prevBtn.addEventListener('click', function() {
                step2.classList.remove('active');
                step1.classList.add('active');
            });

            document.getElementById('signUpForm').addEventListener('submit', function(e) {
                const specialization = document.getElementById('specialization').value;
                const contact = document.getElementById('doctor-contact-number').value;
                const address = document.getElementById('doctor-address').value;

                if (!specialization || !contact || !address) {
                    e.preventDefault();
                    alert('Please fill up all fields.');
                    return;
                }
            });
        });
    </script>
</body>

</html>
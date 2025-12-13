<?php
session_start();
include('../patient-info/patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['doctorid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
    header("Location: doctor_login.php");
    exit();
}
include('doctor-php/doctor_record_conn.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Records | Campus Clinic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="doctor-style/doctor_record.css?v=1.0"> -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        <?php include 'doctor-style/doctor_record.css'; ?>
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <img src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png" alt="Clinic Logo">
                <h3>Campus Clinic</h3>
            </div>
        </div>

        <nav class="sidebar-menu">
            <ul>
                <li><a href="doctor_dashboard.php">Dashboard</a></li>
                <li><a href="doctor_appointment.php">Appointments</a></li>
                <li class="active"><a href="doctor_record.php">Medical</a></li>
                <li><a href="all_record.php">Records</a></li>
            </ul>
            <div class="logout">
                <a href="doctor-php/logout.php">Logout</a>
            </div>
        </nav>
    </aside>

    <main class="content">
        <header>
            <h2>Medicals</h2>
            <div class="search-box">
                <i class="fi fi-rs-search"></i>
                <input type="search" id="searchInput" placeholder="Search...">
            </div>

            <div class="profile">
                <div class="profile-circle">
                    <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1) . substr($_SESSION['lastname'], 0, 1)); ?>
                </div>
                <div>
                    <strong>Dr. <?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></strong>
                </div>
            </div>
        </header>

        <div class="container">
            <?php if (!isset($_SESSION['selected_appointment_id'])): ?>
                <h3 class="appointment-title fade-in">Completed Appointments</h3>

                <?php if (count($appointments) > 0): ?>
                    <div class="patients-list fade-in">
                        <?php foreach ($appointments as $appointment): ?>
                            <div class="patient-card appointment-row"
                                data-student-name="<?php echo strtolower($appointment['student_name']); ?>"
                                data-date="<?php echo strtolower($appointment['date']); ?>"
                                data-type="<?php echo strtolower($appointment['type']); ?>"
                                data-status="<?php echo strtolower($appointment['status']); ?>">
                                <div class="patient-info">
                                    <div class="patient-details">
                                        <h5><?php echo htmlspecialchars($appointment['student_name']); ?></h5>
                                        <div class="appointment-details">
                                            <strong>Date:</strong> <?php echo htmlspecialchars(date("M j, Y", strtotime($appointment['date']))) ?> |
                                            <strong>Time:</strong> <?php echo htmlspecialchars(date("g:i A", strtotime($appointment['time']))) ?> |
                                            <strong>Type:</strong> <?php echo htmlspecialchars($appointment['type']); ?>
                                        </div>
                                        <div class="action-buttons">
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['appointmentid']; ?>">
                                                <button type="submit" class="select-patient-btn">
                                                    Select Patient for Result
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-records">
                        <i class="fi fi-rs-file"></i>
                        <h4>No Completed Appointments</h4>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <?php
                $selected_appointment = null;
                foreach ($appointments as $app) {
                    if ($app['appointmentid'] == $_SESSION['selected_appointment_id']) {
                        $selected_appointment = $app;
                        break;
                    }
                }
                ?>

                <form method="POST" class="mb-3">
                    <input type="hidden" name="clear_selection" value="1">
                    <button type="submit" class="back-to-list-btn">
                        ← Back to Patient List
                    </button>
                </form>

                <div class="selected-patient-info fade-in">
                    <h4>Selected Patient for Medical Result</h4>
                    <h5><?php echo htmlspecialchars($selected_appointment['student_name']); ?></h5>
                    <p><strong>Date:</strong> <?php echo htmlspecialchars(date("M j, Y", strtotime($selected_appointment['date']))) ?> |
                        <strong>Time:</strong> <?php echo htmlspecialchars(date("g:i A", strtotime($selected_appointment['time']))) ?> |
                        <strong>Type:</strong> <?php echo htmlspecialchars($selected_appointment['type']); ?>
                    </p>
                </div>

                <div class="mt-4 fade-in">
                    <h3>Medical Result Form</h3>

                    <?php if ($specialization === 'Dentist'): ?>
                        <form method="POST" action="doctor-php/dentist_result.php">
                            <input type="hidden" name="appointment_id" value="<?php echo $_SESSION['selected_appointment_id']; ?>">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Gum Color</label>
                                    <select name="gum_color" class="form-control" required>
                                        <option value="" disabled selected>Select condition</option>
                                        <option value="normal">Normal</option>
                                        <option value="red">Red</option>
                                        <option value="inflamed">Inflamed</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Gum Bleeding</label>
                                    <select name="gum_bleeding" class="form-control" required>
                                        <option value="" disabled selected>Select condition</option>
                                        <option value="yes">Yes</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Tartar Level</label>
                                    <select name="tartar_level" class="form-control" required>
                                        <option value="" disabled selected>Select condition</option>
                                        <option value="none">None</option>
                                        <option value="mild">Mild</option>
                                        <option value="heavy">Heavy</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Cavities</label>
                                    <select name="cavities" class="form-control" required>
                                        <option value="" disabled selected>Select condition</option>
                                        <option value="none">None</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3 or more</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Tooth Condition</label>
                                    <select name="tooth_condition" class="form-control" required>
                                        <option value="" disabled selected>Select condition</option>
                                        <option value="normal">Normal</option>
                                        <option value="cracked">Cracked</option>
                                        <option value="fractured">Fractured</option>
                                        <option value="worn_out">Worn Out</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Missing Teeth</label>
                                    <select name="missing_teeth" class="form-control" required>
                                        <option value="" disabled selected>Select condition</option>
                                        <option value="none">None</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3 or more</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Remarks</label>
                                <textarea name="remarks" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Over All</label>
                                <select name="status" class="form-control" required>
                                    <option value="" disabled selected>Result</option>
                                    <option value="good">Good</option>
                                    <option value="bad">Bad</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Dental Result</button>
                        </form>

                    <?php elseif ($specialization === 'General Check-up'): ?>
                        <form method="POST" action="doctor-php/save_checkup_result.php">
                            <input type="hidden" name="appointment_id" value="<?php echo $_SESSION['selected_appointment_id']; ?>">
                            <div class="form-group">
                                <label>Blood Pressure</label>
                                <input type="text" name="blood" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Temperature</label>
                                <input type="text" name="temperature" class="form-control" required>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Height</label>
                                    <input type="text" name="height" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Weight</label>
                                    <input type="text" name="weight" class="form-control" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Heart Condition</label>
                                    <select name="heart" class="form-control" required>
                                        <option value="" disabled selected>Select condition</option>
                                        <option value="normal">Normal</option>
                                        <option value="fast">Fast heartbeat</option>
                                        <option value="slow">Slow heartbeat</option>
                                        <option value="irregular">Irregular heartbeat</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Lung Condition</label>
                                    <select name="lung" class="form-control" required>
                                        <option value="" disabled selected>Select condition</option>
                                        <option value="normal">Normal</option>
                                        <option value="shortness_of_breath">Shortness of Breath</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Skin Condition</label>
                                    <select name="skin" class="form-control" required>
                                        <option value="" disabled selected>Select condition</option>
                                        <option value="normal">Normal</option>
                                        <option value="pale">Pale</option>
                                        <option value="rash">Rash</option>
                                        <option value="dry">Dry</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Appearance</label>
                                    <select name="appearance" class="form-control" required>
                                        <option value="" disabled selected>Select appearance</option>
                                        <option value="healthy">Healthy</option>
                                        <option value="tired">Tired</option>
                                        <option value="ill">Ill</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Findings</label>
                                <textarea name="finding" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Over All</label>
                                <select name="status" class="form-control" required>
                                    <option value="" disabled selected>Result</option>
                                    <option value="good">Good</option>
                                    <option value="bad">Bad</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Check-up Result</button>
                        </form>

                    <?php else: ?>
                        <div class="alert alert-warning">
                            No form available for specialization: <b><?php echo htmlspecialchars($specialization); ?></b>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script src="doctor-js/doctor_record.js"></script>

</body>

</html>
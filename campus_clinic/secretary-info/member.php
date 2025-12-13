<?php
session_start();
include('../patient-info/patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['adminid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
    header("Location: ../secretary_login.php");
    exit();
}
include('secretary-php/member_func.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Campus Clinic Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="secretary-style/member_style.css?v=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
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
                <li><a href="secretary_dashboard.php">Dashboard</a></li>
                <li><a href="secretary_appointments.php">Appointments</a></li>
                <!-- <li><a href="">Messages</a></li> -->
                <li><a href="med.php">Medicine</a></li>
                <li><a href="student_request.php">Request</a></li>
                <li class="active"><a href="member.php">Members</a></li>
            </ul>
            <div class="logout">
                <a href="secretary-php/logout.php">Logout</a>
            </div>
        </nav>
    </aside>

    <main class="content">
        <header>
            <h2>Members</h2>
            <div class="search-box">
                <i class="fi fi-rs-search"></i>
                <input type="search" id="searchInput" placeholder="Search...">
            </div>

            <div class="profile">
                <div class="profile-circle">
                    <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1) . substr($_SESSION['lastname'], 0, 1)); ?>
                </div>
                <div>
                    <strong><?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></strong><br>
                </div>
            </div>
        </header>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <div class="tab-navigation fade-in">
            <button class="tab-button active" data-tab="doctors">Doctors</button>
            <button class="tab-button" data-tab="patients">Patients</button>
        </div>

        <!-- Doctors Tab -->
        <div id="doctors-tab" class="tab-content active fade-in">
            <h3 class="section-title">Doctors</h3>
            <div class="members-table">
                <div class="table-responsive">
                    <table class="table table-hover" id="doctorsTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Specialization</th>
                                <th>Gender</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="doctorsTbody">
                            <?php if (count($doctors) > 0): ?>
                                <?php foreach ($doctors as $doctor): ?>
                                    <tr class="doctor-row"
                                        data-name="<?php echo htmlspecialchars(strtolower($doctor['firstname'] . ' ' . $doctor['lastname'])); ?>"
                                        data-specialization="<?php echo htmlspecialchars(strtolower($doctor['specialization'] ?? '')); ?>"
                                        data-age="<?php echo htmlspecialchars(strtolower($doctor['age'] ?? '')); ?>"
                                        data-gender="<?php echo htmlspecialchars(strtolower($doctor['gender'] ?? '')); ?>"
                                        data-status="<?php echo htmlspecialchars(strtolower($doctor['status'])); ?>">
                                        <td>Dr. <?php echo htmlspecialchars($doctor['firstname'] . ' ' . $doctor['lastname']); ?></td>
                                        <td><?php echo htmlspecialchars($doctor['age'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($doctor['specialization'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($doctor['gender'] ?? 'N/A'); ?></td>
                                        <td>
                                            <span class="<?php echo ($doctor['status'] == 'Active') ? 'status-active' : 'status-deactive'; ?>">
                                                <?php echo htmlspecialchars($doctor['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="id" value="<?php echo $doctor['doctorid']; ?>">
                                                <input type="hidden" name="table" value="doctor_info">
                                                <input type="hidden" name="current_status" value="<?php echo $doctor['status']; ?>">
                                                <button type="submit" name="update_status" class="btn-status <?php echo ($doctor['status'] == 'Active') ? 'btn-active' : 'btn-deactive'; ?>">
                                                    <?php echo ($doctor['status'] == 'Active') ? 'Deactivate' : 'Activate'; ?>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="fi fi-rs-user-md"></i>
                                        <p>No doctors found in the system.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Patients Tab -->
        <div id="patients-tab" class="tab-content">
            <h3 class="section-title">Patients</h3>
            <div class="members-table">
                <div class="table-responsive">
                    <table class="table table-hover" id="patientsTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>School ID</th>
                                <th>Course</th>
                                <th>Year Level</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="patientsTbody">
                            <?php if (count($students) > 0): ?>
                                <?php foreach ($students as $student): ?>
                                    <tr class="patient-row"
                                        data-name="<?php echo htmlspecialchars(strtolower($student['firstname'] . ' ' . $student['lastname'])); ?>"
                                        data-schoolid="<?php echo htmlspecialchars(strtolower($student['schoolid'])); ?>"
                                        data-course="<?php echo htmlspecialchars(strtolower($student['course'] ?? '')); ?>"
                                        data-yearlevel="<?php echo htmlspecialchars(strtolower($student['yearlevel'] ?? '')); ?>"
                                        data-status="<?php echo htmlspecialchars(strtolower($student['status'])); ?>">
                                        <td><?php echo htmlspecialchars($student['firstname'] . ' ' . $student['lastname']); ?></td>
                                        <td><?php echo htmlspecialchars($student['schoolid']); ?></td>
                                        <td><?php echo htmlspecialchars($student['course'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($student['yearlevel'] ?? 'N/A'); ?></td>
                                        <td>
                                            <span class="<?php echo ($student['status'] == 'Active') ? 'status-active' : 'status-deactive'; ?>">
                                                <?php echo htmlspecialchars($student['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="id" value="<?php echo $student['student_id']; ?>">
                                                <input type="hidden" name="table" value="student_register">
                                                <input type="hidden" name="current_status" value="<?php echo $student['status']; ?>">
                                                <button type="submit" name="update_status" class="btn-status <?php echo ($student['status'] == 'Active') ? 'btn-active' : 'btn-deactive'; ?>">
                                                    <?php echo ($student['status'] == 'Active') ? 'Deactivate' : 'Activate'; ?>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="fi fi-rs-users"></i>
                                        <p>No student patients found in the system.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script src="secretary-js/member_java.js"></script>
</body>

</html>
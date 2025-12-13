<?php
session_start();
include('../patient-info/patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['doctorid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
    header("Location: doctor_login.php");
    exit();
}

$doctor_id = $_SESSION['doctorid'];
$doctor_firstname = $_SESSION['firstname'];
$doctor_lastname = $_SESSION['lastname'];

// Check if we're viewing a specific record
$viewing_record = false;
$record_data = null;
$record_type = null;

if (isset($_GET['view_record']) && !empty($_GET['appointment_id'])) {
    $appointment_id = $_GET['appointment_id'];

    // Try to fetch general check-up record first
    $stmt = $conn->prepare("
        SELECT gc.*, a.date, a.time, a.type, a.reason,
               s.firstname AS student_firstname, 
               s.lastname AS student_lastname,
               s.schoolid AS student_id
        FROM general_checkup gc
        JOIN appointment a ON gc.appointmentid = a.appointmentid
        JOIN student_register s ON gc.studentfk = s.schoolid
        WHERE gc.appointmentid = :appointmentid AND gc.doctorfk = :doctorid
    ");
    $stmt->bindParam(':appointmentid', $appointment_id);
    $stmt->bindParam(':doctorid', $doctor_id);
    $stmt->execute();
    $record_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($record_data) {
        $viewing_record = true;
        $record_type = "general";
    } else {
        // If no general check-up record found, try dentist record
        $stmt = $conn->prepare("
            SELECT d.*, a.date, a.time, a.type, a.reason,
                   s.firstname AS student_firstname, 
                   s.lastname AS student_lastname,
                   s.schoolid AS student_id
            FROM dentist d
            JOIN appointment a ON d.appointmentid = a.appointmentid
            JOIN student_register s ON d.studentfk = s.schoolid
            WHERE d.appointmentid = :appointmentid AND d.doctorfk = :doctorid
        ");
        $stmt->bindParam(':appointmentid', $appointment_id);
        $stmt->bindParam(':doctorid', $doctor_id);
        $stmt->execute();
        $record_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($record_data) {
            $viewing_record = true;
            $record_type = "dentist";
        } else {
            $viewing_record = true;
            $record_type = "not_found";
        }
    }
}

// If not viewing a specific record, get the list of appointments
if (!$viewing_record) {
    $stmt = $conn->prepare("
        SELECT DISTINCT a.appointmentid, a.date, a.time, a.type, a.reason, a.status,
               s.firstname AS student_firstname, 
               s.lastname AS student_lastname
        FROM appointment a
        JOIN student_register s ON a.studentfk = s.schoolid
        WHERE a.doctorfk = :doctorid AND a.status = 'Done'
        ORDER BY a.date DESC, a.time DESC
    ");
    $stmt->bindParam(':doctorid', $doctor_id);
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Records | Campus Clinic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="doctor-style/all_record.css?v=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-rounded/css/uicons-solid-rounded.css'>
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
                <li><a href="doctor_dashboard.php">Dashboard</a></li>
                <li><a href="doctor_appointment.php">Appointments</a></li>
                <li><a href="doctor_record.php">Medical</a></li>
                <li class="active"><a href="">Records</a></li>
            </ul>
            <div class="logout">
                <a href="doctor-php/logout.php">Logout</a>
            </div>
        </nav>
    </aside>

    <main class="content">
        <header>
            <h2>Records</h2>
            <div class="search-box">
                <i class="fi fi-rs-search"></i>
                <input type="search" id="searchInput" placeholder="Search...">
            </div>

            <div class="profile">
                <div class="profile-circle">
                    <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1) . substr($_SESSION['lastname'], 0, 1)); ?>
                </div>
                <div>
                    <strong>Dr. <?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></strong><br>
                </div>
            </div>
        </header>

        <?php if ($viewing_record): ?>
            <div class="record-container fade-in">
                <div class="record-header">
                    <h3>Medical Record Details</h3>
                    <a href="all_record.php" class="btn btn-secondary back-btn">
                        <i class="fi fi-rs-arrow-left"></i> Back to Records
                    </a>
                </div>

                <?php if ($record_type == "general" && $record_data): ?>
                    <div class="record-section">
                        <h4>Patient Information</h4>
                        <div class="record-details">
                            <div class="record-item">
                                <div class="record-label">Student Name</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['student_firstname'] . ' ' . $record_data['student_lastname']) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Student ID</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['student_id']) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Appointment Date</div>
                                <div class="record-value"><?= htmlspecialchars(date("M j, Y", strtotime($record_data['date']))) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Appointment Time</div>
                                <div class="record-value"><?= htmlspecialchars(date("g:i A", strtotime($record_data['time']))) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="record-section">
                        <h4>Vital Signs</h4>
                        <div class="record-details">
                            <div class="record-item">
                                <div class="record-label">Blood Pressure</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['blood'] ?? 'Not recorded') ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Temperature</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['temperature'] ?? 'Not recorded') ?> °C</div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Height</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['height'] ?? 'Not recorded') ?> cm</div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Weight</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['weight'] ?? 'Not recorded') ?> kg</div>
                            </div>
                        </div>
                    </div>

                    <div class="record-section">
                        <h4>Physical Examination</h4>
                        <div class="record-details">
                            <div class="record-item">
                                <div class="record-label">Heart Condition</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['heart'] ?? 'Not recorded') ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Lung Condition</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['lung'] ?? 'Not recorded') ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Skin Condition</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['skin'] ?? 'Not recorded') ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">General Appearance</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['appearance'] ?? 'Not recorded') ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="record-section">
                        <h4>Assessment & Findings</h4>
                        <div class="record-details">
                            <div class="record-item" style="grid-column: 1 / -1;">
                                <div class="record-label">Findings</div>
                                <div class="record-value"><?= nl2br(htmlspecialchars($record_data['finding'] ?? 'No findings recorded')) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Overall Status</div>
                                <div class="record-value">
                                    <?php
                                    $status = $record_data['status'] ?? 'Not assessed';
                                    $badge_class = '';
                                    if ($status == 'Normal') $badge_class = 'badge-success';
                                    elseif ($status == 'Critical') $badge_class = 'badge-danger';
                                    else $badge_class = 'badge-info';
                                    ?>
                                    <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($status) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php elseif ($record_type == "dentist" && $record_data): ?>
                    <div class="record-section">
                        <h4>Patient Information</h4>
                        <div class="record-details">
                            <div class="record-item">
                                <div class="record-label">Student Name</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['student_firstname'] . ' ' . $record_data['student_lastname']) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Student ID</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['student_id']) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Appointment Date</div>
                                <div class="record-value"><?= htmlspecialchars(date("M j, Y", strtotime($record_data['date']))) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Appointment Time</div>
                                <div class="record-value"><?= htmlspecialchars(date("g:i A", strtotime($record_data['time']))) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="record-section">
                        <h4>Dental Examination</h4>
                        <div class="record-details">
                            <div class="record-item">
                                <div class="record-label">Gum Color</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['gum_color'] ?? 'Not recorded') ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Gum Bleeding</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['gum_bleeding'] ?? 'Not recorded') ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Tartar Level</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['tartar_level'] ?? 'Not recorded') ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Cavities</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['cavities'] ?? 'Not recorded') ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="record-section">
                        <h4>Tooth Condition</h4>
                        <div class="record-details">
                            <div class="record-item">
                                <div class="record-label">Tooth Condition</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['tooth_condition'] ?? 'Not recorded') ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Missing Teeth</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['missing_teeth'] ?? 'Not recorded') ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="record-section">
                        <h4>Assessment & Remarks</h4>
                        <div class="record-details">
                            <div class="record-item" style="grid-column: 1 / -1;">
                                <div class="record-label">Dentist Remarks</div>
                                <div class="record-value"><?= nl2br(htmlspecialchars($record_data['remarks'] ?? 'No remarks recorded')) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Overall Dental Status</div>
                                <div class="record-value">
                                    <?php
                                    $status = $record_data['status'] ?? 'Not assessed';
                                    $badge_class = '';
                                    if ($status == 'Good') $badge_class = 'badge-success';
                                    elseif ($status == 'Poor') $badge_class = 'badge-danger';
                                    elseif ($status == 'Fair') $badge_class = 'badge-warning';
                                    else $badge_class = 'badge-info';
                                    ?>
                                    <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($status) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="no-record">
                        <i class="fi fi-rs-file-unknown"></i>
                        <h4>Record Not Found</h4>
                        <p>No medical record found for this appointment.</p>
                    </div>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <div class="table-container">
                <table class="table">
                    <thead class="head fade-in">
                        <tr>
                            <th>Student Name</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="appointmentsTable">
                        <?php if ($appointments): ?>
                            <?php foreach ($appointments as $row): ?>
                                <tr class="appointment-row fade-in"
                                    data-student-name="<?= htmlspecialchars(strtolower($row['student_firstname'] . ' ' . $row['student_lastname'])) ?>"
                                    data-date="<?= htmlspecialchars(strtolower(date("M j, Y", strtotime($row['date'])))) ?>"
                                    data-type="<?= htmlspecialchars(strtolower($row['type'])) ?>"
                                    data-status="<?= htmlspecialchars(strtolower($row['status'])) ?>">
                                    <td><?= htmlspecialchars($row['student_firstname'] . ' ' . $row['student_lastname']) ?></td>
                                    <td><?= htmlspecialchars(date("M j, Y", strtotime($row['date']))) ?><br><?= htmlspecialchars(date("g:i A", strtotime($row['time']))) ?></td>
                                    <td><?= htmlspecialchars($row['type']) ?></td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#reasonModal<?= $row['appointmentid'] ?>">
                                            <i class="fi fi-rs-envelope-open"></i>
                                        </button>
                                    </td>
                                    <td><span class="badge badge-info">Done</span></td>
                                    <td>
                                        <a href="?view_record=true&appointment_id=<?= $row['appointmentid'] ?>" class="btn btn-primary btn-sm view-record-btn">
                                            View Record
                                        </a>
                                    </td>
                                </tr>

                                <div class="modal fade" id="reasonModal<?= $row['appointmentid'] ?>" tabindex="-1" role="dialog" aria-labelledby="reasonModalLabel<?= $row['appointmentid'] ?>" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="reasonModalLabel<?= $row['appointmentid'] ?>">Reason for Appointment</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p><?= nl2br(htmlspecialchars($row['reason'])) ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No completed appointments found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script>
        const viewingRecord = <?php echo $viewing_record ? 'true' : 'false'; ?>;
    </script>
    <script src="doctor-js/all_record.js"></script>
</body>

</html>
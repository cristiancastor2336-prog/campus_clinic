<?php
session_start();
include('patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['firstname'], $_SESSION['schoolid'], $_SESSION['lastname'])) {
    header("Location: patient_login.php");
    exit();
}

$student_id = $_SESSION['schoolid'];
$student_firstname = $_SESSION['firstname'];
$student_lastname = $_SESSION['lastname'];

$viewing_record = false;
$record_data = null;
$record_type = null;

if (isset($_GET['view_record']) && !empty($_GET['appointment_id'])) {
    $appointment_id = $_GET['appointment_id'];

    $stmt = $conn->prepare("
        SELECT gc.*, a.date, a.time, a.type, a.reason, a.status as appointment_status,
               d.firstname AS doctor_firstname, 
               d.lastname AS doctor_lastname
        FROM general_checkup gc
        JOIN appointment a ON gc.appointmentid = a.appointmentid
        JOIN doctor_info d ON gc.doctorfk = d.doctorid
        WHERE gc.appointmentid = :appointmentid AND gc.studentfk = :studentid
    ");
    $stmt->bindParam(':appointmentid', $appointment_id);
    $stmt->bindParam(':studentid', $student_id);
    $stmt->execute();
    $record_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($record_data) {
        $viewing_record = true;
        $record_type = "general";
    } else {
        $stmt = $conn->prepare("
            SELECT d.*, a.date, a.time, a.type, a.reason, a.status as appointment_status,
                   dr.firstname AS doctor_firstname, 
                   dr.lastname AS doctor_lastname
            FROM dentist d
            JOIN appointment a ON d.appointmentid = a.appointmentid
            JOIN doctor_info dr ON d.doctorfk = dr.doctorid
            WHERE d.appointmentid = :appointmentid AND d.studentfk = :studentid
        ");
        $stmt->bindParam(':appointmentid', $appointment_id);
        $stmt->bindParam(':studentid', $student_id);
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

if (!$viewing_record) {
    $stmt = $conn->prepare("
        SELECT a.appointmentid, a.date, a.time, a.type, a.reason, a.status,
               d.firstname AS doctor_firstname, 
               d.lastname AS doctor_lastname
        FROM appointment a
        JOIN doctor_info d ON a.doctorfk = d.doctorid
        WHERE a.studentfk = :studentid AND a.status = 'Done'
        ORDER BY a.date DESC, a.time DESC
    ");
    $stmt->bindParam(':studentid', $student_id);
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Medical Records | Campus Clinic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-rounded/css/uicons-solid-rounded.css'>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            top: 0;
            z-index: 100;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
        }

        .sidebar-header .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .sidebar-header img {
            width: 35px;
            height: 35px;
        }

        .sidebar-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #2b2b2b;
            margin-top: 10px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-right: 10px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: 25px;
        }

        .profile-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #2c3e50;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .logout i {
            font-size: 30px;
            cursor: pointer;
        }

        .logout a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            font-size: 15px;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        .logout {
            font-size: 30px;
            cursor: pointer;
            margin-left: 23px;
        }

        .main-content {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 50px;
            margin-top: 50px;
        }

        .page-header h1 {
            color: #2c3e50;
            margin: 0;
            font-weight: 600;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #6c757d;
            font-weight: 500;
            margin-right: -120px;
        }

        .back-btn:hover {
            color: #495057;
            text-decoration: none;
        }

        /* Record Container Styles */
        .record-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
            width: 1400px;
            margin-left: -120px;
        }

        .record-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
        }

        .record-header h3 {
            color: #2c3e50;
            margin: 0;
            font-weight: 600;
        }

        .record-section {
            margin-bottom: 30px;
        }

        .record-section h4 {
            color: #495057;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 1.1rem;
            padding-bottom: 8px;
            border-bottom: 1px solid #e9ecef;
        }

        .record-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .record-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .record-label {
            font-weight: 500;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .record-value {
            color: #2c3e50;
            font-weight: 500;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .table-container {
            background-color: #fff;
            margin-left: 20px;
            margin-right: 20px;
            border-radius: 15px;
            margin-left: -120px;
            width: 1400px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        table.table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        table.table thead th {
            background-color: #f3f4f6;
            color: #374151;
            font-weight: 600;
            border: none;
            padding: 14px 18px;
            text-align: left;
            white-space: nowrap;
        }


        table.table tbody tr {
            background: #fff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: #495057;
            padding: 15px;
        }

        table.table tbody td {
            border-top: none;
            padding: 14px 18px;
            vertical-align: middle;
            white-space: nowrap;
        }

        table.table tbody tr td:first-child {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        table.table tbody tr td:last-child {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        tbody tr:hover {
            background: #f6f8fa;
        }

        tbody td {
            padding: 12px 15px;
            vertical-align: middle;
            border-top: 1px solid #f0f0f0;
        }

        .view-record-btn {
            background-color: #3498db;
            border: none;
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .view-record-btn:hover {
            background-color: #2980b9;
        }

        .no-record {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .no-record i {
            font-size: 64px;
            margin-bottom: 20px;
            color: #dee2e6;
        }

        .no-record h4 {
            color: #6c757d;
            margin-bottom: 10px;
        }

        /* Animation */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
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

        .search-box {
            position: relative;
            margin-bottom: 20px;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .search-box input {
            padding-left: 40px;
            border-radius: 25px;
            border: 1px solid #dee2e6;
        }

        .page-header h1 {
            margin: -120px;
        }
    </style>
</head>

<body>
    <header>
        <div class="sidebar-header">
            <div class="logo">
                <a href="student_dashboard.php"><img src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png" alt="Clinic Logo"></a>
                <h3>Campus Clinic</h3>
            </div>
        </div>
        <div class="header-right">
            <div class="profile">
                <div class="profile-circle">
                    <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1) . substr($_SESSION['lastname'], 0, 1)); ?>
                </div>
                <div>
                    <strong><?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></strong><br>
                    <small>Student ID - <?php echo htmlspecialchars($_SESSION['schoolid']); ?></small>
                </div>
                <div class="logout">
                    <a href="patient-php/logout.php">
                        <i class='bx bx-log-out bx-rotate-180'></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="main-content">
        <?php if ($viewing_record): ?>
            <!-- Record Detail View -->
            <div class="page-header">
                <h1>Medical Record Details</h1>
                <a href="view_record.php" class="back-btn">
                    <i class='bx bx-arrow-back'></i> Back to Records
                </a>
            </div>

            <div class="record-container fade-in">
                <div class="record-header">
                    <h3>Medical Record</h3>
                    <span class="badge badge-info"><?php echo htmlspecialchars(ucfirst($record_type)); ?> Check-up</span>
                </div>

                <?php if ($record_type == "general" && $record_data): ?>
                    <!-- General Check-up Record -->
                    <div class="record-section">
                        <h4>Appointment Information</h4>
                        <div class="record-details">
                            <div class="record-item">
                                <div class="record-label">Doctor</div>
                                <div class="record-value">Dr. <?= htmlspecialchars($record_data['doctor_firstname'] . ' ' . $record_data['doctor_lastname']) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Appointment Date</div>
                                <div class="record-value"><?= htmlspecialchars(date("M j, Y", strtotime($record_data['date']))) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Appointment Time</div>
                                <div class="record-value"><?= htmlspecialchars(date("g:i A", strtotime($record_data['time']))) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Service Type</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['type']) ?></div>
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
                                <div class="record-label">Medical Findings</div>
                                <div class="record-value"><?= nl2br(htmlspecialchars($record_data['finding'] ?? 'No findings recorded')) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Overall Health Status</div>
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
                    <!-- Dentist Record -->
                    <div class="record-section">
                        <h4>Appointment Information</h4>
                        <div class="record-details">
                            <div class="record-item">
                                <div class="record-label">Dentist</div>
                                <div class="record-value">Dr. <?= htmlspecialchars($record_data['doctor_firstname'] . ' ' . $record_data['doctor_lastname']) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Appointment Date</div>
                                <div class="record-value"><?= htmlspecialchars(date("M j, Y", strtotime($record_data['date']))) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Appointment Time</div>
                                <div class="record-value"><?= htmlspecialchars(date("g:i A", strtotime($record_data['time']))) ?></div>
                            </div>
                            <div class="record-item">
                                <div class="record-label">Service Type</div>
                                <div class="record-value"><?= htmlspecialchars($record_data['type']) ?></div>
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
                                <div class="record-label">Dental Health Status</div>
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
                        <i class='bx bx-file-blank'></i>
                        <h4>Record Not Found</h4>
                        <p>No medical record found for this appointment.</p>
                    </div>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <div class="page-header">
                <h1>My Medical Records</h1>
                <!-- <div class="search-box">
                    <i class='bx bx-search'></i>
                    <input type="search" id="searchInput" placeholder="Search records...">
                </div> -->
            </div>

            <div class="table-container">
                <table class="table">
                    <thead class="head fade-in">
                        <tr>
                            <th>Doctor</th>
                            <th>Date & Time</th>
                            <th>Type</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="recordsTable">
                        <?php if (!empty($appointments)): ?>
                            <?php foreach ($appointments as $row): ?>
                                <tr class="record-row fade-in"
                                    data-doctor-name="<?= htmlspecialchars(strtolower($row['doctor_firstname'] . ' ' . $row['doctor_lastname'])) ?>"
                                    data-date="<?= htmlspecialchars(strtolower(date("M j, Y", strtotime($row['date'])))) ?>"
                                    data-type="<?= htmlspecialchars(strtolower($row['type'])) ?>">
                                    <td>Dr. <?= htmlspecialchars($row['doctor_firstname'] . ' ' . $row['doctor_lastname']) ?></td>
                                    <td>
                                        <?= htmlspecialchars(date("M j, Y", strtotime($row['date']))) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars(date("g:i A", strtotime($row['time']))) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($row['type']) ?></td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#reasonModal<?= $row['appointmentid'] ?>">
                                            <i class='bx bx-envelope-open'></i> View Reason
                                        </button>
                                    </td>
                                    <td><span class="badge badge-success">Done</span></td>
                                    <td>
                                        <a href="?view_record=true&appointment_id=<?= $row['appointmentid'] ?>" class="btn btn-primary btn-sm view-record-btn">
                                            <i class='bx bx-show'></i> View Record
                                        </a>
                                    </td>
                                </tr>

                                <div class="modal fade" id="reasonModal<?= $row['appointmentid'] ?>" tabindex="-1" role="dialog" aria-labelledby="reasonModalLabel<?= $row['appointmentid'] ?>" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="reasonModalLabel<?= $row['appointmentid'] ?>">Appointment Reason</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Appointment with:</strong> Dr. <?= htmlspecialchars($row['doctor_firstname'] . ' ' . $row['doctor_lastname']) ?></p>
                                                <p><strong>Date:</strong> <?= htmlspecialchars(date("M j, Y", strtotime($row['date']))) ?> at <?= htmlspecialchars(date("g:i A", strtotime($row['time']))) ?></p>
                                                <hr>
                                                <p><strong>Reason for visit:</strong></p>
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
                                <td colspan="6" class="text-center py-5">
                                    <div class="no-record">
                                        <i class='bx bx-file-blank' style="font-size: 48px;"></i>
                                        <h4>No Medical Records Found</h4>
                                        <p class="text-muted">You don't have any completed medical records yet.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script>
        document.getElementById('searchInput')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('.record-row');

            rows.forEach(row => {
                const doctorName = row.getAttribute('data-doctor-name');
                const date = row.getAttribute('data-date');
                const type = row.getAttribute('data-type');

                const matches = doctorName.includes(searchTerm) ||
                    date.includes(searchTerm) ||
                    type.includes(searchTerm);

                row.style.display = matches ? '' : 'none';
            });
        });

        function observeFadeIn() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });

            document.querySelectorAll('.fade-in').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(el);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            observeFadeIn();
        });
    </script>
</body>

</html>
<?php
session_start();
include('patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['firstname'], $_SESSION['schoolid'], $_SESSION['lastname'])) {
    header("Location: patient_login.php");
    exit();
}
include('patient-php/another-function/appointment_func.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Clinic - Appointments</title>
    <link rel="stylesheet" href="patient-style/appointment.css?v=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-rounded/css/uicons-solid-rounded.css'>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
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

        h1 {
            color: #2c3e50;
            padding-left: 20px;
            margin-top: 30px;
        }

        .appointments-button-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
            padding: 20px 20px 0 20px;
        }

        .book-btn {
            background-color: #0056ff;
            border: none;
            color: white;
            padding: 15px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            padding-left: 30px;
        }

        .book-btn:hover {
            background-color: #0042c4;
        }

        .book-btn i {
            position: absolute;
            margin-left: -20px;
            margin-top: 2px;
        }

        .appointments-container {
            background-color: #fff;
            margin-left: 20px;
            margin-right: 20px;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        table.appointments-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        table.appointments-table thead th {
            background-color: #f3f4f6;
            color: #374151;
            font-weight: 600;
            border: none;
            padding: 14px 18px;
            text-align: left;
            white-space: nowrap;
        }

        table.appointments-table tbody tr {
            background: #fff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        table.appointments-table tbody td {
            border-top: none;
            padding: 14px 18px;
            vertical-align: middle;
            white-space: nowrap;
        }

        table.appointments-table tbody tr td:first-child {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        table.appointments-table tbody tr td:last-child {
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

        /* MODAL: let the window (body) handle scrolling like Chrome default */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }

        .close-btn:hover {
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .form-group select,
        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .submit-btn {
            background-color: #0056ff;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            text-align: center;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .content {
            margin-left: 240px;
            padding: 30px 25px;
        }

        .search-box {
            position: relative;
            width: 250px;
            margin-left: 325px;
        }

        .search-box input {
            width: 500px;
            padding: 8px 40px 8px 30px;
            border-radius: 20px;
            border: 1px solid #ccc;
            outline: none;
        }

        .search-box i {
            position: absolute;
            left: 10px;
            top: 54%;
            transform: translateY(-50%);
            color: #888;
        }

        .notification {
            margin-left: 200px;
            margin-top: 5px;
        }

        .notification i {
            padding-left: 70px;
            font-size: 20px;
        }

        .profile {
            margin-left: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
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

        .medicine-form {
            background-color: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .medicine-form h4 {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        .btn-primary {
            background-color: #0056ff;
            border: none;
            padding: 15px 25px;
        }

        .btn-primary:hover {
            background-color: #0042c4;
        }

        .full-width-footer {
            width: 100%;
            display: flex;
            justify-content: space-between;
        }

        .full-width-footer .btn {
            flex: 1;
            margin: 0 5px;
        }

        .btn-secondary {
            border: none;
            padding: 15px 25px;
        }

        .btn-secondary:hover {
            background-color: #0042c4;
        }

        .modal-dialog {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* sa my status na  */
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
            border-radius: 9999px;
            padding: 6px 14px;
            font-weight: 500;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #166534;
            border-radius: 9999px;
            padding: 6px 14px;
            font-weight: 500;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #b91c1c;
            border-radius: 9999px;
            padding: 6px 14px;
            font-weight: 500;
        }

        .badge-info {
            background-color: #e0f2fe;
            color: #0369a1;
            border-radius: 9999px;
            padding: 6px 14px;
            font-weight: 500;
        }

        /* sa button na sa action */
        .btn-sm {
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.85rem;
            margin: 2px;
        }

        .btn-success {
            background-color: #22c55e;
            border: none;
        }

        .btn-success:hover {
            background-color: #16a34a;
        }

        .btn-danger {
            background-color: #ef4444;
            border: none;
        }

        .btn-danger:hover {
            background-color: #dc2626;
        }

        .btn-primary {
            background-color: #3b82f6;
            border: none;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }

        .btn-warning {
            background-color: #facc15;
            border: none;
            color: #000;
        }

        .btn-warning:hover {
            background-color: #eab308;
        }

        .btn-secondary {
            background-color: #ef4444;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #ef4444e4;
            border: none;
        }

        /* Add specific style for delete button */
        .btn-trash {
            background-color: #6c757d;
            border: none;
            color: white;
        }

        .btn-trash:hover {
            background-color: #5a6268;
        }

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

        /* Hide cancelled appointments */
        .cancelled-row {
            display: none;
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
        </div>
    </header>

    <h1>Your Appointments</h1>

    <div class="appointments-button-container fade-in">
        <button class="btn btn-primary" data-toggle="modal" data-target="#addMedicineModal">
            + Book Appointment
        </button>
    </div>

    <div class="appointments-container">
        <?php if (count($result) > 0): ?>
            <table class="appointments-table">
                <thead class="head fade-in">
                    <tr>
                        <th>Date</th>
                        <th>Doctor</th>
                        <th>Specialization</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody class="body fade-in">
                    <?php foreach ($result as $row):
                        $status = !empty($row['status']) ? $row['status'] : "Pending";

                        // Skip cancelled appointments
                        if ($status === 'Cancelled') continue;

                        $statusClass = "status-pending";
                        if ($status == 'Approved') $statusClass = 'status-approved';
                        if ($status == 'Cancelled') $statusClass = 'status-cancelled';
                    ?>
                        <tr>
                            <td><?= htmlspecialchars(date("M j, Y", strtotime($row['date']))) ?><br><?= htmlspecialchars(date("g:i A", strtotime($row['time']))) ?></td>

                            <td><?php echo 'Dr. ' . htmlspecialchars($row['doctor_firstname'] . ' ' . $row['doctor_lastname']); ?></td>
                            <td><?php echo htmlspecialchars($row['doctor_specialization']); ?></td>
                            <td><?php echo htmlspecialchars($row['type']); ?></td>
                            <td>
                                <?php
                                switch ($row['status']) {
                                    case 'Pending':
                                        echo '<span class="badge badge-warning">Pending</span>';
                                        break;
                                    case 'Approved':
                                        echo '<span class="badge badge-success">Approved</span>';
                                        break;
                                    case 'Completed':
                                        echo '<span class="badge badge-info">Completed</span>';
                                        break;
                                    case 'Cancelled':
                                        echo '<span class="badge badge-danger">Cancelled</span>';
                                        break;
                                    default:
                                        echo '<span class="badge badge-secondary">' . htmlspecialchars($row['status']) . '</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'Pending' || $row['status'] == 'Approved'): ?>
                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#cancelModal<?= $row['appointmentid'] ?>">Cancel</button>
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#rescheduleModal<?= $row['appointmentid'] ?>"><i class="fi fi-sr-calendar-clock"></i></button>
                                <?php else: ?>
                                    <span class="text-muted">No actions</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Cancel Modal (only for Pending/Approved status) -->
                        <?php if ($row['status'] == 'Pending' || $row['status'] == 'Approved'): ?>
                            <div class="modal fade" id="cancelModal<?= $row['appointmentid'] ?>" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel<?= $row['appointmentid'] ?>" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <form method="POST">
                                        <input type="hidden" name="appointment_id" value="<?= $row['appointmentid'] ?>">
                                        <input type="hidden" name="action" value="cancel">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Cancel Appointment</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Who is cancelling?</label>
                                                    <input type="text" class="form-control" name="who" value="Student" readonly>
                                                </div>
                                                <div class="form-group">
                                                    <label>Reason for cancellation</label>
                                                    <textarea name="reason" placeholder="Please provide a reason for cancellation" required></textarea>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-danger btn-sm">Confirm Cancellation</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Reschedule Modal (only for Pending/Approved status) -->
                        <?php if ($row['status'] == 'Pending' || $row['status'] == 'Approved'): ?>
                            <div class="modal fade" id="rescheduleModal<?= $row['appointmentid'] ?>" tabindex="-1" role="dialog" aria-labelledby="rescheduleModalLabel<?= $row['appointmentid'] ?>" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <form method="POST">
                                        <input type="hidden" name="appointment_id" value="<?= $row['appointmentid'] ?>">
                                        <input type="hidden" name="action" value="reschedule">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Reschedule Appointment</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>New Date</label>
                                                    <input type="date" class="form-control" name="new_date" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>New Time</label>
                                                    <input type="time" class="form-control" name="new_time" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Reason</label>
                                                    <textarea name="reason" placeholder="Property Description"></textarea>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary btn-sm">Reschedule</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>

                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="text-center py-4">
                <p>No appointments found.</p>
            </div>
        <?php endif; ?>
    </div>

    <main class="content">
        <div class="modal fade" id="addMedicineModal" tabindex="-1" role="dialog" aria-labelledby="addMedicineModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <form method="POST" action="patient-php/book_appointment.php">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addMedicineModalLabel">Book New Appointment</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span>&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">

                            <div class="form-group">
                                <label for="doctor">Select Doctor:</label>
                                <select id="doctor" name="doctorfk" required>
                                    <option value="">Select a Doctor</option>
                                    <?php
                                    include('doctor-conn/doctor_conn.php');
                                    $sql = "SELECT * FROM doctor_info ORDER BY firstname ASC";
                                    $stmt = $conn->prepare($sql);
                                    $stmt->execute();
                                    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    foreach ($doctors as $doc) {
                                        $doctorFullName = "Dr. " . htmlspecialchars($doc['firstname'] . " " . $doc['lastname']);
                                        echo "<option value='{$doc['doctorid']}' data-specialization='" . htmlspecialchars($doc['specialization']) . "'>{$doctorFullName}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="specialization">Specialization:</label>
                                <select id="specialization" name="specialization" readonly>
                                    <option value="">Specialization</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="type">Type:</label>
                                <select id="type" name="type" required>
                                    <option value="">Select Type</option>
                                    <option value="Consultation">Consultation</option>
                                    <option value="Follow-up">Follow-up</option>
                                    <option value="Check-up">Check-up</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="date">Date:</label>
                                <input type="date" id="date" name="date" required>
                            </div>

                            <div class="form-group">
                                <label for="time">Time:</label>
                                <input type="time" id="time" name="time" required>
                            </div>

                            <div class="form-group">
                                <label for="reason">Reason:</label>
                                <textarea id="reason" name="reason" placeholder="Please describe your reason for appointment" required></textarea>
                            </div>
                            <div class="modal-footer full-width-footer">
                                <button style="background-color: #0056ff;" type="submit" name="addappointment" class="btn btn-secondary">Book Appointment</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="patient-js/appointment.js"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
</body>

</html>
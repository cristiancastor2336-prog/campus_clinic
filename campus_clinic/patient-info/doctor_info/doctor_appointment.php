<?php
session_start();
include('../patient-info/patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['doctorid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
    header("Location: doctor_login.php");
    exit();
}
include('doctor-php/doctor_appointment_func.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointments | Campus Clinic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="doctor-style/doc_appointment.css?v=1.0">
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
                <li class="active"><a href="doctor_appointment.php">Appointments</a></li>
                <li><a href="doctor_record.php">Medical</a></li>
                <li><a href="all_record.php">Records</a></li>
            </ul>
            <div class="logout">
                <a href="doctor-php/logout.php">Logout</a>
            </div>
        </nav>
    </aside>

    <main class="content">
        <header>
            <h2>Appointments</h2>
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
                            <tr class="appointment-row  fade-in" data-student-name="<?= htmlspecialchars(strtolower($row['student_firstname'] . ' ' . $row['student_lastname'])) ?>"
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
                                    <?php if ($row['status'] == 'Pending'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="appointment_id" value="<?= $row['appointmentid'] ?>">
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">Approve</button>
                                        </form>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#cancelModal<?= $row['appointmentid'] ?>">Cancel</button>
                                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#rescheduleModal<?= $row['appointmentid'] ?>"><i class="fi fi-sr-calendar-clock"></i></button>
                                    <?php elseif ($row['status'] == 'Approved'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="appointment_id" value="<?= $row['appointmentid'] ?>">
                                            <input type="hidden" name="action" value="complete">
                                            <button type="submit" name="action" value="complete" class="btn btn-primary btn-sm">Complete</button>
                                        </form>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#cancelModal<?= $row['appointmentid'] ?>">Cancel</button>
                                    <?php else: ?>
                                        <div class="action-buttons">
                                            <button class="btn btn-secondary btn-sm"
                                                data-request-id="<?= $row['appointmentid'] ?>"
                                                data-toggle="modal"
                                                data-target="#deleteModal">
                                                <i class="fi fi-sr-trash-xmark"></i>
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <div class="modal fade" id="reasonModal<?= $row['appointmentid'] ?>" tabindex="-1" role="dialog"
                                aria-labelledby="reasonModalLabel<?= $row['appointmentid'] ?>" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="reasonModalLabel<?= $row['appointmentid'] ?>">
                                                Reason for Appointment
                                            </h5>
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

                            <?php if ($row['status'] == 'Pending' || $row['status'] == 'Approved'): ?>
                                <div class="modal fade" id="cancelModal<?= $row['appointmentid'] ?>" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel<?= $row['appointmentid'] ?>" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <input type="hidden" name="appointment_id" value="<?= $row['appointmentid'] ?>">
                                                <input type="hidden" name="action" value="cancel">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Cancel Appointment</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>Who is cancelling?</label>
                                                        <input type="text" class="form-control" name="who" value="Doctor" readonly>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Reason for cancellation</label>
                                                        <textarea class="form-control" name="reason" placeholder="Please provide a reason for cancellation" required></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-danger btn-sm">Confirm Cancellation</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($row['status'] == 'Pending'): ?>
                                <div class="modal fade" id="rescheduleModal<?= $row['appointmentid'] ?>" tabindex="-1" role="dialog" aria-labelledby="rescheduleModalLabel<?= $row['appointmentid'] ?>" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <input type="hidden" name="appointment_id" value="<?= $row['appointmentid'] ?>">
                                                <input type="hidden" name="action" value="reschedule">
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
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary btn-sm">Reschedule</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No appointments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="POST" id="deleteForm">
                        <div class="modal-body">
                            <p>Are you sure you want to delete this appointment?</p>
                            <input type="hidden" name="appointmentid" id="delete-request-id">
                            <input type="hidden" name="action" value="delete">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script src="doctor-js/doctor_appointment_java.js"></script>

</body>

</html>
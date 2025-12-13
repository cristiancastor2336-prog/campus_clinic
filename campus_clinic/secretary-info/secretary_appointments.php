<?php
session_start();
include('../patient-info/patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['adminid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
  header("Location: ../secretary_login.php");
  exit();
}

try {
  $stmt = $conn->prepare("SELECT * FROM appointment WHERE status = 'Cancelled' ORDER BY date DESC, time DESC");
  $stmt->execute();
  $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
  $appointments = [];
  $_SESSION['message'] = "Error fetching appointments: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Campus Clinic Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="secretary-style/secretary_appointment_style.css?v=1.0">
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
        <li class="active"><a href="secretary_appointments.php">Appointments</a></li>
        <!-- <li><a href="sec_msg.php">Messages</a></li> -->
        <li><a href="med.php">Medicine</a></li>
        <li><a href="student_request.php">Request</a></li>
        <li><a href="member.php">Members</a></li>
      </ul>
      <div class="logout">
        <a href="secretary-php/logout.php">Logout</a>
      </div>
    </nav>
  </aside>

  <main class="content">
    <header>
      <h2>Lists</h2>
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
      <div class="alert alert-info"><?= htmlspecialchars($_SESSION['message']); ?></div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <div class="table-container fade-in">
      <table class="table" id="appointmentsTable">
        <thead>
          <tr>
            <th>Student Name</th>
            <th>Doctor</th>
            <th>Specialization</th>
            <th>Date</th>
            <th>Who</th>
            <th>Reason</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="appointmentsTbody">

          <?php if (!empty($appointments)): ?>
            <?php foreach ($appointments as $appt): ?>
              <tr class="appointment-row"
                data-student-name="<?php echo htmlspecialchars(strtolower($appt['student_name'])); ?>"
                data-doctor="<?php echo htmlspecialchars(strtolower($appt['doctor'])); ?>"
                data-specialization="<?php echo htmlspecialchars(strtolower($appt['specialization'])); ?>"
                data-date="<?php echo htmlspecialchars(strtolower(date("M j, Y", strtotime($appt['date'])) . ' ' . date("g:i A", strtotime($appt['time'])))); ?>"
                data-who="<?php echo htmlspecialchars(strtolower($appt['who'])); ?>"
                data-reason="<?php echo htmlspecialchars(strtolower($appt['reason'])); ?>"
                data-status="<?php echo htmlspecialchars(strtolower($appt['status'])); ?>">
                <td><?= htmlspecialchars($appt['student_name']); ?></td>
                <td><?= htmlspecialchars($appt['doctor']); ?></td>
                <td><?= htmlspecialchars($appt['specialization']); ?></td>
                <td>
                  <?= htmlspecialchars(date("M j, Y", strtotime($appt['date']))); ?><br>
                  <?= htmlspecialchars(date("g:i A", strtotime($appt['time']))); ?>
                </td>
                <td><?= htmlspecialchars($appt['who']); ?></td>

                <td>
                  <button type="button" class="btn btn-info btn-sm"
                    data-toggle="modal"
                    data-target="#reasonModal<?= $appt['appointmentid'] ?>">
                    <i class="fi fi-rs-envelope-open"></i>
                  </button>
                </td>

                <td>
                  <?php
                  switch ($appt['status']) {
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
                      echo '<span class="badge badge-secondary">' . htmlspecialchars($appt['status']) . '</span>';
                  }
                  ?>
                </td>
              </tr>

              <div class="modal fade" id="reasonModal<?= $appt['appointmentid'] ?>" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">

                    <div class="modal-header">
                      <h5 class="modal-title">Reason for Appointment</h5>
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                      <p><?= nl2br(htmlspecialchars($appt['reason'])) ?></p>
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
              <td colspan="8" class="text-center text-muted">No cancelled appointments found.</td>
            </tr>
          <?php endif; ?>

        </tbody>
      </table>
    </div>

  </main>

  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
  <script src="secretary-js/secretary_appointment_java.js"></script>
</body>

</html>
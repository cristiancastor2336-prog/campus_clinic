<?php
session_start();
include('../patient-info/patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['adminid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
  header("Location: ../secretary_login.php");
  exit();
}
include('secretary-php/student_request_func.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Campus Clinic Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="secretary-style/student_request_style.css?v=1.0">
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
        <li class="active"><a href="student_request.php">Request</a></li>
        <li><a href="member.php">Members</a></li>
      </ul>
      <div class="logout">
        <a href="secretary-php/logout.php">Logout</a>
      </div>
    </nav>
  </aside>

  <main class="content">
    <header>
      <h2>Request</h2>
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



    <div class="table-container fade-in">
      <table class="table" id="requestsTable">
        <thead>
          <tr>
            <th>Student Name</th>
            <th>Medicine Name</th>
            <th>Date & Time</th>
            <th>Quantity</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="requestsTbody">

          <?php if (!empty($request)): ?>
            <?php foreach ($request as $req): ?>
              <tr class="request-row"
                data-student-name="<?php echo htmlspecialchars(strtolower($req['firstname'])); ?>"
                data-medicine-name="<?php echo htmlspecialchars(strtolower($req['medicine_name'])); ?>"
                data-date="<?php echo htmlspecialchars(strtolower(date("M j, Y", strtotime($req['date'])) . ' ' . date("g:i A", strtotime($req['time'])))); ?>"
                data-quantity="<?php echo htmlspecialchars(strtolower($req['quantity'])); ?>"
                data-reason="<?php echo htmlspecialchars(strtolower($req['reason'])); ?>"
                data-status="<?php echo htmlspecialchars(strtolower($req['status'])); ?>">
                <td><?= htmlspecialchars($req['firstname']); ?></td>
                <td><?= htmlspecialchars($req['medicine_name']); ?></td>
                <td>
                  <?= htmlspecialchars(date("M j, Y", strtotime($req['date']))); ?><br>
                  <?= htmlspecialchars(date("g:i A", strtotime($req['time']))); ?>
                </td>
                <td><?= htmlspecialchars($req['quantity']); ?></td>

                <td>
                  <button type="button" class="btn btn-info btn-sm"
                    data-toggle="modal"
                    data-target="#reasonModal<?= $req['request_id'] ?>">
                    <i class="fi fi-rs-envelope-open"></i>
                  </button>
                </td>

                <td>
                  <?php
                  switch ($req['status']) {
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
                      echo '<span class="badge badge-secondary">' . htmlspecialchars($req['status']) . '</span>';
                  }
                  ?>
                </td>

                <td>
                  <div class="action-buttons">
                    <?php if ($req['status'] === 'Pending'): ?>
                      <form method="POST" style="display: inline;">
                        <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
                        <input type="hidden" name="status" value="Approved">
                        <button type="submit" name="update_status" class="btn btn-success btn-sm" title="Approve">
                          <i class="fi fi-rs-check"></i>
                        </button>
                      </form>

                      <form method="POST" style="display: inline;">
                        <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
                        <input type="hidden" name="status" value="Cancelled">
                        <button type="submit" name="update_status" class="btn btn-danger btn-sm" title="Cancel">
                          <i class="fi fi-rs-cross"></i>
                        </button>
                      </form>
                    <?php elseif ($req['status'] === 'Approved'): ?>
                      <form method="POST" style="display: inline;">
                        <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
                        <input type="hidden" name="status" value="Completed">
                        <button type="submit" name="update_status" class="btn btn-primary btn-sm" title="Complete">
                          <i class="fi fi-rs-check-circle"></i>
                        </button>
                      </form>

                      <form method="POST" style="display: inline;">
                        <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
                        <input type="hidden" name="status" value="Cancelled">
                        <button type="submit" name="update_status" class="btn btn-danger btn-sm" title="Cancel">
                          <i class="fi fi-rs-cross"></i>
                        </button>
                      </form>
                    <?php else: ?>
                      <form method="POST" style="display: inline;">
                        <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
                        <button type="submit" name="delete_request" class="btn btn-outline-danger btn-sm"
                          onclick="return confirm('Are you sure you want to delete this request?')" title="Delete">
                          <i class="fi fi-rs-trash"></i>
                        </button>
                      </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>

              <div class="modal fade" id="reasonModal<?= $req['request_id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">

                    <div class="modal-header">
                      <h5 class="modal-title">Reason for Request</h5>
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                      <p><?= nl2br(htmlspecialchars($req['reason'])) ?></p>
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
              <td colspan="8" class="text-center text-muted">
                <?php echo $show_completed ? 'No requests found' : 'No active requests found'; ?>
              </td>
            </tr>
          <?php endif; ?>

        </tbody>
      </table>
    </div>
  </main>

  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
  <script src="secretary-js/student_request_java.js"></script>
</body>

</html>
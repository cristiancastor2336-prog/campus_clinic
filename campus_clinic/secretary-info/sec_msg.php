<?php
session_start();
include('../patient-info/patient-php/student-conn/appointment_conn.php');

// if (!isset($_SESSION['schoolid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
//     header("Location: ../patient-login.php");
//     exit();
// }

try {
  $stmt = $conn->prepare("SELECT * FROM appointment ORDER BY date DESC, time DESC");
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
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <style>
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: #f4f4f4;
      color: #333;
    }

    ul li a {
      color: black;
    }

    ul li a:hover {
      text-decoration: none;
    }

    header {
      margin-bottom: 40px;
      display: flex;
      margin-left: -35px;
      margin-top: -29px;
      align-items: center;
      padding: 14px 30px;
      margin-right: -25px;
      background-color: white;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      padding-bottom: 500px;
      width: 230px;
      background-color: #ffffff;
      border-right: 1px solid #e5e5e5;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      z-index: 10;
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
    }

    .sidebar-menu,
    .sidebar-footer {
      padding: 0 0 15px;
    }

    .sidebar-menu ul,
    .sidebar-footer ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .sidebar-menu li,
    .sidebar-footer li {
      margin: 6px 0;
    }

    .sidebar-menu a,
    .sidebar-footer a {
      display: flex;
      align-items: center;
      gap: 12px;
      color: #555;
      font-weight: 500;
      text-decoration: none;
      padding: 22px 20px;
      border-radius: 1px;
      transition: 0.3s;
    }

    .sidebar-menu a:hover,
    .sidebar-footer a:hover {
      background-color: #f3f6ff;
      color: #0056ff;
    }

    .sidebar-menu .active a {
      background-color: #0056ff;
      color: #fff;
    }

    .sidebar-menu .active i {
      color: #fff;
    }

    .content {
      margin-left: 240px;
      padding: 30px 25px;
      min-height: 100vh;
    }

    .appointment-title {
      margin-bottom: 30px;
      font-weight: 700;
    }

    /* para sa search kag sa header*/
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

    /* sa profile na */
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

    .section-title {
      color: #2c3e50;
      font-weight: 700;
      margin-bottom: 25px;
      padding-bottom: 10px;
    }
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
        <li><a href="secretary_dashboard.php">Dashboard</a></li>
        <li><a href="secretary_appointments.php">Appointments</a></li>
        <li class="active"><a href="">Messages</a></li>
        <li><a href="med.php">Medicine</a></li>
        <li><a href="student_request.php">Request</a></li>
        <li><a href="member.php">Members</a></li>
      </ul>
    </nav>
  </aside>

  <main class="content">
    <header>
      <h2>Messages</h2>
      <div class="search-box">
        <i class="fi fi-rs-search"></i>
        <input type="search" placeholder="Search...">
      </div>
      <div class="notification">
        <i class="fi fi-rs-bell"></i>
      </div>
      <div class="profile">
        <div class="profile-circle">
          <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1) . substr($_SESSION['lastname'], 0, 1)); ?>
        </div>
        <div>
          <strong>Dr.<?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></strong><br>
        </div>
      </div>
    </header>
  </main>

  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
</body>

</html>
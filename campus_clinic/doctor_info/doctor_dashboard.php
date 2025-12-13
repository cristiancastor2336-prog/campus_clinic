<?php
session_start();
include('../patient-info/patient-php/student-conn/appointment_conn.php');

if (!isset($_SESSION['doctorid'], $_SESSION['firstname'], $_SESSION['lastname'])) {
    header("Location: doctor_login.php");
    exit();
}
include('doctor-php/doctor_dashboard_conn.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard | Campus Clinic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="doctor-style/doctor_dashboard.css?v=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <li class="active"><a href="doctor_dashboard.php">Dashboard</a></li>
                <li><a href="doctor_appointment.php">Appointments</a></li>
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
            <h2>Dashboard</h2>
            <div class="profile">
                <div class="profile-circle">
                    <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1) . substr($_SESSION['lastname'], 0, 1)); ?>
                </div>
                <div>
                    <strong>Dr. <?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></strong><br>
                </div>
            </div>
        </header>

        <div class="contain fade-in">
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Today's Appointments</h3>
                    <div class="number"><?php echo $appointmentStats['today']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>This Week</h3>
                    <div class="number"><?php echo $appointmentStats['week']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>This Month</h3>
                    <div class="number"><?php echo $appointmentStats['month']; ?></div>
                </div>
            </div>

            <div class="charts-container">
                <div class="chart-card">
                    <h3>Appointments by Status</h3>
                    <div class="chart-container">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <h3>Appointments by Day of Week</h3>
                    <div class="chart-container">
                        <canvas id="dayChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script>
        const statusLabels = <?php echo json_encode($statusLabels); ?>;
        const statusCounts = <?php echo json_encode($statusCounts); ?>;
        const statusBackgroundColors = <?php echo json_encode($statusBackgroundColors); ?>;
        const appointmentsByDay = <?php echo json_encode($appointmentsByDay); ?>;
    </script>
    <script src="doctor-js/doctor_dashboard.js"></script>
</body>

</html>